<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('login');
    Route::get('/login', [LoginController::class, 'showLoginForm']);
    Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $startDate = Carbon::today()->subDays(6);
        $dailyRevenue = Transaksi::query()
            ->selectRaw('DATE(tanggal_transaksi) as tanggal, SUM(total_harga) as total')
            ->whereDate('tanggal_transaksi', '>=', $startDate)
            ->groupBy('tanggal')
            ->pluck('total', 'tanggal');

        $chartData = collect(range(0, 6))->map(function (int $dayOffset) use ($startDate, $dailyRevenue) {
            $date = $startDate->copy()->addDays($dayOffset);

            return [
                'label' => $date->format('D'),
                'date' => $date->toDateString(),
                'total' => (float) ($dailyRevenue[$date->toDateString()] ?? 0),
            ];
        });

        $maxRevenue = max($chartData->max('total'), 1);
        $chartPoints = $chartData->values()->map(function (array $item, int $index) use ($maxRevenue) {
            $x = $index * (700 / 6);
            $y = 180 - (($item['total'] / $maxRevenue) * 140);

            return round($x, 2).','.round($y, 2);
        })->implode(' ');

        return view('dashboard.index', [
            'totalBarang' => Barang::count(),
            'totalTransaksi' => Transaksi::count(),
            'totalPenjualan' => Transaksi::sum('total_harga'),
            'recentTransaksis' => Transaksi::with('barang')->latest()->take(5)->get(),
            'chartData' => $chartData,
            'chartPoints' => $chartPoints,
            'chartAreaPoints' => '0,200 '.$chartPoints.' 700,200',
            'averageDailyRevenue' => $chartData->avg('total'),
        ]);
    })->name('dashboard');

    Route::resource('/master-barang', BarangController::class)
        ->parameters(['master-barang' => 'barang'])
        ->names('barangs');

    Route::resource('/transaksi-penjualan', TransaksiController::class)
        ->parameters(['transaksi-penjualan' => 'transaksi'])
        ->names('transaksis');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
