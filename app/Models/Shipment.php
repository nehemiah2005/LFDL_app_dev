<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Shipment extends Model
{
    protected $table = 'shipment';
    protected $primaryKey = 'shipment_id';
    public $timestamps = false;

    protected $fillable = [
        'order_id',
        'tracking_number',
        'courier',
        'shipping_address',
        'shipment_status',
        'shipped_date',
        'delivered_date',
    ];

    protected function casts(): array
    {
        return [
            'shipped_date' => 'datetime',
            'delivered_date' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }
}