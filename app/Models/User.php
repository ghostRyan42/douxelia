<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'last_name',
        'email',
        'password',
        'is_admin', 
<<<<<<< HEAD
=======
        'is_active',
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    ];

    /**
     * Les attributs qui doivent être cachés pour la sérialisation.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

<<<<<<< HEAD
    protected $appends = [
        'fullname'
    ];

=======
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1
    /**
     * Obtenir les attributs qui doivent être castés.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Vérifie si l'utilisateur est un administrateur.
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->is_admin; 
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
    public function details()
    {
        return $this->hasOne(UserDetails::class);
    }

    public function cart()
    {
        return $this->hasMany(Cart::class);
    }
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
<<<<<<< HEAD
    public function getfullnameAttribute()
    {
        if($this->last_name){
            return $this->name .' '. $this->last_name;
        }
        return $this->name;
    }
=======
>>>>>>> f153ae7f4c389cd3e0c072f9be83dc271a7cd9b1

}

