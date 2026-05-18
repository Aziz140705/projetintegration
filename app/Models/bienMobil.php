<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BienMobil extends Model
{
    protected $table = 'bien_mobils';

    protected $fillable = [
        'user_id',
        'ville',
        'adresse',
        'prix_mensuel',
        'surface',
        'chambres', 
        'type',
        'description',
        'images',
    ];

    protected $casts = [
        'images' => 'array',
        'prix_mensuel' => 'decimal:2',
    ];

    public function contrats(): HasMany
    {
        return $this->hasMany(Contrat::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}