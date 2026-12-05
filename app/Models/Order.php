<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $table = 'order';
    protected $primaryKey = 'order_id';

    public const CREATED_AT = 'order_date';
    public const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'customer_id',
        'processed_by',
        'address_id',
        'total_amount',
        'shipping_fee',
        'order_status',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'shipping_fee' => 'decimal:2',
            'order_date' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'customer_id', 'account_id');
    }
    
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'customer_id', 'account_id');
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'processed_by', 'account_id');
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class, 'address_id', 'address_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class, 'order_id', 'order_id');
    }

    public function shipment(): HasOne
    {
        return $this->hasOne(Shipment::class, 'order_id', 'order_id');
    }
}