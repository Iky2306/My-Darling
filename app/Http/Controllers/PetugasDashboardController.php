<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Deposit;

class PetugasDashboardController extends Controller
{
    public function grafikData()
{
    $year = now()->year;

    $data = DB::table('deposits')
        ->selectRaw('MONTH(deposit_date) as bulan, SUM(weight_kg) as total')
        ->whereYear('deposit_date', $year)
        ->groupBy('bulan')
        ->orderBy('bulan')
        ->get();

    $labels = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $values = array_fill(0, 12, 0);

    foreach ($data as $row) {
        $values[$row->bulan - 1] = $row->total;
    }

    return response()->json([
        'year' => $year,
        'labels' => $labels,
        'values' => $values
    ]);
}

}
