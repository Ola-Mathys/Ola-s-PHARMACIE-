<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AchatLigne extends Model
{
    use HasFactory;

    protected $table = 'achat_lignes';

    protected $fillable = [
        'achat_id', 'medicament_id', 'lot_id', 'quantite', 'prix_unitaire', 'sous_total',
    ];

    protected function casts(): array
    {
        return [
            'prix_unitaire' => 'decimal:2',
            'sous_total' => 'decimal:2',
        ];
    }

    public function achat()
    {
        return $this->belongsTo(Achat::class);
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
