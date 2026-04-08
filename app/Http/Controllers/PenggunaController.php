<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Agensi;
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class PenggunaController extends Controller
{
    /**
     * Show pengguna daftar
     */
    public function daftar()
    {
        return view('pengguna.daftar');
    }

    /**
     * Store pengguna baru
     */
    public function store()
    {
        $validated = request()->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'nama_agensi' => 'required_if:peranan,agensi|string',
            'no_tel_agensi' => 'required_if:peranan,agensi|string',
            'website' => 'nullable|url',
            'nama_pic' => 'required_if:peranan,agensi|string',
            'notel_pic' => 'required_if:peranan,agensi|string',
            'emel_pic' => 'required_if:peranan,agensi|email',
            'sektor_pic' => 'required_if:peranan,agensi|string',
            'jenis_agensi' => 'required_if:peranan,agensi|string',
        ]);

        $user = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'peranan' => request('peranan', 'agensi'),
        ]);

        if ($user->isAgensi()) {
            Agensi::create([
                'user_id' => $user->id,
                'nama_agensi' => $validated['nama_agensi'],
                'no_tel_agensi' => $validated['no_tel_agensi'],
                'website' => $validated['website'],
                'nama_pic' => $validated['nama_pic'],
                'notel_pic' => $validated['notel_pic'],
                'emel_pic' => $validated['emel_pic'],
                'sektor_pic' => $validated['sektor_pic'],
                'jenis_agensi' => $validated['jenis_agensi'],
            ]);
        }

        // Kirim email sambutan kepada user baru
        Mail::to($user->email)->send(new WelcomeMail($user));

        Auth::login($user);

        return redirect('/dashboard')->with('success', 'Pendaftaran berjaya! Email sambutan telah dihantar ke email anda.');
    }

    /**
     * Show senarai pengguna (Admin)
     */
    public function index()
    {
        abort_if(!Auth::user()->isAdmin(), 403);

        $pengguna = User::paginate(15);
        return view('admin.pengguna.index', compact('pengguna'));
    }

    /**
     * Show detail pengguna (Admin)
     */
    public function show(User $pengguna)
    {
        abort_if(!Auth::user()->isAdmin(), 403);

        return view('admin.pengguna.show', compact('pengguna'));
    }

    /**
     * Edit pengguna (Admin)
     */
    public function edit(User $pengguna)
    {
        abort_if(!Auth::user()->isAdmin(), 403);

        return view('admin.pengguna.edit', compact('pengguna'));
    }

    /**
     * Update pengguna (Admin)
     */
    public function update(User $pengguna)
    {
        abort_if(!Auth::user()->isAdmin(), 403);

        $validated = request()->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $pengguna->id,
            'peranan' => 'required|in:admin,agensi',
        ]);

        $pengguna->update($validated);

        return redirect()->route('pengguna.show', $pengguna->id)
            ->with('success', 'Pengguna berjaya dikemaskini');
    }

    /**
     * Delete pengguna (Admin)
     */
    public function destroy(User $pengguna)
    {
        abort_if(!Auth::user()->isAdmin(), 403);

        $pengguna->delete();

        return redirect()->route('pengguna.index')
            ->with('success', 'Pengguna berjaya dihapus');
    }
}
