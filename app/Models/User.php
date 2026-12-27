<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens;

    // Kolom yang boleh diisi melalui User::create()
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'school_class_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Relasi Admin dan Siswa: User terhubung dengan kelas
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    // Relasi Guru
    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    public function learningVideos()
    {
        return $this->hasMany(LearningVideo::class);
    }

    // Relasi khusus Siswa
    public function student()
    {
        return $this->hasOne(Student::class);
    }

    public function taskSubmissions()
    {
        return $this->hasMany(TaskSubmission::class);
    }

    public function videoComments()
    {
        return $this->hasMany(VideoComment::class);
    }
}
