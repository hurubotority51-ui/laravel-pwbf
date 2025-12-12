<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Pemilik;

class ResepsionisController extends Controller
{
    public function dashboard()
    {
        $pets = Pet::with('pemilik')->get();
        $pemilik = Pemilik::all();

        return view('resepsionis.dashboard', compact('pets', 'pemilik'));
    }
}
