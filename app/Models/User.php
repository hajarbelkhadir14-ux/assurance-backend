<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Les attributs qui peuvent être remplis en masse.
     */
 protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'num_police',
    'num_agrement',
    'user_id',
    'admin_id', // AJOUTE CECI
    'telephone',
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
        ];
    }

    /**
     * Relation avec les sinistres (pour clients)
     */
    public function sinistres() 
    {
        return $this->hasMany(Sinistre::class, 'user_id');
    }

    public function admin()
    {
        return $this->hasOne(Admin::class);
    }

    public function employe()
    {
        return $this->hasOne(Employe::class);
    }

    public function expert()
    {
        return $this->hasOne(Expert::class);
    }

    public function client()
    {
        return $this->hasOne(Client::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}