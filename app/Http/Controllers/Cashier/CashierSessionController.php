<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\CashierSession;
use App\Models\CashTransaction;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CashierSessionController extends Controller
{

    public function adminIndex(Request $request)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $sessions = CashierSession::with('user')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('date'), fn ($q) => $q->whereDate('opened_at', $request->date))
            ->latest('opened_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.cashier-sessions.index', compact('sessions'));
    }

    private function activeSession(): ?CashierSession
    {
        return CashierSession::where('user_id', auth()->id())
            ->where('status', 'OPEN')
            ->latest('opened_at')
            ->first();
    }

    public function openForm()
    {
        $session = $this->activeSession();

        if ($session) {
            return redirect()->route('cashier.dashboard')
                ->with('info', 'Sesi kasir Anda masih terbuka.');
        }

        return view('cashier.sessions.open');
    }

    public function open(Request $request)
    {
        $validated = $request->validate([
            'opening_cash' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'opening_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $session = DB::transaction(function () use ($validated) {
            // Mengunci baris user agar dua request bersamaan tidak membuat sesi ganda.
            $user = \App\Models\User::whereKey(auth()->id())->lockForUpdate()->firstOrFail();

            $existing = CashierSession::where('user_id', $user->id)
                ->where('status', 'OPEN')
                ->lockForUpdate()
                ->first();

            if ($existing) {
                return $existing;
            }

            return CashierSession::create([
                'user_id' => $user->id,
                'opening_cash' => $validated['opening_cash'],
                'opened_at' => now(),
                'opening_notes' => $validated['opening_notes'] ?? null,
                'status' => 'OPEN',
            ]);
        });

        return redirect()->route('cashier.dashboard')
            ->with('success', 'Sesi kasir berhasil dibuka.');
    }

    public function transactions(Request $request)
    {
        $session = $this->activeSession();
        abort_unless($session, 403, 'Buka sesi kasir terlebih dahulu.');

        $transactions = $session->cashTransactions()
            ->with('user')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('cashier.sessions.transactions', compact('session', 'transactions'));
    }

    public function storeTransaction(Request $request)
    {
        $session = $this->activeSession();
        abort_unless($session, 403, 'Buka sesi kasir terlebih dahulu.');

        $validated = $request->validate([
            'type' => ['required', 'in:IN,OUT'],
            'category' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:9999999999'],
            'payment_type' => ['required', 'in:CASH,NON_CASH'],
            'proof' => ['nullable', 'image', 'max:3072'],
        ]);

        $proofPath = $request->file('proof')?->store('cash-transactions', 'public');

        $session->cashTransactions()->create([
            'user_id' => auth()->id(),
            'type' => $validated['type'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'amount' => $validated['amount'],
            'payment_type' => $validated['payment_type'],
            'proof_path' => $proofPath,
        ]);

        return back()->with('success', 'Transaksi kas berhasil dicatat.');
    }

    public function closeForm()
    {
        $session = $this->activeSession();
        abort_unless($session, 403, 'Tidak ada sesi kasir yang sedang terbuka.');

        return view('cashier.sessions.close', $this->reportData($session));
    }

    public function close(Request $request)
    {
        $validated = $request->validate([
            'closing_cash' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'closing_qris_actual' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'closing_edc_actual' => ['required', 'numeric', 'min:0', 'max:9999999999'],
            'closing_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $session = DB::transaction(function () use ($validated) {
            $session = CashierSession::where('user_id', auth()->id())
                ->where('status', 'OPEN')
                ->lockForUpdate()
                ->firstOrFail();

            $data = $this->calculate($session);
            $session->update([
                'closing_cash' => $validated['closing_cash'],
                'expected_cash' => $data['expectedCash'],
                'cash_difference' => (float) $validated['closing_cash'] - $data['expectedCash'],
                'closing_qris_actual' => $validated['closing_qris_actual'],
                'closing_edc_actual' => $validated['closing_edc_actual'],
                'qris_difference' => (float) $validated['closing_qris_actual'] - $data['qrisSales'],
                'edc_difference' => (float) $validated['closing_edc_actual'] - $data['edcSales'],
                'closing_notes' => $validated['closing_notes'] ?? null,
                'closed_at' => now(),
                'status' => 'CLOSED',
            ]);

            return $session;
        });

        return redirect()->route('cashier.sessions.report', $session)
            ->with('success', 'Kasir berhasil ditutup. Laporan sesi telah disimpan.');
    }

    public function report(CashierSession $session)
    {
        abort_unless(
            auth()->user()->role === 'admin' || $session->user_id === auth()->id(),
            403
        );

        return view('cashier.sessions.report', $this->reportData($session));
    }

    private function reportData(CashierSession $session): array
    {
        $session->load('user');
        $calc = $this->calculate($session);

        return array_merge(['session' => $session], $calc);
    }

    private function calculate(CashierSession $session): array
    {
        $payments = Payment::with('paymentMethod')
            ->where('cashier_session_id', $session->id)
            ->where('payment_status', 'PAID')
            ->get();

        $cashSales = $payments->filter(fn ($p) => $p->paymentMethod?->code === 'CASH')->sum('amount');
        $qrisSales = $payments->filter(fn ($p) => $p->paymentMethod?->code === 'QRIS')->sum('amount');
        $edcSales = $payments->filter(fn ($p) => $p->paymentMethod?->code === 'EDC')->sum('amount');

        $cashIn = $session->cashTransactions()->where('type', 'IN')->where('payment_type', 'CASH')->sum('amount');
        $cashOut = $session->cashTransactions()->where('type', 'OUT')->where('payment_type', 'CASH')->sum('amount');
        $otherIn = $session->cashTransactions()->where('type', 'IN')->where('payment_type', 'NON_CASH')->sum('amount');
        $otherOut = $session->cashTransactions()->where('type', 'OUT')->where('payment_type', 'NON_CASH')->sum('amount');

        $expectedCash = (float) $session->opening_cash + (float) $cashSales
            + (float) $cashIn - (float) $cashOut;

        return [
            'cashSales' => (float) $cashSales,
            'qrisSales' => (float) $qrisSales,
            'edcSales' => (float) $edcSales,
            'totalSales' => (float) $payments->sum('amount'),
            'cashIn' => (float) $cashIn,
            'cashOut' => (float) $cashOut,
            'otherIn' => (float) $otherIn,
            'otherOut' => (float) $otherOut,
            'expectedCash' => $expectedCash,
            'transactions' => $session->cashTransactions()->latest()->get(),
            'payments' => $payments,
        ];
    }
}
