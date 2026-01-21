<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     * (INI YANG TADI HILANG)
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // <--- Penting: Tambahkan 'role' di sini agar bisa diisi
    ];

    /**
     * The attributes that should be hidden for serialization.
     * (Agar password tidak ikut terkirim saat convert ke JSON/API)
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     * (Agar field email_verified_at otomatis jadi format tanggal, dan password di-hash otomatis jika perlu)
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // --- RELATIONSHIPS ---

    public function dosen()
    {
        return $this->hasOne(Dosen::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'mahasiswa_id');
    }
}