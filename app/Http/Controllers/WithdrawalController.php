<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Withdrawal;
use App\Models\Balance;
use App\Models\Transaction;
use App\Models\WithdrawalItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Notifications\NotifikasiTarikSaldo;
class WithdrawalController extends Controller
{
    public function index(Request $request)
    {
$query = Withdrawal::with(['user', 'processor', 'items']);

if ($request->filled('search')) {
    $query->whereHas('user', function($q) use ($request) {
        $q->where('name', 'like', "%{$request->search}%")
          ->orWhere('username', 'like', "%{$request->search}%")
          ->orWhere('no_hp', 'like', "%{$request->search}%");
    });
}

if ($request->filled('rt')) {
    $query->whereHas('user', fn($u) => $u->where('rt', $request->rt));
}

if ($request->filled('rw')) {
    $query->whereHas('user', fn($u) => $u->where('rw', $request->rw));
}

        $withdrawals = $query->orderBy('withdrawal_date', 'desc')
    ->paginate(10)
    ->withQueryString();

$nasabahUsers = User::where('role', 'nasabah')
    ->where('status', 'active')
    ->orderBy('name')
    ->get();

// ✅ Tambahkan ini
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

// ✅ kirim ke blade
return view('pages.admin.tarik-saldo', compact(
    'withdrawals',
    'nasabahUsers',
    'rt_list',
    'rw_list'
));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'withdrawal_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $user = User::findOrFail($request->user_id);
            $balance = Balance::where('user_id', $request->user_id)->first();

            if (!$balance) {
                return redirect()->back()->with('error', 'Nasabah tidak memiliki saldo');
            }

            $totalAmount = 0;
            foreach ($request->items as $item) {
                $quantity = floatval($item['quantity']);
                $price = floatval($item['price']);
                $itemTotal = $quantity * $price;
                $totalAmount += $itemTotal;
            }

            // Check if balance is sufficient
            $availableBalance = $balance->amount;
            $cashPayment = 0;

            if ($availableBalance < $totalAmount) {
                $cashPayment = $totalAmount - $availableBalance;
                $withdrawalAmount = $availableBalance;
            } else {
                $withdrawalAmount = $totalAmount;
            }

            // Create withdrawal record
            $withdrawal = Withdrawal::create([
                'user_id' => $request->user_id,
                'processed_by' => Auth::id(),
                'withdrawal_date' => $request->withdrawal_date,
                'amount' => $withdrawalAmount,
                'cash_amount' => $cashPayment,
                'total_amount' => $totalAmount,
                'notes' => $request->notes,
            ]);

            // Create withdrawal items
            foreach ($request->items as $item) {
                $quantity = floatval($item['quantity']);
                $price = floatval($item['price']);
                $itemTotal = $quantity * $price;

                WithdrawalItem::create([
                    'withdrawal_id' => $withdrawal->id,
                    'item_name' => $item['item_name'],
                    'quantity' => $quantity,
                    'price' => $price,
                    'total_amount' => $itemTotal,
                ]);
            }

            // Update balance
            if ($withdrawalAmount > 0) {
                $oldBalance = $balance->amount;
                $newBalance = $oldBalance - $withdrawalAmount;
                $balance->amount = $newBalance;
                $balance->save();

                // Create transaction record
                Transaction::create([
                    'user_id' => $request->user_id,
                    'transactionable_id' => $withdrawal->id,
                    'transactionable_type' => Withdrawal::class,
                    'amount' => $withdrawalAmount,
                    'type' => 'debit',
                    'balance_after' => $newBalance,
                    'description' => 'Penarikan saldo pada ' . date('d-m-Y', strtotime($request->withdrawal_date)),
                ]);
            }

            DB::commit();
            // Siapkan item email
$itemsForEmail = collect($request->items)->map(function ($item) {
    return [
        'nama' => $item['item_name'],
        'qty' => floatval($item['quantity']),
        'harga' => floatval($item['price']),
        'subtotal' => floatval($item['quantity']) * floatval($item['price']),
    ];
})->toArray();

$notificationData = [
    'nama' => $user->name,
    'tanggal' => date('d-m-Y', strtotime($request->withdrawal_date)),
    'items' => $itemsForEmail,
    'total' => $totalAmount,
    'from_balance' => $withdrawalAmount,
    'cash' => $cashPayment,
];
$user->notify(new NotifikasiTarikSaldo($notificationData));
            return redirect()->back()->with('success', 'Penarikan saldo berhasil');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal melakukan penarikan saldo: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $withdrawal = Withdrawal::with(['user', 'processor', 'items', 'transaction'])
            ->findOrFail($id);

        if (request()->ajax()) {
            return response()->json($withdrawal);
        }

        return view('pages.admin.detail-withdrawal.detail-modal', compact('withdrawal'));
    }

