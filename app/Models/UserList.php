<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserList extends Model
{
    protected $fillable = [
        'filename',
        'file_path',
        'college_id',
    ];

    public function college()
    {
        return $this->belongsTo(College::class);
    }

    public function studentNumbers()
    {
        return $this->hasMany(StudentNumber::class);
    }

    public function studentListEntries()
    {
        return $this->hasMany(StudentListEntry::class);
    }
}
