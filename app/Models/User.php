<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasRoles, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];



    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];



    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }



    // =====================================================
    // RELASI KARYAWAN
    // =====================================================
    public function karyawan()
    {
        return $this->hasOne(Karyawan::class);
    }



    // =====================================================
    // RELASI ABSENSI
    // =====================================================
    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }



    // =====================================================
    // RELASI CUTI
    // =====================================================
    public function cutis()
    {
        return $this->hasMany(Cuti::class);
    }
}
