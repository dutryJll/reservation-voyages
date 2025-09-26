<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voyage extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination', 'date_depart', 'date_retour', 'prix', 'image'
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
