<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    public const STATUSES = ['open', 'assigned', 'solved'];

    public const RESOLUTIONS = [
        'refunded' => 'Refunded',
        'replaced' => 'Replaced',
        'no_action' => 'No action needed',
        'duplicate' => 'Duplicate',
        'spam' => 'Spam',
    ];

    protected $guarded = [];

    protected $casts = [
        'solved_at' => 'datetime',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_number', 'number');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->orderBy('created_at');
    }

    public function publicComments(): HasMany
    {
        return $this->comments()->where('internal', false);
    }
}
