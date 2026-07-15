<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Medicament extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'nom', 'categorie', 'description',
        'quantite_stock', 'prix_achat', 'prix_vente',
        'date_peremption', 'fournisseur_id', 'image', 'actif'
    ];

    protected $casts = [
        'date_peremption' => 'date',
        'prix_achat' => 'decimal:2',
        'prix_vente' => 'decimal:2'
    ];

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function venteDetails()
    {
        return $this->hasMany(VenteDetail::class);
    }
}