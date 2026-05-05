<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class College extends Model
{
    protected $fillable = ['name'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function eligibleStudents()
    {
        return $this->hasMany(EligibleStudent::class);
    }

    public function voterLists()
    {
        return $this->hasMany(VoterList::class);
    }

    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }

    public function userLists()
    {
        return $this->hasMany(UserList::class);
    }
}
