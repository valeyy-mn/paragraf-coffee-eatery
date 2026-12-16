<?php

namespace App\Http\Controllers\Kitchen;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /**
     * Daftar antrean pesanan dapur sekaligus ringkasan status.
     */
    public function index(Request $request)
    {
        $orders = Order::with(['cafeTable', 'orderDetails', 'payments.paymentMethod'])
            ->whereIn('order_status', ['QUEUED', 'PROCESSING', 'COMPLETED'])
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('order_status', $request->status);
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim($request->q);
                $query->where('order_code', 'like', "%{$term}%");
            })
            ->orderByRaw("CASE order_status WHEN 'QUEUED' THEN 1 WHEN 'PROCESSING' THEN 2 ELSE 3 END")
            ->orderBy('created_at')
            ->paginate(15)
            ->withQueryString();

        $queuedCount = Order::where('order_status', 'QUEUED')->count();
        $processingCount = Order::where('order_status', 'PROCESSING')->count();
        $completedToday = Order::where('order_status', 'COMPLETED')
            ->whereDate('updated_at', today())
            ->count();

        // ID pesanan antrean saat halaman dibuka menjadi pembanding notifikasi baru.
        $knownQueuedOrderIds = Order::where('order_status', 'QUEUED')
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->values();

        return view('kitchen.orders.index', compact(
            'orders',
            'queuedCount',
            'processingCount',
            'completedToday',
            'knownQueuedOrderIds'
        ));
    }

    /**
     * Data ringan untuk polling notifikasi pesanan baru.
     */
    public function notifications()
    {
        $queuedOrders = Order::where('order_status', 'QUEUED')
            ->latest('created_at')
            ->get(['id', 'order_code', 'created_at']);

        return response()->json([
            'count' => $queuedOrders->count(),
            'orders' => $queuedOrders->map(fn ($order) => [
                'id' => (string) $order->id,
                'code' => $order->order_code,
            ])->values(),
        ]);
    }

    public function show(Order $order)
    {
        abort_unless(
            in_array($order->order_status, ['QUEUED', 'PROCESSING', 'COMPLETED'], true),
            404
        );

        $order->load(['cafeTable', 'orderDetails', 'payments.paymentMethod']);

        return view('kitchen.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'order_status' => ['required', Rule::in(['PROCESSING', 'COMPLETED'])],
        ]);

        $userId = $request->user()->getAuthIdentifier();
        DB::transaction(function () use ($validated, $order, $userId) {
            $lockedOrder = Order::lockForUpdate()->findOrFail($order->id);
            $next = $validated['order_status'];

            if ($next === 'PROCESSING' && $lockedOrder->order_status !== 'QUEUED') {
                abort(422, 'Hanya pesanan dalam antrean yang dapat mulai diproses.');
            }

            if ($next === 'COMPLETED' && $lockedOrder->order_status !== 'PROCESSING') {
                abort(422, 'Pesanan harus berstatus diproses sebelum diselesaikan.');
            }

            $lockedOrder->update(['order_status' => $next]);

            OrderStatusHistory::create([
                'order_id' => $lockedOrder->id,
                'user_id' => $userId,
                'status' => $next,
                'notes' => $next === 'PROCESSING'
                    ? 'Pesanan mulai dibuat oleh dapur/barista.'
                    : 'Pesanan selesai dibuat oleh dapur/barista.',
            ]);
        });

        // Tetap di halaman detail agar dapur dapat melanjutkan tracking status pesanan.
        return redirect()
            ->route('kitchen.orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
