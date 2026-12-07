<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = today();
        $ordersToday = Order::whereDate('created_at', $today)->count();
        $pendingPayments = Payment::where('payment_status', 'PENDING')->count();
        $paidToday = Payment::where('payment_status', 'PAID')->whereDate('paid_at', $today)->sum('amount');
        $activeUsers = User::where('is_active', true)->count();
        $recentOrders = Order::with(['cafeTable', 'payments.paymentMethod'])->latest()->limit(8)->get();

        return view('admin.dashboard', compact('ordersToday', 'pendingPayments', 'paidToday', 'activeUsers', 'recentOrders'));
    }

    public function reports(Request $request)
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', today()->toDateString());

        $payments = Payment::with(['paymentMethod', 'order'])
            ->where('payment_status', 'PAID')
            ->whereBetween(DB::raw('DATE(paid_at)'), [$from, $to])
            ->latest('paid_at')
            ->get();

        $totalSales = $payments->sum('amount');
        $paymentSummary = $payments->groupBy(fn($payment) => $payment->paymentMethod?->name ?? 'Lainnya')
            ->map(fn($items) => ['count' => $items->count(), 'total' => $items->sum('amount')]);
        $orders = Order::with(['cafeTable', 'payments.paymentMethod'])
            ->whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.reports.index', compact('from', 'to', 'payments', 'totalSales', 'paymentSummary', 'orders'));
    }

    public function activities(Request $request)
    {
        $activities = \App\Models\OrderStatusHistory::with(['user', 'order'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = trim($request->q);
                $query->whereHas('order', fn($q) => $q->where('order_code', 'like', "%{$term}%"))
                    ->orWhere('notes', 'like', "%{$term}%");
            })
            ->latest('created_at')
            ->paginate(25)
            ->withQueryString();

        return view('admin.activities.index', compact('activities'));
    }
}
