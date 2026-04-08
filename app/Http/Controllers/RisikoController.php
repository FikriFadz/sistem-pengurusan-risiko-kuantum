<?php

namespace App\Http\Controllers;

use App\Models\DaftarRisiko;
use App\Models\Aset;
use App\Models\KategoriRisiko;
use App\Models\SubKategoriRisiko;
use App\Models\Risiko;
use App\Models\KategoriPuncaRisiko;
use App\Models\PuncaRisiko;
use App\Models\PelanMitigasi;
use App\Models\User;
use App\Mail\AdminNotificationMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class RisikoController extends Controller
{
    /**
     * Show form for registering new risiko (Agensi)
     */
    // public function create()
    // {
    //     $agensi = Auth::user()->agensi;
    //     $aset = $agensi->asets;
    //     $kategoriRisiko = KategoriRisiko::all();
    //     $kategoriPuncaRisiko = KategoriPuncaRisiko::all();

    //     return view('risiko.create', compact('aset', 'kategoriRisiko', 'kategoriPuncaRisiko'));
    // }
    public function create()
    {
        $agensi = Auth::user()->agensi;

        // Eager load 'jenisAset' so that ({{ $item->jenisAset->nama }}) works
        $asets = Aset::where('agensi_id', $agensi->id)->with('jenisAset')->get();

        $kategoriRisiko = KategoriRisiko::all();
        $kategoriPuncaRisiko = KategoriPuncaRisiko::all();

        return view('risiko.create', compact('asets', 'kategoriRisiko', 'kategoriPuncaRisiko'));
    }

    /**
     * Store new risiko
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'aset_id' => 'required',
            'kategori_risiko_id' => 'required',
            'sub_kategori_risiko_id' => 'required',
            'risiko_id' => 'required',
            'kategori_punca_risiko_id' => 'required',
            'punca_risiko_id' => 'required',
            'impak' => 'required|numeric|between:1,5',
            'kebarangkalian' => 'required|numeric|between:1,5',
            'kawalan_sediada' => 'required|string',
            'pelan_mitigasi' => 'required|string',
            'pemilik_risiko' => 'required|string',
        ]);

        $agensi = Auth::user()->agensi;
        $skor_risiko = $validated['impak'] * $validated['kebarangkalian'];

        $daftarRisiko = new DaftarRisiko();
        $daftarRisiko->fill([
            'agensi_id' => $agensi->id,
            'aset_id' => str_contains($validated['aset_id'], 'dummy') ? null : $validated['aset_id'],
            'kategori_risiko_id' => str_contains($validated['kategori_risiko_id'], 'dummy') ? null : $validated['kategori_risiko_id'],
            'sub_kategori_risiko_id' => str_contains($validated['sub_kategori_risiko_id'], 'dummy') ? null : $validated['sub_kategori_risiko_id'],
            'risiko_id' => str_contains($validated['risiko_id'], 'dummy') ? null : $validated['risiko_id'],
            'kategori_punca_risiko_id' => str_contains($validated['kategori_punca_risiko_id'], 'dummy') ? null : $validated['kategori_punca_risiko_id'],
            'punca_risiko_id' => str_contains($validated['punca_risiko_id'], 'dummy') ? null : $validated['punca_risiko_id'],
            'impak' => $validated['impak'],
            'kebarangkalian' => $validated['kebarangkalian'],
            'skor_risiko' => $skor_risiko,
            'kawalan_sediada' => $validated['kawalan_sediada'],
            'pelan_mitigasi' => $validated['pelan_mitigasi'],
            'pemilik_risiko' => $validated['pemilik_risiko'],
        ]);

        $daftarRisiko->tahap_risiko = $daftarRisiko->getTahapRisiko() ?? 'Sederhana';
        $daftarRisiko->save();

        // Kirim notifikasi kepada admin jika risk berkategori tinggi
        $this->notifyAdminIfHighRisk($daftarRisiko);

        return redirect()->route('agensi.risiko.index')
            ->with('success', 'Risiko berjaya didaftar');
    }

    /**
     * Notify admin if risk is high category
     */
    private function notifyAdminIfHighRisk(DaftarRisiko $daftarRisiko)
    {
        // Tentukan apakah risk berkategori tinggi
        $tahapRisiko = $daftarRisiko->tahap_risiko;
        $isHighRisk = in_array($tahapRisiko, ['Tinggi', 'Sangat Tinggi']);

        if ($isHighRisk) {
            // Dapatkan semua admin users
            $admins = User::where('peranan', 'admin')->get();

            // Kirim email kepada setiap admin
            foreach ($admins as $admin) {
                Mail::to($admin->email)->send(new AdminNotificationMail($daftarRisiko));
            }
        }
    }

    /**
     * Show list of risiko
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->peranan === 'admin') {
            $daftarRisiko = DaftarRisiko::with(['agensi', 'aset', 'risiko'])
                ->paginate(15);
            return view('admin.risiko.index', compact('daftarRisiko'));
        } else {
            $agensi = $user->agensi;
            $daftarRisiko = DaftarRisiko::where('agensi_id', $agensi->id)
                ->with(['aset', 'risiko', 'kategoriRisiko'])
                ->paginate(15);
            return view('agensi.risiko.index', compact('daftarRisiko'));
        }
    }

    /**
     * Show risiko detail
     */
    public function show(DaftarRisiko $daftarRisiko)
    {
        if (Auth::user()->role === 'agensi' && $daftarRisiko->agensi_id !== Auth::user()->agensi->id) {
            abort(403);
        }

        $pelanMitigasi = $daftarRisiko->pelanMitigasis;

        if (Auth::user()->role === 'admin') {
            return view('admin.risiko.show', compact('daftarRisiko', 'pelanMitigasi'));
        } else {
            return view('agensi.risiko.show', compact('daftarRisiko', 'pelanMitigasi'));
        }
    }

    /**
     * Edit risiko
     */
    public function edit(DaftarRisiko $daftarRisiko)
    {
        if (Auth::user()->role === 'agensi' && $daftarRisiko->agensi_id !== Auth::user()->agensi->id) {
            abort(403);
        }

        $agensi = $daftarRisiko->agensi;
        $aset = $agensi->asets;
        $kategoriRisiko = KategoriRisiko::all();
        $subKategoriRisiko = SubKategoriRisiko::where('kategori_risiko_id', $daftarRisiko->kategori_risiko_id)->get();
        $risiko = Risiko::where('sub_kategori_risiko_id', $daftarRisiko->sub_kategori_risiko_id)->get();
        $kategoriPuncaRisiko = KategoriPuncaRisiko::all();
        $puncaRisiko = PuncaRisiko::where('kategori_punca_risiko_id', $daftarRisiko->kategori_punca_risiko_id)->get();

        return view('risiko.edit', compact('daftarRisiko', 'aset', 'kategoriRisiko', 'subKategoriRisiko', 'risiko', 'kategoriPuncaRisiko', 'puncaRisiko'));
    }

    /**
     * Update risiko
     */
    public function update(Request $request, DaftarRisiko $daftarRisiko)
    {
        if (Auth::user()->role === 'agensi' && $daftarRisiko->agensi_id !== Auth::user()->agensi->id) {
            abort(403);
        }

        $validated = $request->validate([
            'impak' => 'required|numeric|between:1,5',
            'kebarangkalian' => 'required|numeric|between:1,5',
            'kawalan_sediada' => 'required|string',
            'pelan_mitigasi' => 'required|string',
            'pemilik_risiko' => 'required|string',
        ]);

        $skor_risiko = $validated['impak'] * $validated['kebarangkalian'];

        $daftarRisiko->fill(array_merge($validated, ['skor_risiko' => $skor_risiko]));
        $daftarRisiko->tahap_risiko = $daftarRisiko->getTahapRisiko();
        $daftarRisiko->save();

        return redirect()->route('agensi.risiko.show', $daftarRisiko->id)
            ->with('success', 'Risiko berjaya dikemaskini');
    }

    /**
     * Delete risiko
     */
    public function destroy(DaftarRisiko $daftarRisiko)
    {
        if (Auth::user()->role === 'agensi' && $daftarRisiko->agensi_id !== Auth::user()->agensi->id) {
            abort(403);
        }

        $daftarRisiko->delete();

        return redirect()->route('agensi.risiko.index')
            ->with('success', 'Risiko berjaya dihapus');
    }

    /**
     * API: Get sub kategori
     */
    public function getSubKategori(Request $request)
    {
        $subKategori = SubKategoriRisiko::where('kategori_risiko_id', $request->kategori_risiko_id)->get();
        return response()->json($subKategori);
    }

    /**
     * API: Get risiko
     */
    public function getRisiko(Request $request)
    {
        $risiko = Risiko::where('sub_kategori_risiko_id', $request->sub_kategori_risiko_id)->get();
        return response()->json($risiko);
    }

    /**
     * API: Get punca risiko
     */
    public function getPuncaRisiko(Request $request)
    {
        $punca = PuncaRisiko::where('kategori_punca_risiko_id', $request->kategori_punca_risiko_id)->get();
        return response()->json($punca);
    }

    /**
     * Show laporan risiko
     */
    public function laporan()
    {
        $user = Auth::user();

        if ($user->peranan === 'admin') {
            $daftarRisiko = DaftarRisiko::with(['agensi', 'aset', 'risiko'])->get();
            return view('admin.risiko.laporan', compact('daftarRisiko'));
        } else {
            $agensi = $user->agensi;
            $daftarRisiko = DaftarRisiko::where('agensi_id', $agensi->id)
                ->with(['aset', 'risiko', 'kategoriRisiko'])
                ->get();
            return view('agensi.risiko.laporan', compact('daftarRisiko'));
        }
    }

    /**
     * Download risiko as CSV
     */
    public function downloadCSV(DaftarRisiko $daftarRisiko)
    {
        // Check authorization
        if (Auth::user()->peranan === 'agensi' && $daftarRisiko->agensi_id !== Auth::user()->agensi->id) {
            abort(403);
        }

        // Get risiko data
        $data = [
            ['Agensi', 'Aset', 'Risiko', 'Impak', 'Kebarangkalian', 'Skor Risiko', 'Tahap Risiko', 'Kontrol Sedia Ada', 'Rancangan Mitigasi', 'Pemilik Risiko'],
            [
                $daftarRisiko->agensi->nama_agensi ?? 'N/A',
                $daftarRisiko->aset->nama_aset ?? 'N/A',
                $daftarRisiko->risiko->nama ?? 'N/A',
                $daftarRisiko->impak,
                $daftarRisiko->kebarangkalian,
                $daftarRisiko->skor_risiko,
                $daftarRisiko->tahap_risiko,
                $daftarRisiko->kawalan_sediada,
                $daftarRisiko->pelan_mitigasi,
                $daftarRisiko->pemilik_risiko
            ]
        ];

        // Create CSV file
        $filename = 'risiko_' . $daftarRisiko->id . '_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        foreach ($data as $row) {
            fputcsv($handle, $row);
        }

        fclose($handle);
        exit;
    }

    /**
     * Download risiko as PDF (prepare for printing)
     */
    public function downloadPDF(DaftarRisiko $daftarRisiko)
    {
        // Check authorization
        if (Auth::user()->peranan === 'agensi' && $daftarRisiko->agensi_id !== Auth::user()->agensi->id) {
            abort(403);
        }

        return view('risiko.pdf', compact('daftarRisiko'));
    }

    /**
     * Bulk download top 10 high/very high risks as CSV
     */
    public function bulkDownloadCSV()
    {
        // Get top 10 highest risks
        $query = DaftarRisiko::whereIn('tahap_risiko', ['Tinggi', 'Sangat Tinggi'])
            ->orderByDesc('skor_risiko')
            ->limit(10);

        // If agensi user, filter by their agensi
        if (Auth::user()->peranan === 'agensi') {
            $query->where('agensi_id', Auth::user()->agensi->id);
        }

        $risikos = $query->get();

        // Create CSV header
        $data = [
            ['Agensi', 'Aset', 'Risiko', 'Impak', 'Kebarangkalian', 'Skor Risiko', 'Tahap Risiko', 'Kontrol Sedia Ada', 'Rancangan Mitigasi', 'Pemilik Risiko']
        ];

        // Add risiko data
        foreach ($risikos as $risiko) {
            $data[] = [
                $risiko->agensi->nama_agensi ?? 'N/A',
                $risiko->aset->nama_aset ?? 'N/A',
                $risiko->risiko->nama ?? 'N/A',
                $risiko->impak,
                $risiko->kebarangkalian,
                $risiko->skor_risiko,
                $risiko->tahap_risiko,
                $risiko->kawalan_sediada,
                $risiko->pelan_mitigasi,
                $risiko->pemilik_risiko
            ];
        }

        // Create CSV file
        $filename = 'risiko_top10_' . now()->format('Y-m-d_H-i-s') . '.csv';
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        foreach ($data as $row) {
            fputcsv($handle, $row);
        }

        fclose($handle);
        exit;
    }

    /**
     * Bulk download top 10 high/very high risks as PDF
     */
    public function bulkDownloadPDF()
    {
        // Get top 10 highest risks
        $query = DaftarRisiko::whereIn('tahap_risiko', ['Tinggi', 'Sangat Tinggi'])
            ->orderByDesc('skor_risiko')
            ->limit(10);

        // If agensi user, filter by their agensi
        if (Auth::user()->peranan === 'agensi') {
            $query->where('agensi_id', Auth::user()->agensi->id);
        }

        $risikos = $query->get();

        return view('risiko.bulk-pdf', compact('risikos'));
    }
}
