<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\CafeTable;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;


class CafeTableController extends Controller
{
    public function index()
    {
        $today = today();

        $tables = CafeTable::withCount([
                'orders as today_orders_count' => fn ($query) => $query->whereDate('created_at', $today),
                'orders as active_orders_count' => fn ($query) => $query->whereIn('order_status', ['WAITING_PAYMENT', 'QUEUED', 'PROCESSING']),
            ])
            ->orderBy('table_number')
            ->paginate(20);

        $summary = [
            'total' => CafeTable::count(),
            'available' => CafeTable::where('status', 'active')->where('occupancy_status', 'AVAILABLE')->count(),
            'occupied' => CafeTable::where('occupancy_status', 'OCCUPIED')->count(),
            'cleaning' => CafeTable::where('occupancy_status', 'NEEDS_CLEANING')->count(),
            'today_orders' => Order::whereDate('created_at', $today)->count(),
        ];

        return view('cashier.tables.index', compact('tables', 'summary'));
    }

    public function create()
    {
        return view('cashier.tables.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => [
                'required',
                'string',
                'max:20',
                'unique:cafe_tables,table_number',
            ],
        ]);

        CafeTable::create([
            'table_number' => $validated['table_number'],
            'qr_token' => Str::random(64),
            'status' => 'active',
        ]);

        return redirect()
            ->route('cashier.tables.index')
            ->with('success', 'Meja berhasil ditambahkan.');
    }

    public function edit(CafeTable $table)
    {
        return view('cashier.tables.edit', compact('table'));
    }

    public function update(Request $request, CafeTable $table)
    {
        $validated = $request->validate([
            'table_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('cafe_tables', 'table_number')
                    ->ignore($table->id),
            ],
        ]);

        $table->update([
            'table_number' => $validated['table_number'],
        ]);

        return redirect()
            ->route('cashier.tables.index')
            ->with('success', 'Data meja berhasil diperbarui.');
    }

    public function toggleStatus(CafeTable $table)
    {
        if ($table->occupancy_status !== 'AVAILABLE') {
            return back()->with('error', 'Meja yang sedang digunakan atau perlu dibersihkan tidak dapat dinonaktifkan.');
        }

        $table->update([
            'status' => $table->status === 'active'
                ? 'inactive'
                : 'active',
        ]);

        return back()->with(
            'success',
            'Status meja berhasil diperbarui.'
        );
    }

    public function updateOccupancy(Request $request, CafeTable $table)
    {
        $validated = $request->validate([
            'occupancy_status' => ['required', 'in:AVAILABLE,OCCUPIED,NEEDS_CLEANING'],
        ]);

        if (in_array($validated['occupancy_status'], ['AVAILABLE', 'NEEDS_CLEANING'], true)) {
            $hasActiveOrder = $table->orders()
                ->whereIn('order_status', ['WAITING_PAYMENT', 'QUEUED', 'PROCESSING'])
                ->exists();

            if ($hasActiveOrder) {
                return back()->with('error', 'Status meja tidak dapat diubah karena masih memiliki pesanan aktif.');
            }
        }

        $table->update(['occupancy_status' => $validated['occupancy_status']]);

        return back()->with('success', 'Status penggunaan meja berhasil diperbarui.');
    }

    public function destroy(CafeTable $table)
    {
        if ($table->orders()->exists()) {
            return back()->with(
                'error',
                'Meja tidak dapat dihapus karena sudah memiliki riwayat pesanan.'
            );
        }

        $table->delete();

        return redirect()
            ->route('cashier.tables.index')
            ->with('success', 'Meja berhasil dihapus.');
    }

    public function qr(CafeTable $table)
    {
        $url = url('/order/table/' . $table->qr_token);

        $qrCode = new QrCode(
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 300,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin
        );

        $writer = new SvgWriter();

        $result = $writer->write($qrCode);

        $qrImage = $result->getDataUri();

        return view('cashier.tables.qr', compact(
            'table',
            'url',
            'qrImage'
        ));
    }

    public function qrCode(CafeTable $table)
    {
        $url = route('customer.order.table', [
            'token' => $table->qr_token,
        ]);

        $renderer = new ImageRenderer(
            new RendererStyle(400),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        $svg = $writer->writeString($url);

        return response($svg, 200)
            ->header('Content-Type', 'image/svg+xml');
    }
}
