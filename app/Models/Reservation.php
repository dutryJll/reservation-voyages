<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\User;
use App\Models\Voyage;

class Reservation extends Model
{
   use HasFactory;

    protected $fillable = [
        'user_id', 'voyage_id', 'nombre_personnes','destination', 'departure', 'price'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function voyage()
    {
        return $this->belongsTo(Voyage::class);
    }
    public function __construct()
{
    $this->authorizeResource(Reservation::class, 'reservation');
}
}
