<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'student_id',
        'role',
        'college_id',
        'is_default_admin',
        'validated_id_path',
        'validated_id_front_path',
        'validated_id_back_path',
        'google_id',
        'avatar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'is_default_admin' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function college()
    {
        return $this->belongsTo(College::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
}
