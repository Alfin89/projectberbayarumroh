<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paket;

class PaketController extends Controller
{
    /**
     * Display a listing of the packages.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Paket::where('status', 'aktif');

        // Filter by jenis paket
        if ($request->has('jenis') && $request->jenis != '') {
            $query->where('jenis_paket', $request->jenis);
        }

        // Filter by price range
        if ($request->has('min_price') && $request->min_price != '') {
            $query->where('harga', '>=', $request->min_price);
        }

        if ($request->has('max_price') && $request->max_price != '') {
            $query->where('harga', '<=', $request->max_price);
        }

        // Search by name
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_paket', 'like', '%' . $request->search . '%');
        }

        $packages = $query->paginate(9);

        return view('public.paket.index', compact('packages'));
    }

    /**
     * Display the specified package.
     *
     * @param  \App\Models\Paket  $paket
     * @return \Illuminate\Http\Response
     */
    public function show(Paket $paket)
    {
        return view('public.paket.show', compact('paket'));
    }
}
