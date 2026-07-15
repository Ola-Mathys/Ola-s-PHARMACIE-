<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vente extends Model
{
    use HasFactory;

    protected $fillable = [
        'numero_facture', 'client_id', 'date_vente',
        'total_ht', 'tva', 'total_ttc', 'mode_paiement',
        'commentaire', 'user_id'
    ];

    protected $casts = [
        'date_vente' => 'date',
        'total_ht' => 'decimal:2',
        'tva' => 'decimal:2',
        'total_ttc' => 'decimal:2'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(VenteDetail::class);
    }
}