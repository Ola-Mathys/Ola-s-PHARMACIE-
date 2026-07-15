<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ordonnance extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'medecin_prescripteur', 'date_prescription', 'fichier_scan',
    ];

    protected function casts(): array
    {
        return ['date_prescription' => 'date'];
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function vente()
    {
        return $this->hasOne(Vente::class);
    }
}
