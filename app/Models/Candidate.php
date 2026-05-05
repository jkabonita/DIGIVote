<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    protected $fillable = [
        'name',
        'description',
        'party_list_id',
        'position_id',
        'college_id',
        'image_path',
    ];

    public function partyList()
    {
        return $this->belongsTo(PartyList::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function college()
    {
        return $this->belongsTo(College::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}
