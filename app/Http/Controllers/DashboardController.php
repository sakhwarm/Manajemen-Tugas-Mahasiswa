<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $data = array(
            "title" => "Dashboard",
            "menuDashboard" => "active",
            "jumlahUser"=> User::count(),
            "jumlahAdmin"=> User::where('pengguna','Admin')->count(),
            "jumlahMahasiswa"=> User::where('pengguna','Mahasiswa')->count(),
            "jumlahSudahDitugaskan"=> User::where('pengguna','Mahasiswa')->where('is_tugas',True)->count(),
             "jumlahBelumDitugaskan"=> User::where('pengguna','Mahasiswa')->where('is_tugas',False)->count(),
        );
        return view('dashboard', $data);
    }
}
