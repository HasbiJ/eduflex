<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens;
    // kolom yang boleh diisi lewat User::create()
    protected $fillable = ['name', 'email', 'password', 'role', 'school_class_id'];

    protected $hidden = ['password', 'remember_token'];

    // PENTING: cast 'password' => 'hashed' sengaja DIHAPUS,
    // karena kita sudah memakai Hash::make() manual (kalau tidak, password ter-hash dua kali dan login gagal)
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    public function learningVideos()
    {
        return $this->hasMany(LearningVideo::class);
    }
}
