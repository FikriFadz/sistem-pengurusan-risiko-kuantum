<?php

namespace App\Http\Controllers;

use App\Models\Agensi;
use App\Models\Aset;
use App\Models\DaftarRisiko;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function adminDashboard()
    {
        $stats = [
            'total_agensi' => Agensi::count(),
            'total_risiko' => DaftarRisiko::count(),
            'risiko_tinggi' => DaftarRisiko::whereIn('tahap_risiko', ['Tinggi', 'Sangat Tinggi'])->count(),
            'risiko_sedang' => DaftarRisiko::where('tahap_risiko', 'Sederhana')->count(),
        ];

        $recentRisikos = DaftarRisiko::with(['risiko', 'agensi']) // <--- Add 'agensi' here
            ->latest()
            ->take(5)
            ->get();

        // Data for Doughnut Chart (Risk Levels)
        $riskData = [
            DaftarRisiko::where('tahap_risiko', 'Sangat Rendah')->count(),
            DaftarRisiko::where('tahap_risiko', 'Rendah')->count(),
            DaftarRisiko::where('tahap_risiko', 'Sederhana')->count(),
            DaftarRisiko::where('tahap_risiko', 'Tinggi')->count(),
            DaftarRisiko::where('tahap_risiko', 'Sangat Tinggi')->count(),
        ];

        // Data for Bar Chart (Risk by Agency)
        $agencyDistribution = Agensi::withCount('daftarRisikos')
            ->get()
            ->map(function ($agensi) {
                return [
                    'nama' => $agensi->nama_agensi, // Ensure this matches your column name
                    'total_risiko' => $agensi->daftar_risikos_count
                ];
            });

        return view('admin.dashboard.index', compact(
            'stats',
            'recentRisikos',
            'riskData',
            'agencyDistribution' // Make sure this is sent to the view
        ));
    }

    /**
     * Show agensi dashboard
     */
    public function agensiDashboard()
    {
        $agensi = Auth::user()->agensi;

        if (!$agensi) {
            return redirect('/')->with('error', 'Profil agensi tidak ditemukan');
        }

        // 1. Basic Stats
        $stats = [
            'total_aset' => $agensi->asets()->count(),
            'total_risiko' => $agensi->daftarRisikos()->count(),
            'risiko_tinggi' => $agensi->daftarRisikos()
                ->whereIn('tahap_risiko', ['Tinggi', 'Sangat Tinggi'])
                ->count(),
            'risiko_sedang' => $agensi->daftarRisikos()
                ->where('tahap_risiko', 'Sederhana')
                ->count(),
        ];

        // 2. Data for Risk Status Chart (Pie Chart)
        $riskData = [
            $agensi->daftarRisikos()->where('tahap_risiko', 'Sangat Rendah')->count(),
            $agensi->daftarRisikos()->where('tahap_risiko', 'Rendah')->count(),
            $agensi->daftarRisikos()->where('tahap_risiko', 'Sederhana')->count(),
            $agensi->daftarRisikos()->where('tahap_risiko', 'Tinggi')->count(),
            $agensi->daftarRisikos()->where('tahap_risiko', 'Sangat Tinggi')->count(),
        ];

        // 3. Data for Asset Type Chart (Bar Chart)
        $assetDistribution = Aset::where('agensi_id', $agensi->id)
            ->join('jenis_asets', 'asets.jenis_aset_id', '=', 'jenis_asets.id')
            ->select('jenis_asets.nama', DB::raw('count(*) as total'))
            ->groupBy('jenis_asets.nama')
            ->get();

        // 4. Fixed Recent Risks (Now filtered by the logged-in agency relationship)
        $recentRisikos = $agensi->daftarRisikos() // This ensures only THIS agency's risks are pulled
            ->with(['risiko'])
            ->latest()
            ->take(5)
            ->get();

        return view('agensi.dashboard.index', compact('stats', 'recentRisikos', 'agensi', 'riskData', 'assetDistribution'));
    }
}
