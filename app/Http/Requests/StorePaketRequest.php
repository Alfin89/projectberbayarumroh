<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaketRequest extends FormRequest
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
        ];
    }
}
