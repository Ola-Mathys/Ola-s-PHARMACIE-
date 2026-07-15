<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MouvementStock extends Model
{
    use HasFactory;

    protected $table = 'mouvements_stock';

    protected $fillable = [
        'medicament_id', 'lot_id', 'user_id', 'type_mouvement',
        'quantite', 'quantite_avant', 'quantite_apres', 'motif',
    ];

    public function medicament()
    {
        return $this->belongsTo(Medicament::class);
    }

    public function lot()
    {
        return $this->belongsTo(Lot::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
