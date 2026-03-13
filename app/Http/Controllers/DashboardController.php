<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Menampilkan halaman dashboard (kita akan buat view-nya setelah ini)
        return view('dashboard.index');
    }
}