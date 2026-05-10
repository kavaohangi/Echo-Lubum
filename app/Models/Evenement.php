<?php

namespace App\Models;

// Importation du trait HasFactory depuis le coeur de Laravel
//on importe cette ligne pour que has factory soit reconnu
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    // On autorise le remplissage de ces champs
    protected $fillable =
    [
        'titre',
        'description',
        'organisateur',
        'lieu',
        'date_debut',
        'prix_entree',
        'devise'
    ];
}
