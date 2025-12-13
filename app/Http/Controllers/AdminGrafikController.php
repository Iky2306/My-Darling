<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Deposit;

class AdminGrafikController extends Controller
{
    public function getData($year = null)
    {
        $year = $year ?? date('Y');

        $data = Deposit::select(
                DB::raw('MONTH(deposit_date) as bulan'),
                DB::raw('SUM(weight_kg) as total_berat')
            )
            ->whereYear('deposit_date', $year)
            ->groupBy(DB::raw('MONTH(deposit_date)'))
            ->orderBy(DB::raw('MONTH(deposit_date)'))
            ->get();

        $bulanNama = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $labels = [];
        $values = [];

        for ($i = 1; $i <= 12; $i++) {
            $labels[] = $bulanNama[$i];
            $values[] = (float) ($data->firstWhere('bulan', $i)->total_berat ?? 0);
        }

        return response()->json([
            'year' => $year,
            'labels' => $labels,
            'values' => $values,
        ]);
    }

    public function getJenisData()
{
    $data = DB::table('deposits')
        ->select('waste_type', DB::raw('SUM(weight_kg) as total'))
        ->groupBy('waste_type')
        ->orderByDesc('total')
        ->get();

    $labels = $data->pluck('waste_type');
    $values = $data->pluck('total')->map(fn($v) => (float)$v);

    return response()->json([
        'labels' => $labels,
        'values' => $values,
    ]);
}

    
}
