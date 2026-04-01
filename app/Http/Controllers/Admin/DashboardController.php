<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Idm;
use App\Models\ProfilDesa;
use App\Models\Infografis;
use App\Models\Listing;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahBerita = Berita::count();
        $jumlahIdm = Idm::count();
        $jumlahInfografis = Infografis::count();
        $jumlahListing = Listing::count();
        $profil = ProfilDesa::first();
        $beritaTerbaru = Berita::latest()->take(5)->get();
        $idmTerbaru = Idm::latest()->first();

        return view('admin.dashboard', compact(
            'jumlahBerita',
            'jumlahIdm',
            'jumlahInfografis',
            'jumlahListing',
            'profil',
            'beritaTerbaru',
            'idmTerbaru'
        ));
    }
}
