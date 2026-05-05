<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentListEntry extends Model
{
    protected $fillable = [
        'user_list_id',
        'first_name',
        'middle_name',
        'last_name',
        'email',
    ];

    public function userList()
    {
        return $this->belongsTo(UserList::class);
    }
}

