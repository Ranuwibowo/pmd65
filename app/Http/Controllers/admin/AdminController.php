<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Mahasiswa;
use App\Models\Soal;
use Illuminate\view\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use PHPUnit\Metadata\UsesNamespace;

class AdminController extends Controller
{
    public function dashboard(): View{
        // Total  users

    $allUsers = User::with('mahasiswa')->where('role','user')->get();
    $Tuser = User::where('role','user')->count('id');
    $Tisidata = Mahasiswa::count();
    $Tsoal = Soal::count();

    return view('admin.dashboard',compact('Tuser','Tisidata','Tsoal','allUsers'));
    }

}
