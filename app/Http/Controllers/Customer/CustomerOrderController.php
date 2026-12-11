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
use App\Services\MenuOptionService;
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
            ->when(in_array($request->input('type'), ['food', 'drink'], true), fn($q) => $q->where('category_type', $request->input('type')))
            ->orderBy('name')->get();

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
                $query->whereHas('category', fn($category) => $category->where('category_type', $request->input('type')));
            })
            ->when($categoryFilter === 'bestseller_food', function ($query) {
                $query->whereHas('category', fn($c) => $c->where('category_type', 'food'))->where('is_bestseller', true);
            })
            ->when($categoryFilter === 'bestseller_drink', function ($query) {
                $query->whereHas('category', fn($c) => $c->where('category_type', 'drink'))->where('is_bestseller', true);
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

        $table = $order->table ?? $order->cafeTable ?? null;

        return view('customer.tracking.show', compact('order', 'table'));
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

        $optionGroups = app(MenuOptionService::class)->groups($menu);
        return view('customer.menu.detail', compact('table', 'menu', 'cartCount', 'optionGroups'));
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
            'notes' => ['nullable', 'string', 'max:500'],
            'options' => ['nullable', 'array'],
        ]);
        $menu = $this->getAvailableMenu((int) $validated['menu_id']);
        $resolved = app(MenuOptionService::class)->resolve($menu, $validated['options'] ?? []);
        $key = $this->cartKey($token);
        $cart = session()->get($key, []);
        $menuId = (string) $menu->id;
        $signature = json_encode($resolved['selected']);
        if (isset($cart[$menuId])) {
            if (($cart[$menuId]['options_signature'] ?? '') !== $signature) {
                return back()->withErrors(['menu_id' => 'Menu ini sudah ada dengan pilihan berbeda. Hapus item lama terlebih dahulu.'])->withInput();
            }
            $newQuantity = $cart[$menuId]['quantity'] + (int) $validated['quantity'];
            if ($newQuantity > 99) return back()->withErrors(['quantity' => 'Jumlah maksimum menu adalah 99.'])->withInput();
            $cart[$menuId]['quantity'] = $newQuantity;
            $cart[$menuId]['notes'] = $validated['notes'] ?? ($cart[$menuId]['notes'] ?? '');
        } else {
            $cart[$menuId] = [
                'menu_id' => $menu->id, 'name' => $menu->name, 'image' => $menu->image,
                'price' => $resolved['price'], 'quantity' => (int) $validated['quantity'],
                'notes' => $validated['notes'] ?? '', 'selected_options' => $resolved['selected'],
                'options_signature' => $signature,
            ];
        }
        $cart[$menuId]['price'] = $resolved['price'];
        session()->put($key, $cart);
        return redirect()->route('customer.order.cart', ['token' => $token])->with('success', $menu->name . ' berhasil ditambahkan ke keranjang.');
    }

    /**
     * Memperbarui jumlah dan catatan menu.
     */

    public function updateCart(Request $request, string $token, int $menu)
    {
        $this->getActiveTable($token);
        $validated = $request->validate(['quantity' => ['required','integer','min:1','max:99'], 'notes' => ['nullable','string','max:500']]);
        $key = $this->cartKey($token); $cart = session()->get($key, []); $menuId = (string)$menu;
        if (!isset($cart[$menuId])) abort(404);
        $availableMenu = $this->getAvailableMenu($menu);
        $cart[$menuId]['name'] = $availableMenu->name;
        $cart[$menuId]['image'] = $availableMenu->image;
        $cart[$menuId]['quantity'] = (int)$validated['quantity'];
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

private function resolveCartItem(Menu $menu, array $item): array
{
    $submitted = [];
    foreach (($item['selected_options'] ?? []) as $option) {
        $groupId = $option['group_id'] ?? null;
        if (!$groupId) continue;
        $submitted[$groupId] ??= [];
        $submitted[$groupId][] = $option['label'];
    }
    foreach (app(MenuOptionService::class)->groups($menu) as $group) {
        if (!$group['multiple'] && isset($submitted[$group['id']])) $submitted[$group['id']] = $submitted[$group['id']][0];
    }
    return app(MenuOptionService::class)->resolve($menu, $submitted);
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

        $resolved = $this->resolveCartItem($menu, $item);
        $unitPrice = $resolved['price'];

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
            'selected_options' => $resolved['selected'],
            'notes' => $item['notes'] ?? '',
            'subtotal' => $lineSubtotal,
        ];
    }

    session()->put($key, $cart);

    $checkoutToken = session()->get('checkout_token_' . $token);

    if (!$checkoutToken) {
        $checkoutToken = Str::random(64);

        session()->put('checkout_token_' . $token, $checkoutToken);
    }

    return view('customer.checkout.index', compact(
        'table',
        'items',
        'subtotal',
        'checkoutToken'
    ));
}


