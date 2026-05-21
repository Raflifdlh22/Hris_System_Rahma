<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Cuti extends Model
{
    protected $table = 'cutis';
    protected $fillable = [
        'user_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'alasan',
        'status'
    ];
    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    // 🔗 Relasi ke Karyawan
    public function user()
    {
        return $this->belongsTo(user::class);
    }
}
