<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_paket',
        'jenis_paket',
        'harga',
        'durasi',
        'keberangkatan',
        'kuota',
        'tersedia',
        'deskripsi',
        'fasilitas',
        'image',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'harga' => 'decimal:2',
        'keberangkatan' => 'date',
    ];

    /**
     * Get the jamaahs for the paket.
     */
    public function jamaahs()
    {
        return $this->hasMany(Jamaah::class);
    }
}
