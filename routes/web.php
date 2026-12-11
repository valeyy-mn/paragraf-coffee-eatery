<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Cashier\CafeTableController;
use App\Http\Controllers\Cashier\CategoryController;
use App\Http\Controllers\Cashier\MenuController;
use App\Http\Controllers\Customer\CustomerOrderController;
use App\Http\Controllers\Cashier\OrderController as CashierOrderController;
use App\Http\Controllers\Cashier\CashierSessionController;
use App\Http\Controllers\Kitchen\OrderController as KitchenOrderController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\MidtransWebhookController;

/*
|--------------------------------------------------------------------------
| Midtrans Webhook
|--------------------------------------------------------------------------
| Endpoint publik untuk menerima notifikasi pembayaran Midtrans.
*/

Route::post('/midtrans/notification', [
    MidtransWebhookController::class,
    'handle'
])->name('midtrans.notification');

/*
|--------------------------------------------------------------------------
| Halaman Utama dan Authentication
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [
    AuthenticatedSessionController::class,
    'create'
])->name('login');

Route::post('/login', [
    AuthenticatedSessionController::class,
    'store'
])->name('login.store');

Route::post('/logout', [
    AuthenticatedSessionController::class,
    'destroy'
])->middleware('auth')->name('logout');

// Tracking pesanan pelanggan menggunakan nomor pesanan
Route::get('/tracking', [CustomerOrderController::class, 'trackingForm'])
    ->name('customer.tracking.form');
Route::post('/tracking', [CustomerOrderController::class, 'lookupTracking'])
    ->middleware('throttle:10,1')
    ->name('customer.tracking.lookup');
Route::get('/tracking/{trackingToken}', [CustomerOrderController::class, 'trackOrder'])
    ->name('customer.tracking.show');
Route::post('/tracking/{trackingToken}/proof', [CustomerOrderController::class, 'reuploadRejectedProof'])
    ->middleware('throttle:5,1')
    ->name('customer.tracking.proof');


/*
|--------------------------------------------------------------------------
| Route Pelanggan
|--------------------------------------------------------------------------
| Tidak memerlukan login.
| Akses menggunakan token QR Code meja.
*/

Route::prefix('order/table/{token}')
    ->name('customer.order.')
    ->group(function () {

        // Katalog menu
        Route::get('/', [
            CustomerOrderController::class,
            'index'
        ])->name('table');

        // Detail menu
        Route::get('/menu/{menu}', [
            CustomerOrderController::class,
            'show'
        ])->whereNumber('menu')
          ->name('menu.show');

        // Keranjang
        Route::get('/cart', [
            CustomerOrderController::class,
            'cart'
        ])->name('cart');

        // Tambah menu
        Route::post('/cart', [
            CustomerOrderController::class,
            'addToCart'
        ])->name('cart.add');

        // Ubah jumlah dan catatan
        Route::patch('/cart/{menu}', [
            CustomerOrderController::class,
            'updateCart'
        ])->whereNumber('menu')
          ->name('cart.update');

        // Hapus menu
        Route::delete('/cart/{menu}', [
            CustomerOrderController::class,
            'removeFromCart'
        ])->whereNumber('menu')
          ->name('cart.remove');

        // Halaman checkout
        Route::get('/checkout', [
            CustomerOrderController::class,
            'checkout'
        ])->name('checkout');

        // Simpan pesanan
        Route::post('/checkout', [
            CustomerOrderController::class,
            'prepareCheckout'
        ])->name('checkout.store');

        // Pilihan metode pembayaran setelah checkout
        Route::get('/payment-method', [
            CustomerOrderController::class,
            'paymentMethod'
        ])->name('payment-method');

        Route::post('/payment-method', [
            CustomerOrderController::class,
            'placeOrder'
        ])->name('payment-method.store');

        // Halaman pembayaran
        Route::get('/payment/{trackingToken}', [
            CustomerOrderController::class,
            'payment'
        ])->name('payment');

        // Upload bukti pembayaran
        Route::post('/payment/{trackingToken}/proof', [
            CustomerOrderController::class,
            'uploadPaymentProof'
        ])->name('payment.proof');
    });

