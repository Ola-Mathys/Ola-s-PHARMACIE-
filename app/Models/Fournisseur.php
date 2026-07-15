<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fournisseur extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'contact', 'telephone', 'email', 'adresse', 'notes'
    ];

    public function medicaments()
    {
        return $this->hasMany(Medicament::class);
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }
}