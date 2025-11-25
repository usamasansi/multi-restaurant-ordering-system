<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    use HasFactory;

    // Fields that can be mass-assigned
    protected $fillable = [
        'restaurant_id',
        'name',
        'status',
    ];

    // Relationship: each table belongs to a restaurant (user)
    public function restaurant()
    {
        return $this->belongsTo(User::class, 'restaurant_id');
    }

    // Relationship: each table can have multiple menus
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}
