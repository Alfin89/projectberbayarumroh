<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paket;
use App\Models\Blog;
use App\Models\Gallery;
use App\Models\Setting;

class HomeController extends Controller
{
    /**
     * Show the application homepage.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Get featured packages (active status and limit to 6)
        $packages = Paket::where('status', 'aktif')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('public.welcome', compact('packages'));
    }

    /**
     * Show the about page.
     *
     * @return \Illuminate\Http\Response
     */
    public function about()
    {
        return view('public.about');
    }

    /**
     * Show the contact page.
     *
     * @return \Illuminate\Http\Response
     */
    public function contact()
    {
        return view('public.contact');
    }
}