/**
 * Validasi data checkout dan simpan sementara sebelum pelanggan memilih pembayaran.
 */
public function prepareCheckout(Request $request, string $token)
{
    $this->getActiveTable($token);

    $validated = $request->validate([
        'checkout_token' => ['required', 'string', 'size:64'],
        'customer_name' => ['required', 'string', 'max:100'],
        'customer_whatsapp' => [
            'nullable',
            'string',
            'max:25',
            'regex:/^[0-9+\\-\\s()]+$/',
        ],
        'order_type' => ['required', 'in:dine_in,takeaway'],
        'notes' => ['nullable', 'string', 'max:1000'],
    ]);

    $expectedToken = session()->get('checkout_token_' . $token);
    if (!$expectedToken || !hash_equals($expectedToken, $validated['checkout_token'])) {
        return back()->withInput()->withErrors([
            'checkout' => 'Sesi checkout tidak valid atau sudah kedaluwarsa. Silakan ulangi checkout.',
        ]);
    }

    $cart = session()->get($this->cartKey($token), []);
    if (empty($cart)) {
        return redirect()->route('customer.order.table', ['token' => $token])
            ->with('error', 'Keranjang kosong. Silakan pilih menu kembali.');
    }

    session()->put('customer_checkout_data_' . $token, $validated);

    return redirect()->route('customer.order.payment-method', ['token' => $token]);
}

/**
 * Menampilkan pilihan metode pembayaran setelah data checkout divalidasi.
 */
public function paymentMethod(string $token)
{
    $table = $this->getActiveTable($token);
    $checkoutData = session()->get('customer_checkout_data_' . $token);
    $checkoutToken = session()->get('checkout_token_' . $token);
    $cart = session()->get($this->cartKey($token), []);

    if (!$checkoutData || !$checkoutToken || empty($cart)) {
        return redirect()->route('customer.order.checkout', ['token' => $token])
            ->with('error', 'Silakan lengkapi data checkout terlebih dahulu.');
    }

    $paymentMethods = PaymentMethod::where('is_active', true)
        ->whereIn('code', ['QRIS', 'CASH'])
        ->orderByRaw("CASE WHEN code = 'QRIS' THEN 1 WHEN code = 'CASH' THEN 2 ELSE 3 END")
        ->get();

    if ($paymentMethods->isEmpty()) {
        return redirect()->route('customer.order.checkout', ['token' => $token])
            ->with('error', 'Belum ada metode pembayaran yang aktif. Silakan hubungi kasir.');
    }

    return view('customer.checkout.payment-method', compact('table', 'paymentMethods'));
}

/**
 * Membuat pesanan setelah pelanggan memilih metode pembayaran.
 */
