<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    
    protected $fillable = [
    'user_id',
    'nama_pemesan',
    'lapangan',
    'foto_lapangan',
    'jam_mulai', 
    'durasi',
    'total_bayar'
];
    // Ini buat jaga-jaga kalau nanti lu mau panggil nama user di tabel booking
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}