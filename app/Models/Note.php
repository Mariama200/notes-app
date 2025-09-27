<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    // Nom de la table associée (optionnel si le nom suit la convention)
    protected $table = 'notes';

    // Colonnes qu'on peut remplir en masse
    protected $fillable = [
        'title',
        'content',
    ];
}
