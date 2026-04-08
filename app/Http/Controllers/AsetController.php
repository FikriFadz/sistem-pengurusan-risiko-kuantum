<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use Illuminate\Support\Facades\Auth;

class AsetController extends Controller
{
    /**
     * Show agensi asets
     */
    public function index()
    {
        $agensi = Auth::user()->agensi;
        $aset = $agensi->asets()->paginate(15);
        return view('agensi.aset.index', compact('aset'));
    }

    /**
     * Show form untuk tambah aset
     */
    public function create()
    {
        $jenisAset = \App\Models\JenisAset::all();
        return view('agensi.aset.create', compact('jenisAset'));
    }

    /**
     * Store aset baru
     */
    public function store()
    {
        $validated = request()->validate([
            'jenis_aset_id' => 'required|exists:jenis_asets,id',
            'nama_aset' => 'required|string|max:255',
        ]);

        $agensi = Auth::user()->agensi;
        $agensi->asets()->create($validated);

        return redirect()->route('agensi.aset.index')
            ->with('success', 'Aset berjaya ditambah');
    }

    /**
     * Show edit form
     */
    public function edit(Aset $aset)
    {
        if ($aset->agensi_id !== Auth::user()->agensi->id) {
            abort(403);
        }

        $jenisAset = \App\Models\JenisAset::all();
        return view('agensi.aset.edit', compact('aset', 'jenisAset'));
    }

    /**
     * Update aset
     */
    public function update(Aset $aset)
    {
        if ($aset->agensi_id !== Auth::user()->agensi->id) {
            abort(403);
        }

        $validated = request()->validate([
            'jenis_aset_id' => 'required|exists:jenis_asets,id',
            'nama_aset' => 'required|string|max:255',
        ]);

        $aset->update($validated);

        return redirect()->route('aset.index')
            ->with('success', 'Aset berjaya dikemaskini');
    }

    /**
     * Delete aset
     */
    public function destroy(Aset $aset)
    {
        if ($aset->agensi_id !== Auth::user()->agensi->id) {
            abort(403);
        }

        $aset->delete();

        return redirect()->route('agensi.aset.index')
            ->with('success', 'Aset berjaya dihapus');
    }
}
