<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'session_id',
    'user_id',
    'customer_name',
    'customer_phone',
    'customer_email',
    'delivery_address',
    'city',
    'landing_path',
    'referrer_url',
    'traffic_source',
    'utm_source',
    'utm_medium',
    'utm_campaign',
    'device_type',
    'ip_address',
    'user_agent',
    'cart_items_json',
    'cart_subtotal',
    'highest_stage',
    'reached_checkout_at',
    'purchased_at',
    'last_order_number',
    'lead_status',
    'lead_notes',
    'last_page_url',
    'last_activity_at',
])]
class AnalyticsSession extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'cart_items_json' => 'array',
            'cart_subtotal' => 'decimal:2',
            'reached_checkout_at' => 'datetime',
            'purchased_at' => 'datetime',
            'last_activity_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function events(): HasMany
    {
        return $this->hasMany(AnalyticsEvent::class, 'session_id', 'session_id');
    }
}
