<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\CashierSession;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Menu;
use App\Models\CafeTable;
use App\Models\PaymentMethod;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['cafeTable', 'payments.paymentMethod'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = trim($request->q);
                $query->where(function ($sub) use ($q) {
                    $sub->where('order_code', 'like', "%{$q}%")
                        ->orWhere('customer_name', 'like', "%{$q}%");
                });
            })
            ->when($request->filled('status'), fn($q) => $q->where('order_status', $request->status))
            ->when($request->filled('date'), fn($q) => $q->whereDate('created_at', $request->date))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('cashier.orders.index', compact('orders'));
    }


    /**
     * Form pemesanan manual oleh kasir saat QR pelanggan bermasalah.
     */
    public function manualCreate()
    {
        abort_unless(auth()->user()->role === 'cashier', 403);
        $this->currentCashierSessionId();

        $menus = Menu::with('category')
            ->where('is_available', true)
            ->whereHas('category', fn ($query) => $query->where('is_active', true))
            ->orderBy('name')
            ->get();

        $tables = CafeTable::where('status', 'active')
            ->orderBy('table_number')
            ->get();

        $paymentMethods = PaymentMethod::where('is_active', true)
            ->whereIn('code', ['CASH', 'QRIS', 'EDC'])
            ->orderByRaw("CASE code WHEN 'CASH' THEN 1 WHEN 'QRIS' THEN 2 WHEN 'EDC' THEN 3 ELSE 4 END")
            ->get();

        abort_if($menus->isEmpty(), 422, 'Belum ada menu aktif yang dapat dipesan.');
        abort_if($paymentMethods->isEmpty(), 422, 'Belum ada metode pembayaran aktif.');

        return view('cashier.orders.manual-create', compact('menus', 'tables', 'paymentMethods'));
    }

    /**
     * Simpan pesanan manual. Pembayaran dikonfirmasi langsung oleh kasir
     * setelah kasir menerima/memastikan pembayaran pelanggan.
     */
    public function manualStore(Request $request)
    {
        abort_unless(auth()->user()->role === 'cashier', 403);
        $sessionId = $this->currentCashierSessionId();

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_whatsapp' => ['nullable', 'string', 'max:25', 'regex:/^[0-9+\\-\\s()]+$/'],
            'order_type' => ['required', 'in:dine_in,takeaway'],
            'table_id' => ['nullable', 'integer', 'exists:cafe_tables,id'],
            'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
            'transaction_reference' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer', 'distinct', 'exists:menus,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'items.*.cup_size' => ['required', 'in:Medium,Large'],
            'items.*.milk_type' => ['required', 'in:Normal Milk,Oat Milk'],
            'items.*.extra_espresso' => ['nullable', 'boolean'],
            'items.*.notes' => ['nullable', 'string', 'max:500'],
        ]);

        if ($validated['order_type'] === 'dine_in' && empty($validated['table_id'])) {
            return back()->withErrors(['table_id' => 'Pilih meja untuk pesanan dine-in.'])->withInput();
        }

        if ($validated['order_type'] === 'takeaway') {
            $validated['table_id'] = null;
        }

        $paymentMethod = PaymentMethod::where('is_active', true)
            ->whereIn('code', ['CASH', 'QRIS', 'EDC'])
            ->findOrFail($validated['payment_method_id']);

        $order = DB::transaction(function () use ($validated, $paymentMethod, $sessionId) {
            $items = [];
            $subtotal = 0;

            foreach ($validated['items'] as $item) {
                $menu = Menu::where('is_available', true)
                    ->whereHas('category', fn ($query) => $query->where('is_active', true))
                    ->lockForUpdate()
                    ->findOrFail($item['menu_id']);

                $cupSize = $item['cup_size'];
                $milkType = $item['milk_type'];
                $extraEspresso = (bool) ($item['extra_espresso'] ?? false);

                $price = $this->manualVariantPrice($cupSize, $milkType, $extraEspresso);
                $quantity = (int) $item['quantity'];
                $lineTotal = $price * $quantity;
                $subtotal += $lineTotal;

                $items[] = [
                    'menu' => $menu,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $lineTotal,
                    'cup_size' => $cupSize,
                    'milk_type' => $milkType,
                    'extra_espresso' => $extraEspresso,
                    'notes' => $item['notes'] ?? null,
                ];
            }

            abort_if($subtotal <= 0, 422, 'Total pesanan tidak valid.');

            if (($validated['order_type'] ?? null) === 'dine_in') {
                $availableTable = CafeTable::where('status', 'active')
                    ->where('occupancy_status', 'AVAILABLE')
                    ->lockForUpdate()
                    ->findOrFail($validated['table_id']);
            }

            $order = Order::create([
                'table_id' => $validated['table_id'] ?? null,
                'cashier_id' => auth()->id(),
                'order_code' => 'PGF-' . now()->format('ymd') . '-' . strtoupper(Str::random(6)),
                'tracking_token' => Str::random(64),
                'checkout_token' => null,
                'customer_name' => $validated['customer_name'],
                'customer_whatsapp' => $validated['customer_whatsapp'] ?? null,
                'order_type' => $validated['order_type'],
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'order_status' => 'QUEUED',
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($order->table_id) {
                CafeTable::whereKey($order->table_id)->update(['occupancy_status' => 'OCCUPIED']);
            }

            foreach ($items as $item) {
                $order->orderDetails()->create([
                    'menu_id' => $item['menu']->id,
                    'menu_name' => $item['menu']->name,
                    'cup_size' => $item['cup_size'],
                    'milk_type' => $item['milk_type'],
                    'extra_espresso' => $item['extra_espresso'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                    'notes' => $item['notes'],
                ]);
            }

            Payment::create([
                'order_id' => $order->id,
                'payment_method_id' => $paymentMethod->id,
                'amount' => $subtotal,
                'payment_status' => 'PAID',
                'transaction_reference' => $validated['transaction_reference'] ?? null,
                'paid_at' => now(),
                'verified_by' => auth()->id(),
                'verified_at' => now(),
                'cashier_session_id' => $sessionId,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'user_id' => auth()->id(),
                'status' => 'QUEUED',
                'notes' => 'Pesanan dibuat secara manual oleh kasir karena pemesanan QR tidak digunakan. Pembayaran dikonfirmasi oleh kasir.',
            ]);

            return $order;
        });

        return redirect()
            ->route('cashier.orders.show', $order)
            ->with('success', 'Pesanan manual berhasil dibuat dan langsung masuk antrean dapur.');
    }

    private function manualVariantPrice(string $cupSize, string $milkType, bool $extraEspresso): int
    {
        $prices = [
            'Medium' => ['Normal Milk' => 25000, 'Oat Milk' => 31000],
            'Large' => ['Normal Milk' => 30000, 'Oat Milk' => 38000],
        ];

        abort_unless(isset($prices[$cupSize][$milkType]), 422, 'Varian menu tidak valid.');

        return $prices[$cupSize][$milkType] + ($extraEspresso ? 5000 : 0);
    }

    public function transactions(Request $request)
    {
        $payments = Payment::with(['order.cafeTable', 'paymentMethod', 'verifier'])
            ->where('payment_status', 'PAID')
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim($request->q);
                $query->whereHas('order', fn($q) => $q->where('order_code', 'like', "%{$term}%")
                    ->orWhere('customer_name', 'like', "%{$term}%"));
            })
            ->when($request->filled('date'), fn($q) => $q->whereDate('paid_at', $request->date))
            ->latest('paid_at')
            ->paginate(20)
            ->withQueryString();

        return view('cashier.orders.transactions', compact('payments'));
    }

    public function show(Order $order)
    {
        $order->load(['cafeTable', 'orderDetails', 'payments.paymentMethod']);
        return view('cashier.orders.show', compact('order'));
    }

    public function verifyQris(Request $request, Payment $payment)
    {
        $request->validate(['transaction_reference' => ['nullable', 'string', 'max:100']]);

        $sessionId = $this->currentCashierSessionId();

        DB::transaction(function () use ($request, $payment, $sessionId) {
            $payment = Payment::with(['paymentMethod', 'order'])->lockForUpdate()->findOrFail($payment->id);
            abort_unless($payment->paymentMethod?->code === 'QRIS', 422, 'Pembayaran ini bukan QRIS.');
            abort_unless($payment->payment_status === 'PENDING' && $payment->proof_path, 422, 'Bukti pembayaran belum tersedia atau sudah diproses.');

            $payment->update([
                'payment_status' => 'PAID',
                'paid_at' => now(),
                'verified_at' => now(),
                'verified_by' => auth()->id(),
                'transaction_reference' => $request->transaction_reference,
                'rejection_reason' => null,
                'cashier_session_id' => $sessionId,
            ]);

            $payment->order->update([
                'order_status' => 'QUEUED',
                'cashier_id' => auth()->id(),
            ]);

            OrderStatusHistory::create([
                'order_id' => $payment->order_id,
                'user_id' => auth()->id(),
                'status' => 'QUEUED',
                'notes' => 'Pembayaran QRIS diverifikasi oleh kasir. Pesanan diteruskan ke dapur.',
            ]);
        });

        return back()->with('success', 'Pembayaran QRIS berhasil diverifikasi. Pesanan masuk antrean dapur.');
    }

    public function rejectQris(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $payment = Payment::with(['paymentMethod', 'order'])->findOrFail($payment->id);
        abort_unless($payment->paymentMethod?->code === 'QRIS', 422, 'Pembayaran ini bukan QRIS.');
        abort_unless($payment->payment_status === 'PENDING', 422, 'Pembayaran sudah diproses.');

        // Tetap PENDING agar pelanggan dapat mengunggah bukti pengganti.
        $payment->update(['rejection_reason' => $validated['rejection_reason']]);
        OrderStatusHistory::create([
            'order_id' => $payment->order_id,
            'user_id' => auth()->id(),
            'status' => $payment->order->order_status,
            'notes' => 'Kasir menolak bukti QRIS: ' . $validated['rejection_reason'],
        ]);

        return back()->with('success', 'Bukti ditolak. Alasan penolakan tersimpan dan pelanggan dapat mengunggah ulang bukti.');
    }

    public function confirmCash(Payment $payment)
    {
        $sessionId = $this->currentCashierSessionId();

        DB::transaction(function () use ($payment, $sessionId) {
            $payment = Payment::with(['paymentMethod', 'order'])->lockForUpdate()->findOrFail($payment->id);
            abort_unless($payment->paymentMethod?->code === 'CASH', 422, 'Pembayaran ini bukan tunai.');
            abort_unless($payment->payment_status === 'PENDING', 422, 'Pembayaran sudah diproses.');

            $payment->update([
                'payment_status' => 'PAID',
                'paid_at' => now(),
                'verified_at' => now(),
                'verified_by' => auth()->id(),
                'cashier_session_id' => $sessionId,
            ]);

            $payment->order->update([
                'order_status' => 'QUEUED',
                'cashier_id' => auth()->id(),
            ]);

            OrderStatusHistory::create([
                'order_id' => $payment->order_id,
                'user_id' => auth()->id(),
                'status' => 'QUEUED',
                'notes' => 'Pembayaran tunai diterima kasir. Pesanan diteruskan ke dapur.',
            ]);
        });

        return back()->with('success', 'Pembayaran tunai dikonfirmasi dan pesanan masuk antrean dapur.');
    }

    public function confirmEdc(Payment $payment)
    {
        $sessionId = $this->currentCashierSessionId();

        DB::transaction(function () use ($payment, $sessionId) {
            $payment = Payment::with(['paymentMethod', 'order'])->lockForUpdate()->findOrFail($payment->id);
            abort_unless($payment->paymentMethod?->code === 'EDC', 422, 'Pembayaran ini bukan EDC.');
            abort_unless($payment->payment_status === 'PENDING', 422, 'Pembayaran sudah diproses.');

            $payment->update([
                'payment_status' => 'PAID',
                'paid_at' => now(),
                'verified_at' => now(),
                'verified_by' => auth()->id(),
                'cashier_session_id' => $sessionId,
            ]);

            $payment->order->update([
                'order_status' => 'QUEUED',
                'cashier_id' => auth()->id(),
            ]);

            OrderStatusHistory::create([
                'order_id' => $payment->order_id,
                'user_id' => auth()->id(),
                'status' => 'QUEUED',
                'notes' => 'Pembayaran EDC dikonfirmasi kasir. Pesanan diteruskan ke dapur.',
            ]);
        });

        return back()->with('success', 'Pembayaran EDC dikonfirmasi dan pesanan masuk antrean dapur.');
    }

    private function currentCashierSessionId(): ?int
    {
        if (auth()->user()->role !== 'cashier') {
            return null;
        }

        $sessionId = CashierSession::where('user_id', auth()->id())
            ->where('status', 'OPEN')
            ->value('id');

        abort_unless($sessionId, 403, 'Buka sesi kasir terlebih dahulu sebelum memproses pembayaran.');

        return $sessionId;
    }

    public function proof(Payment $payment)
    {
        abort_unless($payment->proof_path && Storage::disk('local')->exists($payment->proof_path), 404);
        abort_unless($payment->paymentMethod?->code === 'QRIS', 404);

        return response()->file(Storage::disk('local')->path($payment->proof_path));
    }
}
