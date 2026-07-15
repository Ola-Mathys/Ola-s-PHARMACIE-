<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Achat extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference', 'fournisseur_id', 'user_id', 'date_achat',
        'statut', 'montant_total', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'date_achat' => 'date',
            'montant_total' => 'decimal:2',
        ];
    }

    public function fournisseur()
    {
        return $this->belongsTo(Fournisseur::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lignes()
    {
        return $this->hasMany(AchatLigne::class);
    }
}
