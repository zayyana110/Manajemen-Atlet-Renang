<?php

namespace App\Http\Controllers;

use App\Models\Athlete;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AthleteController extends Controller
{
    public function index()
    {
        $athletes = Athlete::orderBy('name')->get();
        return view('athletes.index', compact('athletes'));
    }

    public function create()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }
        return view('athletes.create');
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'name'   => 'required|string|max:255',
            'age'    => 'nullable|integer|min:1',
            'club'   => 'nullable|string|max:255',
            'events' => 'nullable|string',
        ]);

        // Jika klub input kosong → pakai klub user
        $data['club'] = $data['club'] ?: Auth::user()->club;

        Athlete::create($data);

        return redirect()->route('athletes.index')
            ->with('success', 'Atlet berhasil ditambahkan.');
    }

    public function show(Athlete $athlete)
    {
        return view('athletes.show', compact('athlete'));
    }

    public function edit(Athlete $athlete)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        return view('athletes.edit', compact('athlete'));
    }

    public function update(Request $request, Athlete $athlete)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'name'   => 'required|string|max:255',
            'age'    => 'nullable|integer|min:1',
            'club'   => 'nullable|string|max:255',
            'events' => 'nullable|string',
        ]);

        // Jika club tidak diisi → tetap gunakan club sebelumnya / club user
        if (empty($data['club'])) {
            $data['club'] = $athlete->club ?? Auth::user()->club;
        }

        $athlete->update($data);

        return redirect()->route('athletes.index')
            ->with('success', 'Atlet berhasil diperbarui.');
    }

    public function destroy(Athlete $athlete)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $athlete->delete();
        return redirect()->route('athletes.index')
            ->with('success', 'Atlet berhasil dihapus.');
    }
}
