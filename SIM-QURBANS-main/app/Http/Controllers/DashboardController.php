<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Shohibul;
use App\Models\HewanQurban;
use App\Models\Warga;
use App\Models\LogPenimbangan;

class DashboardController extends Controller
{
    /**
     * Show the main dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        $totalShohibul = Shohibul::count();
        $totalHewan = HewanQurban::count();
        $hewanDisembelih = HewanQurban::where('status', 'disembelih')->count();
        $totalWarga = Warga::count();
        $totalDaging = LogPenimbangan::sum('berat_kg') ?? 0;

        $wargaSudahDistribusi = Warga::where('status_distribusi', 'sudah_terima')->count();
        $shohibulSudahDistribusi = Shohibul::where('status_distribusi', 'sudah_terima')->count();
        $totalDistribusi = $wargaSudahDistribusi + $shohibulSudahDistribusi;
        $totalPenerima = $totalWarga + $totalShohibul;

        // Per-RW distribution stats for warga
        $distribusiPerRw = Warga::select(
                'rw',
                DB::raw('COUNT(*) as total'),
                DB::raw("SUM(CASE WHEN status_distribusi = 'sudah_terima' THEN 1 ELSE 0 END) as sudah")
            )
            ->whereNotNull('rw')
            ->groupBy('rw')
            ->orderBy('rw')
            ->get();

        // Slaughtered animals with their weighing logs
        $hewanDisembelihList = HewanQurban::where('status', 'disembelih')
            ->with(['logPenimbangan' => function ($query) {
                $query->orderBy('created_at', 'asc');
            }])
            ->orderBy('nama')
            ->get();

        return view('dashboard', compact(
            'user',
            'totalShohibul',
            'totalHewan',
            'hewanDisembelih',
            'totalWarga',
            'totalDaging',
            'totalDistribusi',
            'totalPenerima',
            'distribusiPerRw',
            'hewanDisembelihList'
        ));
    }
}
