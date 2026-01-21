<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = [
        'dosen_id',
        'tanggal',
        'jam_mulai',
        'jam_selesai',
        'is_available'
    ];

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }

    public function booking()
    {
        return $this->hasOne(Booking::class);
    }
}
