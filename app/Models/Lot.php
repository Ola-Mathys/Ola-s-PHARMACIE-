<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Lot extends Model
{
    use HasFactory;

    protected $fillable = [
        'medicament_id', 'fournisseur_id', 'numero_lot', 'date_fabrication',
        'date_peremption', 'quantite_initiale', 'quantite_restante', 'prix_achat_lot',
    ];

    protected function casts(): array
    {
        return [
            'date_fabrication' => 'date',
            'date_peremption' => 'date',
            'prix_achat_lot' => 'decimal:2',
        ];
    }

    public function medicament()
    {
        return $this->belongsTo(Medicament::class);
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function venteLignes()
    {
        return $this->hasMany(VenteLigne::class);
    }

    // Périmé ?
    public function getEstPerimeAttribute(): bool
    {
        return $this->date_peremption->isPast();
    }

    // Proche de la péremption (< 90 jours par défaut)
    public function getProcheDeExpirationAttribute(): bool
    {
        return ! $this->est_perime && $this->date_peremption->diffInDays(Carbon::now()) <= 90;
    }
}
