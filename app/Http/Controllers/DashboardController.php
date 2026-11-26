<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Pelanggan;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahMahasiswa = Mahasiswa::count();
        $jumlahPelanggan = Pelanggan::count();
        $jumlahUser = User::count();

        return view('admin.dashboard', compact(
            'jumlahMahasiswa',
            'jumlahPelanggan',
            'jumlahUser'
        ));
    }
}
