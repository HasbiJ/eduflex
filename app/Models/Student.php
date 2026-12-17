<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id',
        'nis',
        'class_name',
        'phone',
        'address',
        'date_of_birth',
        'avatar',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}