<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CafeTable;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Services\MidtransService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CustomerOrderController extends Controller
{
    /**
     * Mengambil meja berdasarkan token QR yang masih aktif.
     */
    private function getActiveTable(string $token): CafeTable
    {
        return CafeTable::active()
            ->where('qr_token', $token)
            ->firstOrFail();
    }

    /**
     * Membuat session keranjang khusus untuk setiap meja.
     */
    private function cartKey(string $token): string
    {
        return 'customer_cart_' . $token;
    }

    /**
     * Memastikan menu tersedia dan kategorinya aktif.
     */
    private function getAvailableMenu(int $menuId): Menu
    {
        return Menu::with('category')
            ->where('is_available', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->findOrFail($menuId);
    }


/**
 * Menghitung harga berdasarkan ukuran cup dan pilihan susu.
 */
    private function calculateVariantPrice(
        string $cupSize,
        string $milkType,
        bool $extraEspresso = false
    ): int {
        $prices = [
            'Medium' => [
                'Normal Milk' => 25000,
                'Oat Milk' => 31000,
            ],
            'Large' => [
                'Normal Milk' => 30000,
                'Oat Milk' => 38000,
            ],
        ];

        if (!isset($prices[$cupSize][$milkType])) {
            throw new \InvalidArgumentException('Pilihan varian menu tidak valid.');
        }

        $price = $prices[$cupSize][$milkType];

        if ($extraEspresso) {
            $price += 5000;
        }

        return $price;
    }


    /**
     * Katalog menu pelanggan.
     */
    public function index(Request $request, string $token)
    {
        $table = $this->getActiveTable($token);

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $categoryFilter = $request->input('category');

        $menus = Menu::with('category')
            ->where('is_available', true)
            ->whereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . trim($request->search) . '%');
            })
            ->when(in_array($request->input('type'), ['food', 'drink'], true), function ($query) use ($request) {
                $query->where('menu_type', $request->input('type'));
            })
            ->when($categoryFilter === 'bestseller_food', function ($query) {
                $query->where('menu_type', 'food')->where('is_bestseller', true);
            })
            ->when($categoryFilter === 'bestseller_drink', function ($query) {
                $query->where('menu_type', 'drink')->where('is_bestseller', true);
            })
            ->when($categoryFilter && !in_array($categoryFilter, ['bestseller_food', 'bestseller_drink'], true), function ($query) use ($categoryFilter) {
                if (ctype_digit((string) $categoryFilter)) {
                    $query->where('category_id', (int) $categoryFilter);
                }
            })
            ->orderByDesc('is_bestseller')
            ->orderBy('name')
            ->get();

        $cart = session()->get($this->cartKey($token), []);
        $cartCount = collect($cart)->sum('quantity');

        return view('customer.menu.index', compact(
            'table', 'categories', 'menus', 'cartCount'
        ));
    }

    /** Form tracking pesanan dapat dibuka dari halaman depan. */
    public function trackingForm()
    {
        return view('customer.tracking.index');
    }

    /** Cari pesanan berdasarkan kode yang tercetak pada struk. */
    public function lookupTracking(Request $request)
    {
        $validated = $request->validate([
            'order_code' => ['required', 'string', 'max:40'],
        ], [
            'order_code.required' => 'Masukkan nomor pesanan terlebih dahulu.',
        ]);

        $order = Order::whereRaw('UPPER(order_code) = ?', [strtoupper(trim($validated['order_code']))])->first();

        if (!$order) {
            return back()->withInput()->withErrors([
                'order_code' => 'Nomor pesanan tidak ditemukan. Periksa kembali kode pesananmu.',
            ]);
        }

        return redirect()->route('customer.tracking.show', [
            'trackingToken' => $order->tracking_token,
        ]);
    }

    /** Menampilkan status pesanan dan ringkasan pembayaran. */
    public function trackOrder(string $trackingToken)
    {
        $order = Order::with([
            'table',
            'cafeTable',
            'orderDetails',
            'payments.paymentMethod',
        ])->where('tracking_token', $trackingToken)->firstOrFail();

        return view('customer.tracking.show', compact('order'));
    }

    /**
     * Detail menu pelanggan.
     */
    public function show(
        string $token,
        int $menu
    ) {
        $table = $this->getActiveTable($token);

        $menu = $this->getAvailableMenu($menu);

        $cart = session()->get($this->cartKey($token), []);

        $cartCount = collect($cart)->sum('quantity');

        return view('customer.menu.detail', compact(
            'table',
            'menu',
            'cartCount'
        ));
    }

    /**
     * Menampilkan keranjang pelanggan.
     */
    public function cart(string $token)
    {
        $table = $this->getActiveTable($token);

        $key = $this->cartKey($token);

        $cart = session()->get($key, []);

        // Hapus menu yang sudah tidak tersedia.
        foreach ($cart as $menuId => $item) {
            $available = Menu::where('id', $menuId)
                ->where('is_available', true)
                ->whereHas('category', function ($query) {
                    $query->where('is_active', true);
                })
                ->exists();

            if (!$available) {
                unset($cart[$menuId]);
            }
        }

        session()->put($key, $cart);

        $subtotal = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        $cartCount = collect($cart)->sum('quantity');

        return view('customer.cart.index', compact(
            'table',
            'cart',
            'subtotal',
            'cartCount'
        ));
    }

    /**
     * Menambahkan menu ke keranjang.
     */

    public function addToCart(Request $request, string $token)
    {
        $this->getActiveTable($token);

        $validated = $request->validate([
            'menu_id' => ['required', 'integer'],
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'cup_size' => ['required', 'in:Medium,Large'],
            'milk_type' => ['required', 'in:Normal Milk,Oat Milk'],
            'extra_espresso' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $menu = $this->getAvailableMenu((int) $validated['menu_id']);

        $extraEspresso = $request->boolean('extra_espresso');

        $unitPrice = $this->calculateVariantPrice(
            $validated['cup_size'],
            $validated['milk_type'],
            $extraEspresso
        );

        $key = $this->cartKey($token);
        $cart = session()->get($key, []);

        $menuId = (string) $menu->id;

        $variant = [
            'cup_size' => $validated['cup_size'],
            'milk_type' => $validated['milk_type'],
            'extra_espresso' => $extraEspresso,
        ];

        // Untuk sementara satu menu hanya memiliki satu konfigurasi varian
        // dalam satu keranjang.
        if (isset($cart[$menuId])) {
            $existingVariant = [
                'cup_size' => $cart[$menuId]['cup_size'] ?? null,
                'milk_type' => $cart[$menuId]['milk_type'] ?? null,
                'extra_espresso' => (bool) ($cart[$menuId]['extra_espresso'] ?? false),
            ];

            if ($existingVariant !== $variant) {
                return back()
                    ->withErrors([
                        'menu_id' => 'Menu ini sudah ada dengan pilihan varian berbeda. Silakan ubah atau hapus item di keranjang terlebih dahulu.',
                    ])
                    ->withInput();
            }

            $newQuantity = $cart[$menuId]['quantity']
                + (int) $validated['quantity'];

            if ($newQuantity > 99) {
                return back()->withErrors([
                    'quantity' => 'Jumlah maksimum menu adalah 99.',
                ])->withInput();
            }

            $cart[$menuId]['quantity'] = $newQuantity;
            $cart[$menuId]['notes'] = $validated['notes'] ?? $cart[$menuId]['notes'];

        } else {
            $cart[$menuId] = [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'image' => $menu->image,
                'price' => $unitPrice,
                'quantity' => (int) $validated['quantity'],
                'notes' => $validated['notes'] ?? '',
                'cup_size' => $variant['cup_size'],
                'milk_type' => $variant['milk_type'],
                'extra_espresso' => $variant['extra_espresso'],
            ];
        }

        // Sinkronisasi harga dari hasil perhitungan server.
        $cart[$menuId]['price'] = $unitPrice;

        session()->put($key, $cart);

        return redirect()
            ->route('customer.order.cart', ['token' => $token])
            ->with('success', $menu->name . ' berhasil ditambahkan ke keranjang.');
    }


    /**
     * Memperbarui jumlah dan catatan menu.
     */

    public function updateCart(
        Request $request,
        string $token,
        int $menu
    ) {
        $this->getActiveTable($token);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $key = $this->cartKey($token);
        $cart = session()->get($key, []);

        $menuId = (string) $menu;

        if (!isset($cart[$menuId])) {
            abort(404);
        }

        $availableMenu = $this->getAvailableMenu($menu);

        $cupSize = $cart[$menuId]['cup_size'] ?? null;
        $milkType = $cart[$menuId]['milk_type'] ?? null;
        $extraEspresso = (bool) ($cart[$menuId]['extra_espresso'] ?? false);

        if (!$cupSize || !$milkType) {
            abort(422, 'Varian menu tidak ditemukan.');
        }

        $unitPrice = $this->calculateVariantPrice(
            $cupSize,
            $milkType,
            $extraEspresso
        );

        $cart[$menuId]['name'] = $availableMenu->name;
        $cart[$menuId]['image'] = $availableMenu->image;
        $cart[$menuId]['price'] = $unitPrice;
        $cart[$menuId]['quantity'] = (int) $validated['quantity'];
        $cart[$menuId]['notes'] = $validated['notes'] ?? '';

        session()->put($key, $cart);

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }


    /**
     * Menghapus menu dari keranjang.
     */
    public function removeFromCart(
        string $token,
        int $menu
    ) {
        $this->getActiveTable($token);

        $key = $this->cartKey($token);

        $cart = session()->get($key, []);

        unset($cart[(string) $menu]);

        session()->put($key, $cart);

        return back()->with('success', 'Menu berhasil dihapus dari keranjang.');
    }


/**
 * Menampilkan form checkout.
 */


    /**
     * Membuat Snap Token jika transaksi belum memilikinya.
     * Dapat dipanggil ulang jika proses pembuatan token sebelumnya gagal.
     */
    private function ensureSnapToken(Order $order): void
    {
        $payment = $order->payments()
            ->whereHas('paymentMethod', function ($query) {
                $query->where('code', 'QRIS');
            })
            ->latest()
            ->firstOrFail();

        if (!empty($payment->midtrans_snap_token)) {
            return;
        }

        $snapToken = app(MidtransService::class)->createSnapToken($order);

        $payment->update([
            'midtrans_snap_token' => $snapToken,
            'midtrans_transaction_status' => 'pending',
        ]);
    }

public function checkout(string $token)
{
    $table = $this->getActiveTable($token);

    $key = $this->cartKey($token);
    $cart = session()->get($key, []);

    if (empty($cart)) {
        return redirect()
            ->route('customer.order.table', ['token' => $token])
            ->with('error', 'Keranjang masih kosong.');
    }

    $items = [];
    $subtotal = 0;

    foreach ($cart as $menuId => $item) {
        $menu = $this->getAvailableMenu((int) $menuId);

        $cupSize = $item['cup_size'] ?? null;
        $milkType = $item['milk_type'] ?? null;
        $extraEspresso = (bool) ($item['extra_espresso'] ?? false);

        if (!$cupSize || !$milkType) {
            abort(422, 'Varian menu tidak lengkap. Silakan pilih ulang menu.');
        }

        $unitPrice = $this->calculateVariantPrice(
            $cupSize,
            $milkType,
            $extraEspresso
        );

        $quantity = (int) $item['quantity'];
        $lineSubtotal = $unitPrice * $quantity;

        $subtotal += $lineSubtotal;

        // Sinkronisasi data keranjang.
        $cart[$menuId]['name'] = $menu->name;
        $cart[$menuId]['image'] = $menu->image;
        $cart[$menuId]['price'] = $unitPrice;

        $items[] = [
            'menu' => $menu,
            'quantity' => $quantity,
            'price' => $unitPrice,
            'cup_size' => $cupSize,
            'milk_type' => $milkType,
            'extra_espresso' => $extraEspresso,
            'notes' => $item['notes'] ?? '',
            'subtotal' => $lineSubtotal,
        ];
    }

    session()->put($key, $cart);

    // Checkout pelanggan hanya menggunakan QRIS Midtrans.
    // CASH dan EDC tetap tersedia untuk transaksi manual kasir.
    $paymentMethods = PaymentMethod::where('is_active', true)
        ->where('code', 'QRIS')
        ->orderBy('id')
        ->get();

    if ($paymentMethods->isEmpty()) {
        abort(500, 'Metode pembayaran QRIS belum aktif. Hubungi kasir.');
    }

    $checkoutToken = session()->get('checkout_token_' . $token);

    if (!$checkoutToken) {
        $checkoutToken = Str::random(64);

        session()->put('checkout_token_' . $token, $checkoutToken);
    }

    return view('customer.checkout.index', compact(
        'table',
        'items',
        'subtotal',
        'paymentMethods',
        'checkoutToken'
    ));
}


/**
 * Menyimpan transaksi pelanggan.
 */
public function placeOrder(Request $request, string $token)
{
    $table = $this->getActiveTable($token);

    $validated = $request->validate([
        'checkout_token' => ['required', 'string', 'size:64'],
        'customer_name' => ['required', 'string', 'max:100'],
        'customer_whatsapp' => [
            'nullable',
            'string',
            'max:25',
            'regex:/^[0-9+\-\s()]+$/',
        ],
        'order_type' => ['required', 'in:dine_in,takeaway'],
        'notes' => ['nullable', 'string', 'max:1000'],
    ]);

    $key = $this->cartKey($token);
    $cart = session()->get($key, []);

    if (empty($cart)) {
        return redirect()
            ->route('customer.order.table', ['token' => $token])
            ->with('error', 'Keranjang kosong. Silakan pilih menu kembali.');
    }

    // Hanya QRIS aktif yang boleh digunakan pada checkout pelanggan.
    $paymentMethod = PaymentMethod::where('is_active', true)
        ->where('code', 'QRIS')
        ->firstOrFail();

    // Proteksi checkout berulang. Jika Snap Token belum terbentuk,
    // percobaan ulang akan menggunakan pesanan yang sama.
    $existingOrder = Order::where(
        'checkout_token',
        $validated['checkout_token']
    )->first();

    if ($existingOrder) {
        try {
            $this->ensureSnapToken($existingOrder);
        } catch (\Throwable $exception) {
            report($exception);

            return back()->withInput()->withErrors([
                'payment' => 'Pesanan sudah tercatat, tetapi pembayaran Midtrans belum berhasil disiapkan. Silakan klik tombol Buat Pesanan & Lanjut Pembayaran sekali lagi.',
            ]);
        }

        session()->forget($key);
        session()->forget('checkout_token_' . $token);

        return redirect()->route('customer.order.payment', [
            'token' => $token,
            'trackingToken' => $existingOrder->tracking_token,
        ])->with('success', 'Pesanan ditemukan. Silakan lanjutkan pembayaran QRIS.');
    }

    try {
        $order = DB::transaction(function () use (
            $validated,
            $cart,
            $table,
            $paymentMethod
        ) {
            $subtotal = 0;
            $orderItems = [];

            // Ambil ulang harga dan ketersediaan menu dari database.
            foreach ($cart as $menuId => $item) {
                $menu = Menu::where('id', $menuId)
                    ->where('is_available', true)
                    ->whereHas('category', function ($query) {
                        $query->where('is_active', true);
                    })
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = (int) $item['quantity'];

                if ($quantity < 1 || $quantity > 99) {
                    throw new \RuntimeException('Jumlah menu tidak valid.');
                }

                $cupSize = $item['cup_size'] ?? null;
                $milkType = $item['milk_type'] ?? null;
                $extraEspresso = (bool) ($item['extra_espresso'] ?? false);

                if (!$cupSize || !$milkType) {
                    throw new \RuntimeException('Varian menu tidak lengkap.');
                }

                $price = $this->calculateVariantPrice(
                    $cupSize,
                    $milkType,
                    $extraEspresso
                );

                $lineSubtotal = $price * $quantity;
                $subtotal += $lineSubtotal;

                $orderItems[] = [
                    'menu' => $menu,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $lineSubtotal,
                    'cup_size' => $cupSize,
                    'milk_type' => $milkType,
                    'extra_espresso' => $extraEspresso,
                    'notes' => $item['notes'] ?? null,
                ];
            }

            if ($subtotal <= 0) {
                throw new \RuntimeException('Total pesanan tidak valid.');
            }

            $order = Order::create([
                'table_id' => $validated['order_type'] === 'dine_in'
                    ? $table->id
                    : null,
                'cashier_id' => null,
                'order_code' => 'PGF-' . now()->format('ymd') . '-' . strtoupper(Str::random(6)),
                'tracking_token' => Str::random(64),
                'checkout_token' => $validated['checkout_token'],
                'customer_name' => $validated['customer_name'],
                'customer_whatsapp' => $validated['customer_whatsapp'] ?? null,
                'order_type' => $validated['order_type'],
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'order_status' => 'WAITING_PAYMENT',
                'notes' => $validated['notes'] ?? null,
            ]);

            if ($order->table_id) {
                CafeTable::whereKey($order->table_id)
                    ->update(['occupancy_status' => 'OCCUPIED']);
            }

            foreach ($orderItems as $item) {
                OrderDetail::create([
                    'order_id' => $order->id,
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
                'payment_status' => 'PENDING',
                'proof_path' => null,
            ]);

            OrderStatusHistory::create([
                'order_id' => $order->id,
                'user_id' => null,
                'status' => 'WAITING_PAYMENT',
                'notes' => 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran QRIS Midtrans.',
            ]);

            return $order;
        });

        // Buat Snap Token setelah data pesanan tersimpan.
        // Jika Midtrans gagal, keranjang tetap ada dan token checkout tidak dihapus.
        $this->ensureSnapToken($order);
    } catch (\Throwable $exception) {
        report($exception);

        return back()->withInput()->withErrors([
            'payment' => 'Pesanan belum dapat disiapkan untuk pembayaran Midtrans. Periksa koneksi dan konfigurasi Sandbox, lalu coba kembali. Jika pesanan sudah tercatat, pengiriman ulang akan menggunakan pesanan yang sama.',
        ]);
    }

    // Keranjang hanya dibersihkan setelah Snap Token berhasil disimpan.
    session()->forget($key);
    session()->forget('checkout_token_' . $token);

    return redirect()->route('customer.order.payment', [
        'token' => $token,
        'trackingToken' => $order->tracking_token,
    ])->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran QRIS melalui Midtrans.');
}

/**
 * Mengunggah ulang bukti QRIS setelah bukti sebelumnya ditolak kasir.
 */
public function reuploadRejectedProof(Request $request, string $trackingToken)
{
    $validated = $request->validate([
        'proof' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
    ]);

    $order = Order::where('tracking_token', $trackingToken)->firstOrFail();
    abort_unless($order->order_status === 'WAITING_PAYMENT', 422);

    $payment = $order->payments()
        ->whereHas('paymentMethod', fn($q) => $q->where('code', 'QRIS'))
        ->where('payment_status', 'PENDING')
        ->whereNotNull('rejection_reason')
        ->latest()
        ->firstOrFail();

    $newPath = $request->file('proof')->store('payment-proofs', 'local');
    $oldPath = $payment->proof_path;

    $payment->update([
        'proof_path' => $newPath,
        'rejection_reason' => null,
    ]);

    if ($oldPath) {
        Storage::disk('local')->delete($oldPath);
    }

    return back()->with('success', 'Bukti pembayaran pengganti berhasil dikirim dan menunggu verifikasi kasir.');
}

/**
 * Menampilkan instruksi pembayaran dan status pesanan.
 */
public function payment(string $token, string $trackingToken)
{
    $table = $this->getActiveTable($token);

    $order = Order::with([
        'orderDetails',
        'payments.paymentMethod',
    ])
        ->where('tracking_token', $trackingToken)
        ->firstOrFail();

    // Pesanan dine-in harus sesuai dengan meja QR.
    if ($order->order_type === 'dine_in' && $order->table_id !== $table->id) {
        abort(404);
    }

    $payment = $order->payments->sortByDesc('id')->first();

    $snapToken = null;
    if (
        $payment
        && $payment->paymentMethod?->code === 'QRIS'
        && $payment->payment_status === 'PENDING'
    ) {
        $snapToken = $payment->midtrans_snap_token;
    }

    $midtransClientKey = config('services.midtrans.client_key');
    $midtransSnapJsUrl = config('services.midtrans.is_production', false)
        ? 'https://app.midtrans.com/snap/snap.js'
        : 'https://app.sandbox.midtrans.com/snap/snap.js';

    return view('customer.payment.index', compact(
        'table',
        'order',
        'payment',
        'snapToken',
        'midtransClientKey',
        'midtransSnapJsUrl'
    ));
}

/**
 * Mengunggah bukti pembayaran QRIS.
 */
public function uploadPaymentProof(
    Request $request,
    string $token,
    string $trackingToken
) {
    $table = $this->getActiveTable($token);

    $validated = $request->validate([
        'proof' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png',
            'max:5120',
        ],
    ]);

    $order = Order::with('payments.paymentMethod')
        ->where('tracking_token', $trackingToken)
        ->firstOrFail();

    if ($order->order_type === 'dine_in' && $order->table_id !== $table->id) {
        abort(404);
    }

    $payment = $order->payments()
        ->whereHas('paymentMethod', function ($query) {
            $query->where('code', 'QRIS');
        })
        ->where('payment_status', 'PENDING')
        ->latest()
        ->firstOrFail();

    if ($order->order_status !== 'WAITING_PAYMENT') {
        return back()->withErrors([
            'proof' => 'Pesanan ini tidak lagi menunggu pembayaran.'
        ]);
    }

    // Simpan bukti di storage private, bukan folder public.
    $path = $request->file('proof')->store(
        'payment-proofs',
        'local'
    );

    if ($payment->proof_path) {
        Storage::disk('local')->delete($payment->proof_path);
    }

    $payment->update([
        'proof_path' => $path,
        'rejection_reason' => null,
    ]);

    return back()->with(
        'success',
        'Bukti pembayaran berhasil dikirim dan menunggu verifikasi kasir.'
    );
}

}
