<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $guarded = [];

    protected $casts = [
        'shipping_address' => 'array',
        'line_items' => 'array',
        'total' => 'decimal:2',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function formattedAddress(): string
    {
        $a = $this->shipping_address ?? [];

        return collect([$a['line1'] ?? null, $a['line2'] ?? null, $a['city'] ?? null, $a['region'] ?? null, $a['postcode'] ?? null, $a['country'] ?? null])
            ->filter()
            ->implode(', ');
    }
}
