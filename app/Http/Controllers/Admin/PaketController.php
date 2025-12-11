<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paket;
use Illuminate\Support\Facades\Storage;

class PaketController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Paket::query();

        // Filter by jenis paket
        if ($request->has('jenis') && $request->jenis != '') {
            $query->where('jenis_paket', $request->jenis);
        }

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Search by name
        if ($request->has('search') && $request->search != '') {
            $query->where('nama_paket', 'like', '%' . $request->search . '%');
        }

        $packages = $query->paginate(10);

        return view('admin.paket.index', compact('packages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.paket.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:255',
            'jenis_paket' => 'required|in:umroh,haji',
            'harga' => 'required|numeric|min:0',
            'durasi' => 'required|string|max:100',
            'keberangkatan' => 'required|date|after:today',
            'kuota' => 'required|integer|min:1',
            'deskripsi' => 'required|string',
            'fasilitas' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $data = $request->except('image');

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('paket', 'public');
        }

        // Set tersedia to kuota initially
        $data['tersedia'] = $request->kuota;

        Paket::create($data);

        return redirect()->route('admin.paket.index')->with('success', 'Paket berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Paket  $paket
     * @return \Illuminate\Http\Response
     */
    public function show(Paket $paket)
    {
        return view('admin.paket.show', compact('paket'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Paket  $paket
     * @return \Illuminate\Http\Response
     */
    public function edit(Paket $paket)
    {
        return view('admin.paket.edit', compact('paket'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Paket  $paket
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Paket $paket)
    {
        $request->validate([
            'nama_paket' => 'required|string|max:255',
            'jenis_paket' => 'required|in:umroh,haji',
            'harga' => 'required|numeric|min:0',
            'durasi' => 'required|string|max:100',
            'keberangkatan' => 'required|date|after:today',
            'kuota' => 'required|integer|min:1',
            'deskripsi' => 'required|string',
            'fasilitas' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $data = $request->except('image');

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($paket->image) {
                Storage::disk('public')->delete($paket->image);
            }
            $data['image'] = $request->file('image')->store('paket', 'public');
        }

        // Update tersedia if kuota changed
        if ($request->kuota != $paket->kuota) {
            $selisih = $request->kuota - $paket->kuota;
            $data['tersedia'] = max(0, $paket->tersedia + $selisih);
        }

        $paket->update($data);

        return redirect()->route('admin.paket.index')->with('success', 'Paket berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Paket  $paket
     * @return \Illuminate\Http\Response
     */
    public function destroy(Paket $paket)
    {
        // Delete all related jamaahs first
        $paket->jamaahs()->delete();
        
        // Delete image if exists
        if ($paket->image) {
            Storage::disk('public')->delete($paket->image);
        }

        $paket->delete();

        return redirect()->route('admin.paket.index')->with('success', 'Paket berhasil dihapus.');
    }
}
