<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\JenisHewan;
use App\Models\RasHewan;
use App\Models\KodeTindakan;

class AdministratorController extends Controller
{
    public function dashboard()
    {
        $users = User::all();
        $jenis = JenisHewan::all();
        $ras = RasHewan::all();
        $tindakan = KodeTindakan::all();

        return view('administrator.dashboard', compact('users', 'jenis', 'ras', 'tindakan'));
    }
}
