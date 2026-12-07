<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PcBuild extends Model
{
    protected $table = 'pc_builds';

    public const ALLOWED_PURPOSES = [
        'Gaming',
        'Produktivitas',
        'Editing & 3D',
        'Kantor / Umum',
        'Lainnya',
    ];

    protected $fillable = [
        'user_id',
        'build_name',
        'builder_name',
        'purpose',
        'notes',
        'total_price',
        'total_wattage',
        'recommended_psu',
        'compatibility_status',
        'image_path',
    ];

    protected $casts = [
        'user_id'         => 'integer',
        'total_price'     => 'integer',
        'total_wattage'   => 'integer',
        'recommended_psu' => 'integer',
    ];

    protected $appends = ['image_url'];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? asset('storage/' . ltrim($this->image_path, '/')) : null;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(BuildItem::class, 'build_id');
    }

    /**
     * Mengembalikan item rakitan terindeks berdasarkan kategori (cpu, motherboard, dst).
     *
     * @return array<string, array<string, mixed>>
     */
    public function itemsByCategory(): array
    {
        $this->loadMissing('items.component');
        $order = array_flip(Component::ALLOWED_TYPES);
        $sorted = $this->items->sortBy(fn (BuildItem $item) => $order[$item->category] ?? 99);

        $map = [];
        foreach ($sorted as $item) {
            if (!$item->component) {
                continue;
            }
            $c = $item->component;
            $map[$item->category] = [
                'item_id'                => (int) $item->id,
                'category'               => $item->category,
                'custom_price'           => $item->custom_price !== null ? (int) $item->custom_price : null,
                'component_id'           => (int) $c->id,
                'slug'                   => $c->slug,
                'name'                   => $c->name,
                'base_price'             => (int) $c->base_price,
                'socket'                 => $c->socket,
                'tdp'                    => (int) $c->tdp,
                'has_igpu'               => (bool) $c->has_igpu,
                'form_factor'            => $c->form_factor,
                'ram_type'               => $c->ram_type,
                'capacity_gb'            => $c->capacity_gb !== null ? (int) $c->capacity_gb : null,
                'speed_mhz'              => $c->speed_mhz !== null ? (int) $c->speed_mhz : null,
                'wattage'                => $c->wattage !== null ? (int) $c->wattage : null,
                'supported_form_factors' => $c->supported_form_factors,
                'specs_summary'          => $c->specs_summary,
                'is_custom'              => (bool) $c->is_custom,
                'image_url'              => $c->image_url,
            ];
        }

        return $map;
    }
}