    public function getUserBalance($id)
    {
        $balance = Balance::where('user_id', $id)->first();
        $amount = $balance ? $balance->amount : 0;

        return response()->json(['balance' => $amount]);
    }

    public function report(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

$withdrawals = Withdrawal::with(['user', 'processor', 'items'])
    ->whereBetween('withdrawal_date', [$startDate, $endDate])
    ->when($request->filled('rt'), function ($q) use ($request) {
        $q->whereHas('user', fn($u) => $u->where('rt', $request->rt));
    })
    ->when($request->filled('rw'), function ($q) use ($request) {
        $q->whereHas('user', fn($u) => $u->where('rw', $request->rw));
    })
    ->orderBy('withdrawal_date')
    ->get();

        $totalAmount = $withdrawals->sum('amount');
        $totalCashAmount = $withdrawals->sum('cash_amount');

        // Generate CSV export
        $filename = 'laporan_penarikan_' . date('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function() use ($withdrawals, $totalAmount, $totalCashAmount) {
            $file = fopen('php://output', 'w');

            fputs($file, "\xEF\xBB\xBF");

fputcsv($file, [
    'No.',
    'Tanggal',
    'Nasabah',
    'RT',
    'RW',
    'Total Belanja',
    'Dari Saldo',
    'Tunai',
    'Petugas'
]);

$counter = 1;
foreach ($withdrawals as $withdrawal) {
    fputcsv($file, [
        $counter++,
        $withdrawal->withdrawal_date->format('d-m-Y'),
        $withdrawal->user->name,
        $withdrawal->user->rt ?? '-',
        $withdrawal->user->rw ?? '-',
        'Rp ' . number_format($withdrawal->total_amount, 0, ',', '.'),
        'Rp ' . number_format($withdrawal->amount, 0, ',', '.'),
        'Rp ' . number_format($withdrawal->cash_amount, 0, ',', '.'),
        $withdrawal->processor->name
    ]);

            }

            // baris kosong pemisah
fputcsv($file, []);

// Total dari saldo
fputcsv($file, [
    '',
    '',
    '',
    '',
    '',
    'TOTAL DARI SALDO',
    'Rp ' . number_format($totalAmount, 0, ',', '.'),
    '',
    ''
]);

// Total tunai
fputcsv($file, [
    '',
    '',
    '',
    '',
    '',
    'TOTAL TUNAI',
    'Rp ' . number_format($totalCashAmount, 0, ',', '.'),
    '',
    ''
]);

// Total keseluruhan
fputcsv($file, [
    '',
    '',
    '',
    '',
    '',
    'TOTAL KESELURUHAN',
    'Rp ' . number_format($totalAmount + $totalCashAmount, 0, ',', '.'),
    '',
    ''
]);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
{
    $request->validate([
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
    ]);

    $start_date = $request->start_date;
    $end_date = $request->end_date;

$withdrawals = Withdrawal::with(['user', 'processor'])
    ->whereBetween('withdrawal_date', [$start_date, $end_date])
    ->when($request->filled('rt'), function ($q) use ($request) {
        $q->whereHas('user', fn($u) => $u->where('rt', $request->rt));
    })
    ->when($request->filled('rw'), function ($q) use ($request) {
        $q->whereHas('user', fn($u) => $u->where('rw', $request->rw));
    })
    ->orderBy('withdrawal_date')
    ->get();

    $totalAmount = $withdrawals->sum('amount');
    $totalCashAmount = $withdrawals->sum('cash_amount');

    $pdf = PDF::loadView('pages.admin.reports.withdrawal-pdf', [
    'withdrawals' => $withdrawals,
    'start_date' => $start_date,
    'end_date' => $end_date,
    'totalAmount' => $totalAmount,
    'totalCashAmount' => $totalCashAmount,
    'rt' => $request->rt,
    'rw' => $request->rw,
]);

    return $pdf->download('laporan_pembelian_' . date('Ymd_His') . '.pdf');
}
public function receipt($id)
{
    $withdrawal = Withdrawal::with(['user', 'processor', 'items'])
        ->findOrFail($id);

    return view('pages.admin.detail-withdrawal.receipt', compact('withdrawal'));
}


}
