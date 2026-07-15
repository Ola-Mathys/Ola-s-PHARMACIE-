<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parametre extends Model
{
    use HasFactory;

    protected $table = 'parametres';

    protected $fillable = [
        'nom_pharmacie', 'logo', 'adresse', 'telephone', 'email', 'taux_tva',
    ];

    protected function casts(): array
    {
        return ['taux_tva' => 'decimal:2'];
    }
}
