<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Jamaah;
use App\Models\Paket;
use Illuminate\Support\Facades\Response;

class JamaahController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $query = Jamaah::with('paket');

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status_pendaftaran', $request->status);
        }

        // Filter by package
        if ($request->has('paket_id') && $request->paket_id != '') {
            $query->where('paket_id', $request->paket_id);
        }

        // Search by name or email
        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $jamaahs = $query->orderBy('created_at', 'desc')
            ->paginate(10);

        $packages = Paket::all();

        return view('admin.jamaah.index', compact('jamaahs', 'packages'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $packages = Paket::where('status', 'aktif')
            ->where('tersedia', '>', 0)
            ->orderBy('nama_paket')
            ->get();

        return view('admin.jamaah.create', compact('packages'));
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
            'paket_id' => 'required|exists:pakets,id',
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|unique:jamaahs,email',
            'phone' => 'required|string|max:20',
            'alamat' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:-17 years',
            'no_ktp' => 'required|string|size:16|unique:jamaahs,no_ktp',
            'no_passport' => 'nullable|string|max:20',
            'status_pendaftaran' => 'required|in:pending,approved,rejected',
        ]);

        // Check if package still has availability
        $paket = Paket::findOrFail($request->paket_id);
        if ($request->status_pendaftaran === 'approved' && $paket->tersedia <= 0) {
            return redirect()->back()->withInput()->withErrors(['paket_id' => 'Kuota paket ini sudah penuh.']);
        }

        // Create jamaah
        $jamaah = Jamaah::create([
            'paket_id' => $request->paket_id,
            'nama_lengkap' => $request->nama_lengkap,
            'email' => $request->email,
            'phone' => $request->phone,
            'alamat' => $request->alamat,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'no_ktp' => $request->no_ktp,
            'no_passport' => $request->no_passport,
            'status_pendaftaran' => $request->status_pendaftaran,
        ]);

        // Decrease package availability if approved
        if ($request->status_pendaftaran === 'approved') {
            $paket->decrement('tersedia');
        }

        return redirect()->route('admin.jamaah.index')->with('success', 'Data jamaah berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Jamaah  $jamaah
     * @return \Illuminate\Http\Response
     */
    public function show(Jamaah $jamaah)
    {
        return view('admin.jamaah.show', compact('jamaah'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Jamaah  $jamaah
     * @return \Illuminate\Http\Response
     */
    public function edit(Jamaah $jamaah)
    {
        $packages = Paket::where('status', 'aktif')
            ->orderBy('nama_paket')
            ->get();

        return view('admin.jamaah.edit', compact('jamaah', 'packages'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Jamaah  $jamaah
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Jamaah $jamaah)
    {
        $request->validate([
            'paket_id' => 'required|exists:pakets,id',
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|unique:jamaahs,email,'.$jamaah->id,
            'phone' => 'required|string|max:20',
            'alamat' => 'required|string',
            'jenis_kelamin' => 'required|in:L,P',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:-17 years',
            'no_ktp' => 'required|string|size:16|unique:jamaahs,no_ktp,'.$jamaah->id,
            'no_passport' => 'nullable|string|max:20',
            'status_pendaftaran' => 'required|in:pending,approved,rejected',
        ]);

        // Store previous status and package
        $previousStatus = $jamaah->status_pendaftaran;
        $previousPaketId = $jamaah->paket_id;

        // Update jamaah
        $jamaah->update($request->except('_token', '_method'));

        // Handle package availability changes
        if ($previousStatus !== $request->status_pendaftaran || $previousPaketId !== $request->paket_id) {
            // If previously approved and now not approved, increase previous package availability
            if ($previousStatus === 'approved') {
                $previousPaket = Paket::find($previousPaketId);
                if ($previousPaket) {
                    $previousPaket->increment('tersedia');
                }
            }

            // If now approved, decrease new package availability
            if ($request->status_pendaftaran === 'approved') {
                $newPaket = Paket::find($request->paket_id);
                if ($newPaket && $newPaket->tersedia > 0) {
                    $newPaket->decrement('tersedia');
                } else {
                    return redirect()->back()->withInput()->withErrors(['paket_id' => 'Kuota paket ini sudah penuh.']);
                }
            }
        }

        return redirect()->route('admin.jamaah.index')->with('success', 'Data jamaah berhasil diperbarui.');
    }

    /**
     * Approve the specified jamaah registration.
     *
     * @param  \App\Models\Jamaah  $jamaah
     * @return \Illuminate\Http\Response
     */
    public function approve(Jamaah $jamaah)
    {
        $jamaah->update(['status_pendaftaran' => 'approved']);

        return redirect()->back()->with('success', 'Pendaftaran jamaah berhasil disetujui.');
    }

    /**
     * Reject the specified jamaah registration.
     *
     * @param  \App\Models\Jamaah  $jamaah
     * @return \Illuminate\Http\Response
     */
    public function reject(Jamaah $jamaah)
    {
        // Increase package availability when rejecting
        $jamaah->paket->increment('tersedia');

        $jamaah->update(['status_pendaftaran' => 'rejected']);

        return redirect()->back()->with('success', 'Pendaftaran jamaah berhasil ditolak.');
    }

    /**
     * Export jamaah data to CSV.
     *
     * @return \Illuminate\Http\Response
     */
    public function export()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="jamaahs.csv"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Nama Lengkap', 'Email', 'Phone', 'Alamat', 'Jenis Kelamin', 'Tempat Lahir', 'Tanggal Lahir', 'No KTP', 'No Passport', 'Status Pendaftaran', 'Tanggal Daftar', 'Paket']);

            $jamaahs = Jamaah::with('paket')->get();

            foreach ($jamaahs as $jamaah) {
                fputcsv($file, [
                    $jamaah->id,
                    $jamaah->nama_lengkap,
                    $jamaah->email,
                    $jamaah->phone,
                    $jamaah->alamat,
                    $jamaah->jenis_kelamin,
                    $jamaah->tempat_lahir,
                    $jamaah->tanggal_lahir,
                    $jamaah->no_ktp,
                    $jamaah->no_passport,
                    $jamaah->status_pendaftaran,
                    $jamaah->tanggal_daftar,
                    $jamaah->paket->nama_paket,
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Jamaah  $jamaah
     * @return \Illuminate\Http\Response
     */
    public function destroy(Jamaah $jamaah)
    {
        // If the registration was approved, increase package availability
        if ($jamaah->status_pendaftaran === 'approved') {
            $jamaah->paket->increment('tersedia');
        }

        $jamaah->delete();

        return redirect()->route('admin.jamaah.index')->with('success', 'Data jamaah berhasil dihapus.');
    }
}