public function placeOrder(Request $request, string $token)
{
    $table = $this->getActiveTable($token);

    $selected = $request->validate([
        'payment_method_id' => ['required', 'integer', 'exists:payment_methods,id'],
    ]);

    $checkoutData = session()->get('customer_checkout_data_' . $token);
    $checkoutToken = session()->get('checkout_token_' . $token);

    if (!$checkoutData || !$checkoutToken ||
        !hash_equals($checkoutToken, (string) ($checkoutData['checkout_token'] ?? ''))) {
        return redirect()->route('customer.order.checkout', ['token' => $token])
            ->with('error', 'Sesi checkout tidak ditemukan. Silakan ulangi checkout.');
    }

    $validated = array_merge($checkoutData, $selected);
    $key = $this->cartKey($token);
    $cart = session()->get($key, []);

    if (empty($cart)) {
        return redirect()
            ->route('customer.order.table', ['token' => $token])
            ->with('error', 'Keranjang kosong. Silakan pilih menu kembali.');
    }

    // Pelanggan hanya dapat memilih metode pembayaran online yang aktif.
    $paymentMethod = PaymentMethod::where('is_active', true)
        ->whereIn('code', ['QRIS', 'CASH'])
        ->findOrFail($validated['payment_method_id']);

    // Proteksi checkout berulang. Jika Snap Token belum terbentuk,
    // percobaan ulang akan menggunakan pesanan yang sama.
    $existingOrder = Order::where(
        'checkout_token',
        $validated['checkout_token']
    )->first();

    if ($existingOrder) {
        $existingPayment = $existingOrder->payments()
            ->with('paymentMethod')
            ->latest()
            ->first();

        if (!$existingPayment || $existingPayment->payment_method_id != $paymentMethod->id) {
            return back()->withErrors([
                'payment' => 'Pesanan dengan sesi checkout ini sudah dibuat menggunakan metode pembayaran lain.',
            ]);
        }

        if ($paymentMethod->code === 'QRIS') {
            try {
                $this->ensureSnapToken($existingOrder);
            } catch (\Throwable $exception) {
                report($exception);
                return back()->withErrors([
                    'payment' => 'Pesanan sudah tercatat, tetapi pembayaran Midtrans belum berhasil disiapkan. Silakan coba kembali.',
                ]);
            }
        }

        session()->forget($key);
        session()->forget('checkout_token_' . $token);
        session()->forget('customer_checkout_data_' . $token);

        if ($paymentMethod->code === 'QRIS') {
            return redirect()->route('customer.order.payment', [
                'token' => $token,
                'trackingToken' => $existingOrder->tracking_token,
            ])->with('success', 'Pesanan ditemukan. Silakan lanjutkan pembayaran QRIS.');
        }

        return redirect()->route('customer.tracking.show', [
            'trackingToken' => $existingOrder->tracking_token,
        ])->with('success', 'Pesanan ditemukan. Silakan lakukan pembayaran tunai di kasir.');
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

                $resolved = $this->resolveCartItem($menu, $item);
                $price = $resolved['price'];

                $lineSubtotal = $price * $quantity;
                $subtotal += $lineSubtotal;

                $orderItems[] = [
                    'menu' => $menu,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $lineSubtotal,
                    'selected_options' => $resolved['selected'],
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
                    'cup_size' => null,
                    'milk_type' => null,
                    'extra_espresso' => false,
                    'selected_options' => $item['selected_options'],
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
                'notes' => $paymentMethod->code === 'QRIS'
                    ? 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran QRIS melalui Midtrans.'
                    : 'Pesanan dibuat oleh pelanggan. Menunggu pembayaran tunai yang akan dikonfirmasi kasir.',
            ]);

            return $order;
        });

        // Snap Token hanya diperlukan untuk pembayaran QRIS.
        if ($paymentMethod->code === 'QRIS') {
            $this->ensureSnapToken($order);
        }
    } catch (\Throwable $exception) {
        report($exception);

        return back()->withInput()->withErrors([
            'payment' => 'Pesanan belum berhasil diproses. Silakan coba kembali. Jika pesanan sudah tercatat, pengiriman ulang akan menggunakan pesanan yang sama.',
        ]);
    }

    // Keranjang hanya dibersihkan setelah Snap Token berhasil disimpan.
    session()->forget($key);
    session()->forget('checkout_token_' . $token);
    session()->forget('customer_checkout_data_' . $token);

    if ($paymentMethod->code === 'QRIS') {
        return redirect()->route('customer.order.payment', [
            'token' => $token,
            'trackingToken' => $order->tracking_token,
        ])->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran QRIS melalui Midtrans.');
    }

    return redirect()->route('customer.tracking.show', [
        'trackingToken' => $order->tracking_token,
    ])->with('success', 'Pesanan berhasil dibuat. Silakan lakukan pembayaran tunai di kasir.');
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
