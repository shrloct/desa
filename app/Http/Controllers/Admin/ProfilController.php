<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
    {
        $profil = ProfilDesa::first();
        return view('admin.profil.index', compact('profil'));
    }

    public function create()
    {
        return view('admin.profil.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_desa' => 'required|string|max:255',
            'nama_kepala_desa' => 'required|string|max:255',
            'nip_kepala_desa' => 'nullable|string|max:20',
            'alamat_kantor' => 'required|string',
            'visi' => 'required|string',
            'misi' => 'required|string',
            'logo_desa' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto_kantor' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        if ($request->hasFile('logo_desa')) {
            $validated['logo_desa'] = $request->file('logo_desa')->store('profil', 'public');
        }

        if ($request->hasFile('foto_kantor')) {
            $validated['foto_kantor'] = $request->file('foto_kantor')->store('profil', 'public');
        }

        ProfilDesa::create($validated);

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil desa berhasil ditambahkan!');
    }

    public function edit(ProfilDesa $profil)
    {
        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request, ProfilDesa $profil)
    {
        $validated = $request->validate([
            'nama_desa' => 'required|string|max:255',
            'nama_kepala_desa' => 'required|string|max:255',
            'nip_kepala_desa' => 'nullable|string|max:20',
            'alamat_kantor' => 'required|string',
            'visi' => 'required|string',
            'misi' => 'required|string',
            'logo_desa' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'foto_kantor' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'telepon' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        if ($request->hasFile('logo_desa')) {
            if ($profil->logo_desa) {
                Storage::disk('public')->delete($profil->logo_desa);
            }
            $validated['logo_desa'] = $request->file('logo_desa')->store('profil', 'public');
        }

        if ($request->hasFile('foto_kantor')) {
            if ($profil->foto_kantor) {
                Storage::disk('public')->delete($profil->foto_kantor);
            }
            $validated['foto_kantor'] = $request->file('foto_kantor')->store('profil', 'public');
        }

        $profil->update($validated);

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil desa berhasil diupdate!');
    }

    public function destroy(ProfilDesa $profil)
    {
        if ($profil->logo_desa) {
            Storage::disk('public')->delete($profil->logo_desa);
        }
        if ($profil->foto_kantor) {
            Storage::disk('public')->delete($profil->foto_kantor);
        }

        $profil->delete();

        return redirect()->route('admin.profil.index')
            ->with('success', 'Profil desa berhasil dihapus!');
    }
}
