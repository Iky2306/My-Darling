<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\User;
use App\Models\WasteType;
use App\Models\Transaction;
use App\Models\Balance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Notifications\NotifikasiSetoran;

class DepositController extends Controller
{
    public function index(Request $request)
{
    $query = Deposit::with(['user', 'wasteType', 'receiver']);

    // ✅ FILTER SEARCH NAMA / USER
    if ($request->filled('search')) {
        $search = $request->search;
        $query->whereHas('user', function ($q) use ($search) {
            $q->where('name', 'like', "%$search%")
              ->orWhere('username', 'like', "%$search%")
              ->orWhere('no_hp', 'like', "%$search%");
        });
    }

    // ✅ FILTER RT
    if ($request->filled('rt')) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('rt', $request->rt);
        });
    }

    // ✅ FILTER RW
    if ($request->filled('rw')) {
        $query->whereHas('user', function ($q) use ($request) {
            $q->where('rw', $request->rw);
        });
    }

    $deposits = $query->orderBy('deposit_date', 'desc')
        ->paginate(10)
        ->withQueryString();

    // ✅ list nasabah (tetap)
    $nasabahUsers = User::where('role', 'nasabah')
        ->where('status', 'active')
        ->orderBy('name')
        ->get();

    // ✅ list jenis sampah (tetap)
    $wasteTypes = WasteType::where('status', 'active')
        ->orderBy('name')
        ->get();

    // ✅ ambil daftar RT & RW unik
    $rt_list = User::whereNotNull('rt')
    ->where('rt', '!=', '')
    ->distinct()
    ->orderBy('rt')
    ->pluck('rt');
    $rw_list = User::whereNotNull('rw')
    ->where('rw', '!=', '')
    ->distinct()
    ->orderBy('rw')
    ->pluck('rw');

    return view('pages.admin.setoran', compact(
        'deposits',
        'nasabahUsers',
        'wasteTypes',
        'rt_list',
        'rw_list'
    ));
}

    public function petugasIndex(Request $request)
{
    $query = Deposit::with(['user', 'wasteType', 'receiver']);

    // ✅ FILTER SEARCH USER
    if ($request->filled('search')) {
        $search = $request->search;
        $query->whereHas('user', function ($q) use ($search) {
            $q->where('name', 'like', "%$search%")
                ->orWhere('username', 'like', "%$search%")
                ->orWhere('no_hp', 'like', "%$search%");
        });
    }

    // ✅ FILTER RT
    if ($request->filled('rt')) {
        $query->whereHas('user', fn($u) =>
            $u->where('rt', $request->rt)
        );
    }

    // ✅ FILTER RW
    if ($request->filled('rw')) {
        $query->whereHas('user', fn($u) =>
            $u->where('rw', $request->rw)
        );
    }

    $deposits = $query->orderBy('deposit_date', 'desc')
        ->paginate(10)
        ->withQueryString();

    // ✅ list nasabah aktif
    $nasabahUsers = User::where('role', 'nasabah')
        ->where('status', 'active')
        ->orderBy('name')
        ->get();

    // ✅ jenis sampah
    $wasteTypes = WasteType::where('status', 'active')
        ->orderBy('name')
        ->get();

    // ✅ ambil daftar RT & RW unik
    $rt_list = User::whereNotNull('rt')
    ->where('rt', '!=', '')
    ->distinct()
    ->orderBy('rt')
    ->pluck('rt');
    $rw_list = User::whereNotNull('rw')
    ->where('rw', '!=', '')
    ->distinct()
    ->orderBy('rw')
    ->pluck('rw');

    return view('pages.petugas.setoran', compact(
        'deposits',
        'nasabahUsers',
        'wasteTypes',
        'rt_list',
        'rw_list'
    ));
}

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'deposit_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.waste_type_id' => 'required|exists:waste_types,id',
            'items.*.weight_kg' => 'required|numeric|min:0.01',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $user = User::findOrFail($request->user_id);
            $totalAmount = 0;

            foreach ($request->items as $item) {
                $wasteType = WasteType::findOrFail($item['waste_type_id']);
                $weight = $item['weight_kg'];
                $pricePerKg = $wasteType->price_per_kg;
                $itemTotal = $weight * $pricePerKg;

                $deposit = Deposit::create([
                    'user_id' => $request->user_id,
                    'waste_type_id' => $item['waste_type_id'],
                    'receiver_id' => Auth::id(),
                    'deposit_date' => $request->deposit_date,
                    'weight_kg' => $weight,
                    'price_per_kg' => $pricePerKg,
                    'total_amount' => $itemTotal,
                    'notes' => $request->notes,
                ]);

                $totalAmount += $itemTotal;
            }

            $balance = Balance::firstOrCreate(
                ['user_id' => $request->user_id],
                ['amount' => 0]
            );

            $oldBalance = $balance->amount;
            $newBalance = $oldBalance + $totalAmount;
            $balance->amount = $newBalance;
            $balance->save();

            Transaction::create([
                'user_id' => $request->user_id,
                'transactionable_id' => $deposit->id,
                'transactionable_type' => Deposit::class,
                'amount' => $totalAmount,
                'type' => 'credit',
                'balance_after' => $newBalance,
                'description' => 'Setoran sampah pada ' . date('d-m-Y', strtotime($request->deposit_date)),
            ]);
            // Siapkan list item untuk email