/*
|--------------------------------------------------------------------------
| Route Kasir
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:cashier,admin'])
    ->prefix('cashier')
    ->name('cashier.')
    ->group(function () {

        Route::get('/dashboard', function () {
            abort_unless(auth()->user()->role === 'cashier', 403);
            $session = \App\Models\CashierSession::where('user_id', auth()->id())
                ->where('status', 'OPEN')->latest('opened_at')->first();

            if (!$session) {
                return redirect()->route('cashier.sessions.open');
            }

            $today = today();
            $ordersToday = \App\Models\Order::whereDate('created_at', $today)->count();
            $waitingPayments = \App\Models\Payment::where('payment_status', 'PENDING')->count();
            $queuedOrders = \App\Models\Order::where('order_status', 'QUEUED')->count();
            $salesToday = \App\Models\Payment::where('payment_status', 'PAID')->whereDate('paid_at', $today)->sum('amount');

            return view('cashier.dashboard', compact('ordersToday', 'waitingPayments', 'queuedOrders', 'salesToday', 'session'));
        })->name('dashboard');

        Route::get('/notifications/order-count', function () {
            $count = \App\Models\Order::where('order_status', 'WAITING_PAYMENT')->count();
            return response()->json(['count' => $count]);
        })->name('notifications.order-count');

        Route::get('/session/open', [CashierSessionController::class, 'openForm'])->name('sessions.open');
        Route::post('/session/open', [CashierSessionController::class, 'open'])->name('sessions.open.store');
        Route::get('/session/close', [CashierSessionController::class, 'closeForm'])->name('sessions.close');
        Route::post('/session/close', [CashierSessionController::class, 'close'])->name('sessions.close.store');
        Route::get('/session/{session}/report', [CashierSessionController::class, 'report'])->name('sessions.report');
        Route::get('/cash-transactions', [CashierSessionController::class, 'transactions'])->name('cash-transactions.index');
        Route::post('/cash-transactions', [CashierSessionController::class, 'storeTransaction'])->name('cash-transactions.store');

        Route::get('/orders/manual/create', [CashierOrderController::class, 'manualCreate'])->name('orders.manual.create');
        Route::post('/orders/manual', [CashierOrderController::class, 'manualStore'])->name('orders.manual.store');
        Route::get('/orders', [CashierOrderController::class, 'index'])->name('orders.index');
        Route::get('/transactions', [CashierOrderController::class, 'transactions'])->name('transactions.index');
        Route::get('/orders/{order}', [CashierOrderController::class, 'show'])->name('orders.show');
        Route::post('/payments/{payment}/verify', [CashierOrderController::class, 'verifyQris'])->name('payments.verify');
        Route::post('/payments/{payment}/reject', [CashierOrderController::class, 'rejectQris'])->name('payments.reject');
        Route::post('/payments/{payment}/confirm-cash', [CashierOrderController::class, 'confirmCash'])->name('payments.confirm-cash');
        Route::post('/payments/{payment}/confirm-edc', [CashierOrderController::class, 'confirmEdc'])->name('payments.confirm-edc');
        Route::get('/payments/{payment}/proof', [CashierOrderController::class, 'proof'])->name('payments.proof');

        // Kategori
        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        // Menu
        Route::patch('/menus/{menu}/availability', [
            MenuController::class,
            'toggleAvailability'
        ])->name('menus.availability');

        Route::resource('menus', MenuController::class)
            ->except(['show']);

        // Meja
        Route::resource('tables', CafeTableController::class)
            ->except(['show']);

        Route::patch('/tables/{table}/status', [
            CafeTableController::class,
            'toggleStatus'
        ])->name('tables.status');

        Route::patch('/tables/{table}/occupancy', [
            CafeTableController::class,
            'updateOccupancy'
        ])->name('tables.occupancy');

        // QR Code
        Route::get('/tables/{table}/qr', [
            CafeTableController::class,
            'qr'
        ])->name('tables.qr');
    });


/*
|--------------------------------------------------------------------------
| Route Dapur
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:kitchen'])
    ->prefix('kitchen')
    ->name('kitchen.')
    ->group(function () {

        // URL dashboard lama diarahkan ke satu halaman antrean dapur.
        Route::get('/dashboard', function () {
            return redirect()->route('kitchen.orders.index');
        })->name('dashboard');

        // Endpoint polling notifikasi pesanan baru.
        Route::get('/notifications', [KitchenOrderController::class, 'notifications'])
            ->name('notifications');

        // Antrean pesanan aktif
        Route::get('/orders', [KitchenOrderController::class, 'index'])
            ->name('orders.index');

        // Detail pesanan
        Route::get('/orders/{order}', [KitchenOrderController::class, 'show'])
            ->name('orders.show');

        // Perubahan status pesanan
        Route::patch('/orders/{order}/status', [KitchenOrderController::class, 'updateStatus'])
            ->name('orders.status');
    });



/*
|--------------------------------------------------------------------------
| Route Admin / Owner
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports.index');
        Route::get('/activities', [AdminDashboardController::class, 'activities'])->name('activities.index');
        Route::get('/cashier-sessions', [CashierSessionController::class, 'adminIndex'])->name('cashier-sessions.index');
        Route::get('/cashier-sessions/{session}', [CashierSessionController::class, 'report'])->name('cashier-sessions.show');
        Route::resource('/users', AdminUserController::class)->except(['show']);
    });
