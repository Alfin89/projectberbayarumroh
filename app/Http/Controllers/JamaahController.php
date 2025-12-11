<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jamaah;
use App\Models\Paket;

class JamaahController extends Controller
{
    /**
     * Show the form for creating a new jamaah.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $packages = Paket::where('status', 'aktif')
            ->where('tersedia', '>', 0)
            ->orderBy('nama_paket')
            ->get();

        return view('public.jamaah.create', compact('packages'));
    }

    /**
     * Store a newly created jamaah in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            \Log::info('Jamaah registration started', ['request_data' => $request->all()]);
            
            $validatedData = $request->validate([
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
            ]);

            \Log::info('Jamaah registration validated', ['validated_data' => $validatedData]);

            // Check if package still has availability
            $paket = Paket::findOrFail($validatedData['paket_id']);
            \Log::info('Package found', ['paket_id' => $paket->id, 'tersedia' => $paket->tersedia]);
            
            if ($paket->tersedia <= 0) {
                \Log::warning('Package full', ['paket_id' => $paket->id]);
                return redirect()->back()->withInput()->withErrors(['paket_id' => 'Kuota paket ini sudah penuh.']);
            }

            // Log before creating jamaah
            \Log::info('Creating jamaah record');

            // Create jamaah
            $jamaah = Jamaah::create([
                'paket_id' => $validatedData['paket_id'],
                'nama_lengkap' => $validatedData['nama_lengkap'],
                'email' => $validatedData['email'],
                'phone' => $validatedData['phone'],
                'alamat' => $validatedData['alamat'],
                'jenis_kelamin' => $validatedData['jenis_kelamin'],
                'tempat_lahir' => $validatedData['tempat_lahir'],
                'tanggal_lahir' => $validatedData['tanggal_lahir'],
                'no_ktp' => $validatedData['no_ktp'],
                'no_passport' => $validatedData['no_passport'] ?? null,
                'status_pendaftaran' => 'pending',
                // tanggal_daftar akan diisi otomatis oleh database karena useCurrent()
            ]);

            \Log::info('Jamaah created successfully', ['jamaah_id' => $jamaah->id]);

            // Decrease package availability
            $paket->decrement('tersedia');
            \Log::info('Package availability decreased', ['paket_id' => $paket->id, 'tersedia' => $paket->tersedia]);

            return redirect()->route('jamaah.success')->with('success', 'Pendaftaran berhasil! Silakan tunggu konfirmasi dari admin.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Jamaah registration validation error', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            
            return redirect()->back()->withInput()->withErrors($e->errors());
        } catch (\Exception $e) {
            // Log the error for debugging
            \Log::error('Jamaah registration error: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Return back with error message
            return redirect()->back()->withInput()->withErrors(['error' => 'Terjadi kesalahan saat melakukan pendaftaran: ' . $e->getMessage()]);
        }
    }

    /**
     * Show the success page.
     *
     * @return \Illuminate\Http\Response
     */
    public function success()
    {
        return view('public.jamaah.success');
    }
}
