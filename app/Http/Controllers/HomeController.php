<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Deposit;

class HomeController extends Controller
{
    // 🔹 Halaman utama
    public function index()
    {
        $totalNasabah = User::where('role', 'nasabah')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalSampah  = (float) Deposit::sum('weight_kg');
        $year = date('Y');

        $recentDeposits = Deposit::with(['user', 'wasteType'])
            ->orderBy('deposit_date', 'desc')
            ->take(5)
            ->get();

        return view('pages.landing.index', compact(
            'totalNasabah',
            'totalPetugas',
            'totalSampah',
            'recentDeposits',
            'year'
        ));
    }

    // 🔹 Halaman Grafik
    public function grafikSampah()
    {
        $totalNasabah = User::where('role', 'nasabah')->count();
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalSampah  = (float) Deposit::sum('weight_kg');
        $year = date('Y');

        // 📊 Total sampah per bulan
        $monthly = Deposit::select(
                DB::raw('MONTH(deposit_date) as bulan'),
                DB::raw('SUM(weight_kg) as total_kg')
            )
            ->whereYear('deposit_date', $year)
            ->groupBy(DB::raw('MONTH(deposit_date)'))
            ->pluck('total_kg', 'bulan');

        $bulanNama = [
            1=>'Jan',2=>'Feb',3=>'Mar',4=>'Apr',5=>'Mei',6=>'Jun',
            7=>'Jul',8=>'Agu',9=>'Sep',10=>'Okt',11=>'Nov',12=>'Des'
        ];

        $labels = [];
        $values = [];
        for ($i = 1; $i <= 12; $i++) {
            $labels[] = $bulanNama[$i];
            $values[] = (float) ($monthly[$i] ?? 0);
        }

        // 🍩 Jenis sampah terbanyak
        $jenisData = Deposit::select('waste_type_id', DB::raw('SUM(weight_kg) as total_kg'))
            ->groupBy('waste_type_id')
            ->orderByDesc('total_kg')
            ->take(6)
            ->get();

        $jenisLabels = [];
        $jenisValues = [];
        foreach ($jenisData as $d) {
            $jenisLabels[] = optional($d->wasteType)->name ?? 'Jenis ' . $d->waste_type_id;
            $jenisValues[] = (float) $d->total_kg;
        }

        // 🧾 Transaksi terbaru
        $recentDeposits = Deposit::with(['user', 'wasteType'])
            ->orderBy('deposit_date', 'desc')
            ->take(5)
            ->get();

        // 🏆 Peringkat 5 Nasabah Terbaik
        $topNasabah = Deposit::select('user_id', DB::raw('SUM(weight_kg) as total_kg'))
            ->groupBy('user_id')
            ->orderByDesc('total_kg')
            ->take(5)
            ->with('user')
            ->get();

        // 🔁 Kirim ke view
        return view('pages.landing.grafik', compact(
            'totalNasabah',
            'totalPetugas',
            'totalSampah',
            'labels',
            'values',
            'jenisLabels',
            'jenisValues',
            'year',
            'recentDeposits',
            'topNasabah'
        ));
    }
}
