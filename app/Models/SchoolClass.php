<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $fillable = ['name', 'tingkat', 'jurusan', 'wali_kelas_id', 'tahun_ajaran'];

    public function waliKelas()
    {
        return $this->belongsTo(User::class, 'wali_kelas_id');
    }

    public function students()
    {
        return $this->hasMany(User::class)->where('role', 'siswa');
    }

    public function schedules()
{
    return $this->hasMany(Schedule::class);
}
}
