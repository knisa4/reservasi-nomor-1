<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilTindakan extends Model
{
    protected $table = 'hasil_tindakans';
    protected $guarded = ['id'];

    // Casting data JSON agar otomatis jadi array/object PHP
    protected $casts = [
        'data_skin_analyzer' => 'array',
    ];

    // Relasi balik ke reservasi
    public function reservasi(): BelongsTo
    {
        return $this->belongsTo(DataReservasi::class, 'reservasi_id');
    }

    // Mempermudah akses data pasien lewat rekam medis
    public function pasien(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pasien_id');
    }

    public function dokter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dokter_id');
    }
}
