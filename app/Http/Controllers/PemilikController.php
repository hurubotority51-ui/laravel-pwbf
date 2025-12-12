<?php

namespace App\Http\Controllers;

use App\Models\RekamMedis;

class PemilikController extends Controller
{
    public function dashboard()
    {
        // ambil integer iduser dari auth
        $user = auth()->user();

        // setiap user memiliki satu pemilik
        $pemilik = $user->pemilik;

        // ambil semua pet milik pemilik ini
        $pets = $pemilik->pets;

        // ambil rekam medis semua pet milik user
        $rekamMedis = RekamMedis::whereIn('idpet', $pets->pluck('idpet'))->get();

        return view('pemilik.dashboard', compact('pets', 'rekamMedis'));
    }
}
