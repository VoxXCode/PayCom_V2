<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuildItem extends Model
{
    protected $table = 'build_items';

    protected $fillable = [
        'build_id',
        'component_id',
        'category',
        'custom_price',
    ];

    protected $casts = [
        'build_id'     => 'integer',
        'component_id' => 'integer',
        'custom_price' => 'integer',
    ];

    public function build(): BelongsTo
    {
        return $this->belongsTo(PcBuild::class, 'build_id');
    }

    public function component(): BelongsTo
    {
        return $this->belongsTo(Component::class, 'component_id');
    }
}
