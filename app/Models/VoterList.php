<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoterList extends Model
{
    protected $fillable = [
        'filename',
        'data',
        'upload_date',
        'college_id',
    ];

    protected $casts = [
        'upload_date' => 'datetime',
    ];

    public function college()
    {
        return $this->belongsTo(College::class);
    }
}
