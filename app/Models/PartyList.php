<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartyList extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image_path',
    ];

    public function platforms()
    {
        return $this->hasMany(Platform::class);
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }
}
