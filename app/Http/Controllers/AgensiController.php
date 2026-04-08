<?php

namespace App\Http\Controllers;

use App\Models\Agensi;
use Illuminate\Http\Request;

class AgensiController extends Controller
{
    /**
     * Display a listing of all agencies
     */
    public function index()
    {
        $agensis = Agensi::with(['user', 'daftarRisikos', 'asets'])->get();

        return view('admin.agensi.index', [
            'agensis' => $agensis
        ]);
    }
}
