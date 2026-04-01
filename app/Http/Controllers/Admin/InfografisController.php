<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Infografis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InfografisController extends Controller
{
    public function index() {
        $infografis = Infografis::orderBy('urutan')->paginate(10);
        return view('admin.infografis.index', compact('infografis'));
    }

    public function create() { return view('admin.infografis.create'); }

    public function store(Request $request) {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'deskripsi' => 'nullable|string',
            'urutan' => 'nullable|integer',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('infografis', 'public');
        }

        Infografis::create($validated);
        return redirect()->route('admin.infografis.index')->with('success', 'Infografis berhasil ditambahkan!');
    }

    public function edit(Infografis $infografis) { return view('admin.infografis.edit', compact('infografis')); }

    public function update(Request $request, Infografis $infografis) {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'deskripsi' => 'nullable|string',
            'urutan' => 'nullable|integer',
        ]);

        if ($request->hasFile('gambar')) {
            if ($infografis->gambar) { Storage::disk('public')->delete($infografis->gambar); }
            $validated['gambar'] = $request->file('gambar')->store('infografis', 'public');
        }

        $infografis->update($validated);
        return redirect()->route('admin.infografis.index')->with('success', 'Infografis berhasil diupdate!');
    }

    public function destroy(Infografis $infografis) {
        if ($infografis->gambar) { Storage::disk('public')->delete($infografis->gambar); }
        $infografis->delete();
        return redirect()->route('admin.infografis.index')->with('success', 'Infografis berhasil dihapus!');
    }
}
