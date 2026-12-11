<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_code',
        'idempotency_key',
        'tracking_token_hash',
        'customer_name',
        'whatsapp',
        'address',
        'delivery_lat',
        'delivery_lng',
        'distance_km',
        'shipping_zone',
        'shipping_fleet',
        'shipping_cost',
        'customer_note',
        'material_total',
        'status',
        'admin_note',
        'payment_proof_path',
        'payment_proof_note',
        'payment_status',
        'payment_proof_uploaded_at',
    ];

    protected $casts = [
        'delivery_lat' => 'float',
        'delivery_lng' => 'float',
        'distance_km' => 'float',
        'shipping_cost' => 'decimal:2',
        'material_total' => 'decimal:2',
        'payment_proof_uploaded_at' => 'datetime',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function testimonial(): HasOne
    {
        return $this->hasOne(Testimonial::class);
    }
}
