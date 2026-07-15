<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_commande', 'fournisseur_id', 'date_commande',
        'total_ht', 'tva', 'total_ttc', 'statut', 'commentaire', 'user_id'
    ];

    protected $casts = [
        'date_commande' => 'date',
    ];

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(CommandeDetail::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}