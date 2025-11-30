<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

/**
 * Ensures authentication into Filament admin panel.
 * Ensures email verification when registering.
 */
class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * Prevents mass-assignment vulnerabilities.
     * Defines what fields are allowed when doing:
     * - User::create($data);
     * - $user->fill($data);
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];
    
    // Prevents exposing sensitive information in APIs or debug output if the model is converted to an array/JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // casts the DB fields to specific data types
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Defines relationship with Article model — one user can have many articles
    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    // Is triggered for '/admin' route
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin';
    }
}
