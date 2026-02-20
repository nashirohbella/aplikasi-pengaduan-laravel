<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin' || $user->role === 'staff') {
            // Dashboard Admin/Staff
            $totalPengaduan = Pengaduan::count();
            $pengaduanPending = Pengaduan::where('status', 'pending')->count();
            $pengaduanDiproses = Pengaduan::where('status', 'diproses')->count();
            $pengaduanSelesai = Pengaduan::where('status', 'selesai')->count();
            $pengaduanDitolak = Pengaduan::where('status', 'ditolak')->count();
            
            $recentPengaduans = Pengaduan::with('user')->latest()->limit(5)->get();
            $totalUsers = User::where('role', 'mahasiswa')->count();

            return view('dashboard.admin', compact(
                'totalPengaduan',
                'pengaduanPending',
                'pengaduanDiproses',
                'pengaduanSelesai',
                'pengaduanDitolak',
                'recentPengaduans',
                'totalUsers'
            ));
        } else {
            // Dashboard Mahasiswa
            $myPengaduans = Pengaduan::where('user_id', $user->id)->latest()->limit(5)->get();
            $totalMyPengaduans = Pengaduan::where('user_id', $user->id)->count();
            $myPengaduansPending = Pengaduan::where('user_id', $user->id)->where('status', 'pending')->count();
            $myPengaduansSelesai = Pengaduan::where('user_id', $user->id)->where('status', 'selesai')->count();

            return view('dashboard.mahasiswa', compact(
                'myPengaduans',
                'totalMyPengaduans',
                'myPengaduansPending',
                'myPengaduansSelesai'
            ));
        }
    }
}
