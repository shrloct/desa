<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Idm;
use Illuminate\Http\Request;

class IdmController extends Controller
{
    public function index()
    {
        $idms = Idm::latest()->paginate(10);
        return view('admin.idm.index', compact('idms'));
    }

    public function create()
    {
        return view('admin.idm.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun' => 'required',
            'indeks_sosial' => 'required|numeric',
            'indeks_ekonomi' => 'required|numeric',
            'indeks_ekologi' => 'required|numeric',
        ]);

        $rata2 = ($validated['indeks_sosial'] + $validated['indeks_ekonomi'] + $validated['indeks_ekologi']) / 3;
        $validated['nilai_idm'] = $rata2;
        $validated['status_desa'] = $rata2 > 80 ? 'Mandiri' : ($rata2 > 60 ? 'Maju' : 'Berkembang');

        Idm::create($validated);

        return redirect()->route('admin.idm.index')
            ->with('success', 'Data IDM berhasil disimpan');
    }

    public function edit(Idm $idm)
    {
        return view('admin.idm.edit', compact('idm'));
    }

    public function update(Request $request, Idm $idm)
    {
        $validated = $request->validate([
            'tahun' => 'required',
            'indeks_sosial' => 'required|numeric',
            'indeks_ekonomi' => 'required|numeric',
            'indeks_ekologi' => 'required|numeric',
        ]);

        $rata2 = ($validated['indeks_sosial'] + $validated['indeks_ekonomi'] + $validated['indeks_ekologi']) / 3;
        $validated['nilai_idm'] = $rata2;
        $validated['status_desa'] = $rata2 > 80 ? 'Mandiri' : ($rata2 > 60 ? 'Maju' : 'Berkembang');

        $idm->update($validated);

        return redirect()->route('admin.idm.index')
            ->with('success', 'Data IDM berhasil diupdate');
    }

    public function destroy(Idm $idm)
    {
        $idm->delete();
        return redirect()->route('admin.idm.index')
            ->with('success', 'Data IDM berhasil dihapus');
    }
}
