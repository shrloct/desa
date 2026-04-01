<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\ProfilDesa;
use App\Models\Idm;
use App\Models\Listing;
use App\Models\Infografis;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Halaman Home
    public function index()
    {
        $beritas = Berita::where('status', 'published')
            ->latest()
            ->take(3)
            ->get();

        $profil = ProfilDesa::first();

        return view('frontend.home', compact('beritas', 'profil'));
    }

    // Halaman Profil
    public function profil()
    {
        $profil = ProfilDesa::first();
        return view('frontend.profil', compact('profil'));
    }

    // Halaman IDM
    public function idm()
    {
        $dataIdm = Idm::latest()->get();
        return view('frontend.idm', compact('dataIdm'));
    }

    // Halaman Berita
    public function berita()
    {
        $beritas = Berita::where('status', 'published')
            ->latest()
            ->paginate(9);
        return view('frontend.berita', compact('beritas'));
    }

    // Halaman Listing Data
    public function listing()
    {
        $listings = Listing::latest()->get();
        return view('frontend.listing', compact('listings'));
    }
}
