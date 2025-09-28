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
        'email',
        'password',
        'role',
        'is_active',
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
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Relationships
    public function santri()
    {
        return $this->hasOne(Santri::class);
    }

    public function ustadz()
    {
        return $this->hasOne(Ustadz::class);
    }

    // Scopes
    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeUstadz($query)
    {
        return $query->where('role', 'ustadz');
    }

    public function scopeSantri($query)
    {
        return $query->where('role', 'santri');
    }

    public function scopeOrangTua($query)
    {
        return $query->where('role', 'orang_tua');
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    // Methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isUstadz()
    {
        return $this->role === 'ustadz';
    }

    public function isSantri()
    {
        return $this->role === 'santri';
    }

    public function isOrangTua()
    {
        return $this->role === 'orang_tua';
    }
}
