<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contrat extends Model
{
    protected $table = 'contrats';

    /**
     * Les attributs qui peuvent être assignés en masse.
     *
     * @var array<string>
     */
    protected $fillable = [
        'user_id',           // locataire
        'proprietaire_id',   // propriétaire du bien
        'bien_id',
        'date_deb',
        'date_fin',
        'prix',
        'num_contrat',
        'message_locataire', // message optionnel envoyé par le locataire
        'status',            // ← ajouté ici – très important !
    ];

    /**
     * Les attributs qui doivent être castés dans des types natifs.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_deb'       => 'date:Y-m-d',
        'date_fin'       => 'date:Y-m-d',
        'prix'           => 'decimal:2',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
        // Si tu ajoutes un champ 'deleted_at' plus tard → 'deleted_at' => 'datetime'
    ];

    /**
     * Les attributs qui devraient être cachés lors de la sérialisation (API, etc.)
     *
     * @var array<string>
     */
    protected $hidden = [
        // 'proprietaire_id', // par ex. si tu ne veux pas l'exposer partout
    ];

    // -------------------------------------------------------------------------
    //  Relations
    // -------------------------------------------------------------------------

    /**
     * Le locataire (utilisateur qui loue)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Le propriétaire du bien
     */
    public function proprietaire(): BelongsTo
    {
        return $this->belongsTo(User::class, 'proprietaire_id');
    }

    /**
     * Le bien loué
     */
    public function bienMobil(): BelongsTo
    {
        return $this->belongsTo(BienMobil::class, 'bien_id');
    }

    // -------------------------------------------------------------------------
    //  Accesseurs / Mutateurs (getters & computed attributes)
    // -------------------------------------------------------------------------

    /**
     * Durée restante en jours (accessor)
     */
    public function getDureeRestanteAttribute(): ?int
    {
        if (!$this->date_fin) {
            return null;
        }
        return now()->diffInDays($this->date_fin, false); // false = peut être négatif
    }

    /**
     * Statut formaté pour l'affichage (très utile dans les vues)
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending'              => 'En attente de confirmation',
            'locataire_validated'  => 'Locataire a confirmé',
            'proprietaire_accepted'=> 'Propriétaire a accepté',
            'approved'             => 'Contrat approuvé',
            'rejected'             => 'Refusé',
            'cancelled'            => 'Annulé',
            'terminated'           => 'Terminé',
            default                => 'Statut inconnu',
        };
    }

    /**
     * Classe Bootstrap pour le badge de statut
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'pending'              => 'bg-warning text-dark',
            'locataire_validated'  => 'bg-info text-white',
            'proprietaire_accepted'=> 'bg-primary text-white',
            'approved'             => 'bg-success text-white',
            'rejected', 'cancelled'=> 'bg-danger text-white',
            'terminated'           => 'bg-secondary text-white',
            default                => 'bg-secondary text-white',
        };
    }

    // -------------------------------------------------------------------------
    //  Scopes (exemples utiles)
    // -------------------------------------------------------------------------

    /**
     * Scope pour les contrats en attente de validation locataire
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'approved')
                     ->where('date_fin', '>=', now()->startOfDay());
    }
}