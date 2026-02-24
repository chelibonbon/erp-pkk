<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'description',
        'specifications',
        'category_id',
        'purchase_price',
        'selling_price',
        'weight',
        'dimensions',
        'stock_quantity',
        'min_stock',
        'is_active',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'weight' => 'decimal:2',
        'dimensions' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function saleDetails(): HasMany
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function purchaseDetails(): HasMany
    {
        return $this->hasMany(PurchaseDetail::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->min_stock;
    }

    public function addStock(int $quantity, string $type = 'purchase', string $reference = null): void
    {
        $this->stock_quantity += $quantity;
        $this->save();

        // Parse reference to extract type and ID
        $referenceType = $type;
        $referenceId = null;
        
        if ($reference && preg_match('/#(\d+)$/', $reference, $matches)) {
            $referenceId = $matches[1];
        }

        StockMovement::create([
            'product_id' => $this->id,
            'type' => 'in',
            'quantity' => $quantity,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'notes' => $reference,
        ]);
    }

    public function removeStock(int $quantity, string $type = 'sale', string $reference = null): bool
    {
        if ($this->stock_quantity < $quantity) {
            return false;
        }

        $this->stock_quantity -= $quantity;
        $this->save();

        // Parse reference to extract type and ID
        $referenceType = $type;
        $referenceId = null;
        
        if ($reference && preg_match('/#(\d+)$/', $reference, $matches)) {
            $referenceId = $matches[1];
        }

        StockMovement::create([
            'product_id' => $this->id,
            'type' => 'out',
            'quantity' => $quantity,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'notes' => $reference,
        ]);

        return true;
    }
}
