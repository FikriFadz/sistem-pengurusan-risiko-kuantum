<?php

namespace App\Http\Controllers;

use App\Models\KategoriRisiko;
use App\Models\SubKategoriRisiko;
use App\Models\Risiko;
use App\Models\KategoriPuncaRisiko;
use App\Models\PuncaRisiko;
use App\Models\JenisAset;
use Illuminate\Support\Facades\Auth;

class DataController extends Controller
{
    /**
     * Kategori Risiko
     */
    public function kategoriRisiko()
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $kategori = KategoriRisiko::paginate(15);
        return view('admin.data.kategori-risiko', compact('kategori'));
    }

    public function storeKategoriRisiko()
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $validated = request()->validate(['nama' => 'required|string|unique:kategori_risikos']);
        KategoriRisiko::create($validated);
        return back()->with('success', 'Kategori Risiko berjaya ditambah');
    }

    public function updateKategoriRisiko(KategoriRisiko $kategori)
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $validated = request()->validate(['nama' => 'required|string|unique:kategori_risikos,nama,' . $kategori->id]);
        $kategori->update($validated);
        return back()->with('success', 'Kategori Risiko berjaya dikemaskini');
    }

    public function destroyKategoriRisiko(KategoriRisiko $kategori)
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $kategori->delete();
        return back()->with('success', 'Kategori Risiko berjaya dihapus');
    }

    /**
     * Sub Kategori Risiko
     */
    public function subKategoriRisiko()
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $subKategori = SubKategoriRisiko::with('kategoriRisiko')->paginate(15);
        $kategori = KategoriRisiko::all();
        return view('admin.data.sub-kategori-risiko', compact('subKategori', 'kategori'));
    }

    public function storeSubKategoriRisiko()
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $validated = request()->validate([
            'kategori_risiko_id' => 'required|exists:kategori_risikos,id',
            'nama' => 'required|string',
        ]);
        SubKategoriRisiko::create($validated);
        return back()->with('success', 'Sub Kategori Risiko berjaya ditambah');
    }

    public function updateSubKategoriRisiko(SubKategoriRisiko $subKategori)
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $validated = request()->validate([
            'kategori_risiko_id' => 'required|exists:kategori_risikos,id',
            'nama' => 'required|string',
        ]);
        $subKategori->update($validated);
        return back()->with('success', 'Sub Kategori Risiko berjaya dikemaskini');
    }

    public function destroySubKategoriRisiko(SubKategoriRisiko $subKategori)
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $subKategori->delete();
        return back()->with('success', 'Sub Kategori Risiko berjaya dihapus');
    }

    /**
     * Risiko
     */
    public function risiko()
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $risiko = Risiko::with('subKategoriRisiko')->paginate(15);
        $subKategori = SubKategoriRisiko::all();
        return view('admin.data.risiko', compact('risiko', 'subKategori'));
    }

    public function storeRisiko()
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $validated = request()->validate([
            'sub_kategori_risiko_id' => 'required|exists:sub_kategori_risikos,id',
            'nama' => 'required|string',
        ]);
        Risiko::create($validated);
        return back()->with('success', 'Risiko berjaya ditambah');
    }

    public function updateRisiko(Risiko $risiko)
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $validated = request()->validate([
            'sub_kategori_risiko_id' => 'required|exists:sub_kategori_risikos,id',
            'nama' => 'required|string',
        ]);
        $risiko->update($validated);
        return back()->with('success', 'Risiko berjaya dikemaskini');
    }

    public function destroyRisiko(Risiko $risiko)
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $risiko->delete();
        return back()->with('success', 'Risiko berjaya dihapus');
    }

    /**
     * Kategori Punca Risiko
     */
    public function kategoriPuncaRisiko()
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $kategori = KategoriPuncaRisiko::paginate(15);
        return view('admin.data.kategori-punca-risiko', compact('kategori'));
    }

    public function storeKategoriPuncaRisiko()
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $validated = request()->validate(['nama' => 'required|string|unique:kategori_punca_risikos']);
        KategoriPuncaRisiko::create($validated);
        return back()->with('success', 'Kategori Punca Risiko berjaya ditambah');
    }

    public function updateKategoriPuncaRisiko(KategoriPuncaRisiko $kategori)
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $validated = request()->validate(['nama' => 'required|string|unique:kategori_punca_risikos,nama,' . $kategori->id]);
        $kategori->update($validated);
        return back()->with('success', 'Kategori Punca Risiko berjaya dikemaskini');
    }

    public function destroyKategoriPuncaRisiko(KategoriPuncaRisiko $kategori)
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $kategori->delete();
        return back()->with('success', 'Kategori Punca Risiko berjaya dihapus');
    }

    /**
     * Punca Risiko
     */
    public function puncaRisiko()
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $punca = PuncaRisiko::with('kategoriPuncaRisiko')->paginate(15);
        $kategori = KategoriPuncaRisiko::all();
        return view('admin.data.punca-risiko', compact('punca', 'kategori'));
    }

    public function storePuncaRisiko()
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $validated = request()->validate([
            'kategori_punca_risiko_id' => 'required|exists:kategori_punca_risikos,id',
            'nama' => 'required|string',
        ]);
        PuncaRisiko::create($validated);
        return back()->with('success', 'Punca Risiko berjaya ditambah');
    }

    public function updatePuncaRisiko(PuncaRisiko $punca)
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $validated = request()->validate([
            'kategori_punca_risiko_id' => 'required|exists:kategori_punca_risikos,id',
            'nama' => 'required|string',
        ]);
        $punca->update($validated);
        return back()->with('success', 'Punca Risiko berjaya dikemaskini');
    }

    public function destroyPuncaRisiko(PuncaRisiko $punca)
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $punca->delete();
        return back()->with('success', 'Punca Risiko berjaya dihapus');
    }

    /**
     * Jenis Aset
     */
    public function jenisAset()
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $jenisAset = JenisAset::paginate(15);
        return view('admin.data.jenis-aset', compact('jenisAset'));
    }

    public function storeJenisAset()
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $validated = request()->validate(['nama' => 'required|string|unique:jenis_asets']);
        JenisAset::create($validated);
        return back()->with('success', 'Jenis Aset berjaya ditambah');
    }

    public function updateJenisAset(JenisAset $jenisAset)
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $validated = request()->validate(['nama' => 'required|string|unique:jenis_asets,nama,' . $jenisAset->id]);
        $jenisAset->update($validated);
        return back()->with('success', 'Jenis Aset berjaya dikemaskini');
    }

    public function destroyJenisAset(JenisAset $jenisAset)
    {
        abort_if(!Auth::user()->isAdmin(), 403);
        $jenisAset->delete();
        return back()->with('success', 'Jenis Aset berjaya dihapus');
    }
}
