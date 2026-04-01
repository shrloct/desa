<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ListingController extends Controller
{
    public function index() {
        $listings = Listing::latest()->paginate(10);
        return view('admin.listing.index', compact('listings'));
    }

    public function create() { return view('admin.listing.create'); }

    public function store(Request $request) {
        $validated = $request->validate([
            'kategori' => 'required|string|max:255',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'file_lampiran' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:5120',
        ]);

        if ($request->hasFile('file_lampiran')) {
            $validated['file_lampiran'] = $request->file('file_lampiran')->store('listings', 'public');
        }

        Listing::create($validated);
        return redirect()->route('admin.listing.index')->with('success', 'Data listing berhasil ditambahkan!');
    }

    public function edit(Listing $listing) { return view('admin.listing.edit', compact('listing')); }

    public function update(Request $request, Listing $listing) {
        $validated = $request->validate([
            'kategori' => 'required|string|max:255',
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'file_lampiran' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx|max:5120',
        ]);

        if ($request->hasFile('file_lampiran')) {
            if ($listing->file_lampiran) { Storage::disk('public')->delete($listing->file_lampiran); }
            $validated['file_lampiran'] = $request->file('file_lampiran')->store('listings', 'public');
        }

        $listing->update($validated);
        return redirect()->route('admin.listing.index')->with('success', 'Data listing berhasil diupdate!');
    }

    public function destroy(Listing $listing) {
        if ($listing->file_lampiran) { Storage::disk('public')->delete($listing->file_lampiran); }
        $listing->delete();
        return redirect()->route('admin.listing.index')->with('success', 'Data listing berhasil dihapus!');
    }
}
