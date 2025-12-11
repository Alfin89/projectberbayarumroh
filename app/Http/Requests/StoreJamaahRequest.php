<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreJamaahRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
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
        ];
    }
}
