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
        'product_name',
        'category_id',
        'price',
        'quantity_in_stock',
        'barcode'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'quantity_in_stock' => 'integer'
    ];

    /**
     * Get the category this product belongs to
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all sale items for this product
     */
    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Check if product is in stock
     */
    public function isInStock(int $quantity = 1): bool
    {
        return $this->quantity_in_stock >= $quantity;
    }

    /**
     * Reduce stock after sale
     */
    public function reduceStock(int $quantity): void
    {
        $this->decrement('quantity_in_stock', $quantity);
    }
}