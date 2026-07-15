<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'prenom', 'email', 'telephone',
        'adresse', 'date_naissance', 'est_fidele', 'points_fidelite'
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'est_fidele' => 'boolean'
    ];

    public function ventes()
    {
        return $this->hasMany(Vente::class);
    }

    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }
}