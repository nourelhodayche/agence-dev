<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ServicePack extends Model
{

    // autres méthodes ou propriétés...

    protected $fillable = [
        'service_id',
        'pack_type',
        'price',
        'features',
        'is_active'
    ];

    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    // Les types de packs disponibles
    public const PACK_TYPES = ['Basic', 'Pro', 'Premium'];

    // Les noms de services disponibles
    public const SERVICES = [
        'Google Ads',
        'Meta Ads',
        'Community Management',
        'Rebranding & Identité Visuelle',
        'Maintenance & Support Technique'
    ];

    // Relation avec le service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
