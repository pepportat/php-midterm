<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{

    //
    protected $fillable = [
        'title',
        'description',
        'status',
        'duedate',
        'user_id',
        'group_id'
        ]; 
        // added foreign keys collumns. FKs are explicitly set in the migration file

    protected $casts = [
        'duedate' => 'date',
    ];

    public function user(){
        return $this->belongsTo(User::Class);
    }
    public function group(){
        return $this->belongsTo(Group::Class);
    }

    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }
}
