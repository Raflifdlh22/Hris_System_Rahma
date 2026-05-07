<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawans';
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'jabatan',
        'no_hp'
    ];

    // 🔗 Relasi ke Absensi
    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    // 🔗 Relasi ke Cuti
    public function cutis()
    {
        return $this->hasMany(Cuti::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
