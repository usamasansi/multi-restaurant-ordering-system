<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // 👈 important
use Illuminate\Notifications\Notifiable;


class Restaurant extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];


    // Restaurant.php
    public function tables()
    {
        return $this->hasMany(Table::class);
    }
}
