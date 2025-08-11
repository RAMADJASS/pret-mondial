<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pret extends Model
{
    protected $table = 'prets'; // ou 'demandes' si tu as appelé ta table comme ça

    protected $fillable = [
        'montant', 'devise', 'dureeMois', 'type', 'civilite', 'nomComplet', 
        'adresse', 'ville', 'codePostal', 'pays', 'telephoneMobile', 'whatsapp', 'emailIdentite'
    ];
}