$itemsForEmail = collect($request->items)->map(function ($item) {
    $type = WasteType::find($item['waste_type_id']);
    return [
        'nama' => $type->name,
        'berat' => $item['weight_kg'],
        'harga' => $type->price_per_kg,
        'subtotal' => $item['weight_kg'] * $type->price_per_kg,
    ];
})->toArray();

// Data lengkap untuk notifikasi email
$notificationData = [
    'nama' => $user->name,
    'tanggal' => date('d-m-Y', strtotime($request->deposit_date)),
    'total' => $totalAmount,
    'items' => $itemsForEmail,
];

// Kirim notifikasi (aman)
$user->notify(new NotifikasiSetoran($notificationData));
            DB::commit();

    return redirect()->back()->with('success', 'Setoran berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menambahkan setoran: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $deposit = Deposit::with(['user', 'wasteType', 'receiver', 'transaction'])
            ->findOrFail($id);

        if (request()->ajax()) {
            return response()->json($deposit);
        }

        return view('pages.admin.detail-setoran.detail-modal', compact('deposit'));
    }

    public function getWasteTypePrice($id)
    {
        $wasteType = WasteType::findOrFail($id);
        return response()->json(['price_per_kg' => $wasteType->price_per_kg]);
    }

public function generateReport(Request $request)
{
    $request->validate([
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
    ]);

    // ✅ kalau RT atau RW dikirim tapi kosong → return CSV kosong
    if ($request->has('rt') && $request->rt === '' ||
        $request->has('rw') && $request->rw === '') {
        $deposits = collect(); // kosong
    } else {
        $deposits = Deposit::with(['user', 'wasteType', 'receiver'])
            ->whereBetween('deposit_date', [$request->start_date, $request->end_date])
            ->when($request->filled('rt'), fn($q) =>
                $q->whereHas('user', fn($u) => $u->where('rt', $request->rt))
            )
            ->when($request->filled('rw'), fn($q) =>
                $q->whereHas('user', fn($u) => $u->where('rw', $request->rw))
            )
            ->orderBy('deposit_date')
            ->get();
    }

    $totalWeight = $deposits->sum('weight_kg');
    $totalAmount = $deposits->sum('total_amount');

    $filename = 'laporan_setoran_admin_' . date('Ymd_His') . '.csv';

    return response()->stream(function () use ($deposits, $totalWeight, $totalAmount) {
        $file = fopen('php://output', 'w');
        fputs($file, "\xEF\xBB\xBF");

        fputcsv($file, [
            'No.', 'Tanggal', 'Nasabah', 'RT', 'RW',
            'Jenis Sampah', 'Berat (KG)', 'Harga/KG', 'Total'
        ]);

$no = 1;
foreach ($deposits as $d) {
    fputcsv($file, [
        $no++,
        $d->deposit_date->format('d-m-Y'),
        $d->user->name,
        $d->user->rt ?? '-',
        $d->user->rw ?? '-',
        $d->wasteType->name,
        number_format($d->weight_kg, 2),
        'Rp ' . number_format($d->price_per_kg, 0, ',', '.'),
        'Rp ' . number_format($d->total_amount, 0, ',', '.'),
    ]);
}

        fclose($file);
    }, 200, [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename="'.$filename.'"',
    ]);
}

