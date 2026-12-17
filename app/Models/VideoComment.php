<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoComment extends Model
{
    protected $fillable = [
        'learning_video_id',
        'user_id',
        'comment',
    ];

    public function learningVideo()
    {
        return $this->belongsTo(LearningVideo::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}