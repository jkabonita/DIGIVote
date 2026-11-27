<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $fillable = [
        'title',
        'description',
        'election_id',
        'college_id',
        'max_selections',
    ];

    public function election()
    {
        return $this->belongsTo(Election::class);
    }

    public function college()
    {
        return $this->belongsTo(College::class);
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}