public function petugasGenerateReport(Request $request)
{
    $request->validate([
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
    ]);

    $startDate = $request->start_date;
    $endDate = $request->end_date;

    // ✅ Kalau RT/RW dikirim tapi kosong → return data kosong
    if (
        ($request->has('rt') && $request->rt === '') ||
        ($request->has('rw') && $request->rw === '')
    ) {
        $deposits = collect(); // kosong
    } else {
        // ✅ normal filtering
        $deposits = Deposit::with(['user', 'wasteType', 'receiver'])
            ->whereBetween('deposit_date', [$startDate, $endDate])
            ->when($request->filled('rt'), fn($q) =>
                $q->whereHas('user', fn($u) => $u->where('rt', $request->rt))
            )
            ->when($request->filled('rw'), fn($q) =>
                $q->whereHas('user', fn($u) => $u->where('rw', $request->rw))
            )
            ->when($request->filled('search'), fn($q) =>
                $q->whereHas('user', fn($u) =>
                    $u->where('name', 'like', "%{$request->search}%")
                      ->orWhere('username', 'like', "%{$request->search}%")
                      ->orWhere('no_hp', 'like', "%{$request->search}%")
                )
            )
            ->orderBy('deposit_date')
            ->get();
    }

    $totalWeight = $deposits->sum('weight_kg');
    $totalAmount = $deposits->sum('total_amount');

    $filename = 'laporan_setoran_' . date('Ymd_His') . '.csv';

    return response()->stream(function () use ($deposits, $totalWeight, $totalAmount) {
        $file = fopen('php://output', 'w');
        fputs($file, "\xEF\xBB\xBF");

        // ✅ Header
        fputcsv($file, [
            'No.', 'Tanggal', 'Nasabah', 'RT', 'RW',
            'Jenis Sampah', 'Berat (KG)', 'Harga/KG', 'Total'
        ]);

$no = 1;
foreach ($deposits as $d) {
    fputcsv($file, [
        $no++,
        $d->deposit_date->format('d-m-Y'),
        $d->user->name,
        $d->user->rt ?? '-',
        $d->user->rw ?? '-',
        $d->wasteType->name,
        number_format($d->weight_kg, 2),
        'Rp ' . number_format($d->price_per_kg, 0, ',', '.'),
        'Rp ' . number_format($d->total_amount, 0, ',', '.'),
    ]);
}

        fclose($file);
    }, 200, [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename="'.$filename.'"',
    ]);
}


    public function generateReportPdf(Request $request)
{
    $request->validate([
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
    ]);

    $startDate = $request->start_date;
    $endDate = $request->end_date;

$deposits = Deposit::with(['user', 'wasteType', 'receiver'])
    ->whereBetween('deposit_date', [$startDate, $endDate])
    ->when($request->filled('rt'), function ($q) use ($request) {
        $q->whereHas('user', fn($u) => $u->where('rt', $request->rt));
    })
    ->when($request->filled('rw'), function ($q) use ($request) {
        $q->whereHas('user', fn($u) => $u->where('rw', $request->rw));
    })
    ->when($request->filled('search'), function ($q) use ($request) {
        $q->whereHas('user', fn($u) =>
            $u->where('name', 'like', "%{$request->search}%")
              ->orWhere('username', 'like', "%{$request->search}%")
              ->orWhere('no_hp', 'like', "%{$request->search}%")
        );
    })
    ->orderBy('deposit_date')
    ->get();

    $totalWeight = $deposits->sum('weight_kg');
    $totalAmount = $deposits->sum('total_amount');

    $pdf = Pdf::loadView('pages.admin.reports.deposit-pdf', [
        'deposits' => $deposits,
        'start_date' => $startDate,
        'end_date' => $endDate,
        'totalWeight' => $totalWeight,
        'totalAmount' => $totalAmount,
    ])->setPaper('a4', 'portrait');

    $filename = 'laporan_pengambilan_' . date('Ymd_His') . '.pdf';

    return $pdf->download($filename);
}

public function petugasGenerateReportPdf(Request $request)
{
    $request->validate([
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
    ]);

    $startDate = $request->start_date;
    $endDate = $request->end_date;

$deposits = Deposit::with(['user', 'wasteType', 'receiver'])
    ->whereBetween('deposit_date', [$startDate, $endDate])
    ->when($request->filled('rt'), function ($q) use ($request) {
        $q->whereHas('user', fn($u) => $u->where('rt', $request->rt));
    })
    ->when($request->filled('rw'), function ($q) use ($request) {
        $q->whereHas('user', fn($u) => $u->where('rw', $request->rw));
    })
    ->when($request->filled('search'), function ($q) use ($request) {
        $q->whereHas('user', fn($u) =>
            $u->where('name', 'like', "%{$request->search}%")
              ->orWhere('username', 'like', "%{$request->search}%")
              ->orWhere('no_hp', 'like', "%{$request->search}%")
        );
    })
    ->orderBy('deposit_date')
    ->get();

    $totalWeight = $deposits->sum('weight_kg');
    $totalAmount = $deposits->sum('total_amount');

    $pdf = Pdf::loadView('pages.petugas.reports.deposit-pdf', [
        'deposits' => $deposits,
        'start_date' => $startDate,
        'end_date' => $endDate,
        'totalWeight' => $totalWeight,
        'totalAmount' => $totalAmount,
    ])->setPaper('a4', 'portrait');

    $filename = 'laporan_pengambilan_petugas_' . date('Ymd_His') . '.pdf';

    return $pdf->download($filename);
}

} 