<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentNumber extends Model
{
    protected $fillable = [
        'student_id',
        'user_list_id',
    ];

    public function userList()
    {
        return $this->belongsTo(UserList::class);
    }
}
