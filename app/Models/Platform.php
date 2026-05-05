<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Platform extends Model
{
    protected $fillable = [
        'title',
        'description',
        'party_list_id',
    ];

    public function partyList()
    {
        return $this->belongsTo(PartyList::class);
    }
}
