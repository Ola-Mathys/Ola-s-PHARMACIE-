<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VenteLigne extends Model
{
    use HasFactory;

    protected $table = 'vente_lignes';

    protected $fillable = [
        'vente_id', 'medicament_id', 'lot_id', 'quantite', 'prix_unitaire', 'sous_total',
    ];

    protected function casts(): array
    {
        return [
            'prix_unitaire' => 'decimal:2',
            'sous_total' => 'decimal:2',
        ];
    }

    public function vente()
    {
        return $this->belongsTo(Vente::class);
    }

    public function medicament()
    {
        return $this->belongsTo(Medicament::class);
    }

    public function lot()
    {
        return $this->belongsTo(Lot::class);
    }
}
