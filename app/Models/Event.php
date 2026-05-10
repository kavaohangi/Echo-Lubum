<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    //pour permettre l'insertion en masse (mass assignment) des champs suivants
    use HasFactory;

    // Ajoute ceci :
    protected $fillable = [
        'title',
        'location',
        'description',
        'price',
        'date',
        'time',
    ];
}