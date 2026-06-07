<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'type',
        'phone',
        'photo',
        'is_verified_player',
        'verification_status',
        'verification_badge',
        'verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_verified_player' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    public function team(): HasOne
    {
        return $this->hasOne(Team::class, 'capitaine_id');
    }

    public function refereeProfile(): HasOne
    {
        return $this->hasOne(Referee::class);
    }

    public function teamMemberships(): HasMany
    {
        return $this->hasMany(TeamMember::class);
    }

    public function verificationRequests(): HasMany
    {
        return $this->hasMany(VerificationRequest::class);
    }

    public function arbitratedMatches(): HasMany
    {
        return $this->hasMany(Matche::class, 'arbitre_id');
    }

    public function isCapitaine(): bool
    {
        return $this->type === 'capitaine';
    }

    public function isArbitre(): bool
    {
        return $this->type === 'arbitre';
    }

    public function isAdmin(): bool
    {
        return $this->type === 'admin';
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return asset('storage/' . $this->photo);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&color=7F9CF5&background=EBF4FF';
    }
}
