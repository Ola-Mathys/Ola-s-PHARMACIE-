<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VenteDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'vente_id', 'medicament_id', 'quantite', 'prix_unitaire', 'total'
    ];

    protected $casts = [
        'prix_unitaire' => 'decimal:2',
        'total' => 'decimal:2'
    ];

    public function vente()
    {
        return $this->belongsTo(Vente::class);
    }

    public function medicament()
    {
        return $this->belongsTo(Medicament::class);
    }
}