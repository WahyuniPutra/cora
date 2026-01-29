<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;
use App\Models\User;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman utama dengan statistik.
     */
    public function index()
    {
        // Redirect jika sudah login
        if (Auth::check()) {
            return Auth::user()->role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('stakeholder.dashboard');
        }

        // Ambil statistik untuk publik
        $totalProjects = Project::count();
        $totalStakeholders = User::stakeholder()->count();
        
        // Hitung institusi unik dari user stakeholder
        $totalInstitutions = User::stakeholder()
            ->whereNotNull('institution')
            ->where('institution', '!=', '')
            ->distinct('institution')
            ->count('institution');

        return view('welcome', compact('totalProjects', 'totalStakeholders', 'totalInstitutions'));
    }
}
