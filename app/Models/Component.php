<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Component extends Model
{
    protected $table = 'components';

    public const ALLOWED_TYPES = ['cpu', 'motherboard', 'ram', 'gpu', 'storage', 'psu', 'case'];

    public const TYPE_LABELS = [
        'cpu'         => 'CPU (Prosesor)',
        'motherboard' => 'Motherboard',
        'ram'         => 'RAM (Memori)',
        'gpu'         => 'GPU (Kartu Grafis)',
        'storage'     => 'Storage (SSD/HDD)',
        'psu'         => 'Power Supply (PSU)',
        'case'        => 'Casing Komputer',
    ];

    protected $fillable = [
        'slug',
        'type',
        'name',
        'base_price',
        'socket',
        'tdp',
        'has_igpu',
        'form_factor',
        'ram_type',
        'capacity_gb',
        'speed_mhz',
        'wattage',
        'supported_form_factors',
        'specs_summary',
        'is_custom',
        'image_path',
    ];

    protected $casts = [
        'base_price'  => 'integer',
        'tdp'         => 'integer',
        'has_igpu'    => 'boolean',
        'capacity_gb' => 'integer',
        'speed_mhz'   => 'integer',
        'wattage'     => 'integer',
        'is_custom'   => 'boolean',
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/' . ltrim($this->image_path, '/')) : null;
    }

    public function buildItems(): HasMany
    {
        return $this->hasMany(BuildItem::class, 'component_id');
    }

    /**
     * Format komponen untuk payload JSON Konfigurator JS (`js/app.js`).
     *
     * @return array<string, mixed>
     */
    public function toBuilderPayload(): array
    {
        return [
            'id'                     => $this->slug,
            'db_id'                  => (int) $this->id,
            'type'                   => $this->type,
            'name'                   => $this->name,
            'base_price'             => (int) $this->base_price,
            'socket'                 => $this->socket,
            'tdp'                    => (int) $this->tdp,
            'has_igpu'               => (bool) $this->has_igpu,
            'form_factor'            => $this->form_factor,
            'ram_type'               => $this->ram_type,
            'capacity_gb'            => $this->capacity_gb !== null ? (int) $this->capacity_gb : null,
            'speed_mhz'              => $this->speed_mhz !== null ? (int) $this->speed_mhz : null,
            'wattage'                => $this->wattage !== null ? (int) $this->wattage : null,
            'supported_form_factors' => $this->supported_form_factors
                ? array_map('trim', explode(',', (string) $this->supported_form_factors))
                : null,
            'specs_summary'          => $this->specs_summary,
            'is_custom'              => (bool) $this->is_custom,
            'image_path'             => $this->image_path,
            'image_url'              => $this->image_url,
        ];
    }

    /**
     * Membuat slug unik untuk komponen baru.
     */
    public static function generateUniqueSlug(string $type, string $name): string
    {
        $base = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $name) ?? '', '-'));
        $slug = $type . '-' . ($base !== '' ? substr($base, 0, 60) : 'item');

        $candidate = $slug;
        $counter = 1;
        while (self::where('slug', $candidate)->exists()) {
            $candidate = $slug . '-' . $counter;
            $counter++;
        }

        return $candidate;
    }
}
