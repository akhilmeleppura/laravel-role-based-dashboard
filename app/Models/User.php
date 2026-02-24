<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Make sure this is here
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Role Helper Methods
    public function isAdmin() { return $this->role === 'admin'; }
    public function isStaff() { return $this->role === 'staff'; }
    public function isClient() { return $this->role === 'client'; }

    // Relationship
    public function entries()
    {
        return $this->hasMany(Entry::class, 'staff_id');
    }
}