<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    protected $fillable = ['name', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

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