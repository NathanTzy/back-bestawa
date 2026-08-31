<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Testimoni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimoniController extends Controller
{
    public function index()
    {
        $testimonis = Testimoni::latest()->paginate(10);
        return view('backend.dashboard.testimoni.index', compact('testimonis'));
    }

    public function create()
    {
        return view('backend.dashboard.testimoni.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'umur' => 'required|numeric|min:1|max:120',
            'asal' => 'required|string|max:255',
            'isi'  => 'required|string',
            'kategori'  => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('testimoni', 'public');
        }

        Testimoni::create($validated);

        return redirect()->route('dashboard.testimoni.index')
                         ->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit(Testimoni $testimoni)
    {
        return view('backend.dashboard.testimoni.edit', compact('testimoni'));
    }

    public function update(Request $request, Testimoni $testimoni)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'umur' => 'required|numeric|min:1|max:120',
            'asal' => 'required|string|max:255',
            'isi'  => 'required|string',
            'kategori'  => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($testimoni->foto && Storage::disk('public')->exists($testimoni->foto)) {
                Storage::disk('public')->delete($testimoni->foto);
            }
            $validated['foto'] = $request->file('foto')->store('testimoni', 'public');
        }

        $testimoni->update($validated);

        return redirect()->route('dashboard.testimoni.index')
                         ->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimoni $testimoni)
    {
        if ($testimoni->foto && Storage::disk('public')->exists($testimoni->foto)) {
            Storage::disk('public')->delete($testimoni->foto);
        }

        $testimoni->delete();

        return redirect()->route('dashboard.testimoni.index')
                         ->with('success', 'Testimoni berhasil dihapus.');
    }
}