<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jamaah;
use App\Models\Paket;
use App\Models\Blog;
use App\Models\User;
use App\Models\Gallery;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $totalJamaah = Jamaah::count();
        $totalPaket = Paket::count();
        $totalBlog = Blog::count();
        $totalUser = User::count();

        // Get recent registrations
        $recentRegistrations = Jamaah::with('paket')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get popular packages
        $popularPackages = Paket::withCount('jamaahs')
            ->orderBy('jamaahs_count', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalJamaah',
            'totalPaket',
            'totalBlog',
            'totalUser',
            'recentRegistrations',
            'popularPackages'
        ));
    }
}
