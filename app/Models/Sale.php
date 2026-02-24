<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'sale_date',
        'total_amount',
        'discount',
        'tax',
        'grand_total',
        'paid_amount',
        'remaining_amount',
        'payment_status',
        'status',
        'notes',
    ];

    protected $casts = [
        'sale_date' => 'date',
        'total_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function saleDetails(): HasMany
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function getRemainingAmountAttribute()
    {
        return $this->grand_total - $this->paid_amount;
    }

    protected static function booted()
    {
        static::updated(function ($sale) {
            if ($sale->wasChanged('status') && $sale->status === 'completed') {
                foreach ($sale->saleDetails as $detail) {
                    $product = $detail->product;
                    if (!$product->removeStock($detail->quantity, 'sale', 'Sale #' . $sale->id)) {
                        throw new \Exception('Insufficient stock for product: ' . $product->name);
                    }
                }
            }
        });
    }
}
