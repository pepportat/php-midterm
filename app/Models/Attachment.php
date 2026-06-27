<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    protected $fillable = ['task_id', 'filename', 'file_path', 'mime_type', 'user_id'];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function user() // thos is the uploader user
    {
        return $this->belongsTo(Task::class);
    }
}
