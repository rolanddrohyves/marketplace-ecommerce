<?php

namespace App\Models;

use App\Models\Scopes\VendorScope;
use App\Models\Traits\MultiTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory, MultiTenant;

    protected $fillable = [
        'vendor_id',
        'category_id',
        'name',
        'slug',
        'description',
        'short_description',
        'price',
        'compare_price',
        'cost_price',
        'stock',
        'min_stock',
        'sku',
        'barcode',
        'image',
        'images',
        'weight',
        'length',
        'width',
        'height',
        'is_active',
        'is_featured',
        'is_available',
        'views',
        'sales_count',
        'rating',
        'rating_count',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'attributes',
        'variants',
        'available_from',
        'available_to'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'rating' => 'decimal:2',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'is_available' => 'boolean',
        'views' => 'integer',
        'sales_count' => 'integer',
        'rating_count' => 'integer',
        'images' => 'array',
        'attributes' => 'array',
        'variants' => 'array',
        'available_from' => 'datetime',
        'available_to' => 'datetime'
    ];

    /**
     * Relations
     */
    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Mutateurs
     */
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }

    /**
     * Accesseurs
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/default-product.svg');
    }

    public function getImagesUrlsAttribute()
    {
        if (!$this->images) {
            return [];
        }
        return array_map(function ($image) {
            return asset('storage/' . $image);
        }, $this->images);
    }

    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0) . ' CFA';
    }

    public function getFormattedComparePriceAttribute()
    {
        if (!$this->compare_price) {
            return null;
        }
        return number_format($this->compare_price, 0) . ' CFA';
    }

    public function getDiscountPercentageAttribute()
    {
        if (!$this->compare_price || $this->compare_price <= 0) {
            return 0;
        }
        return round((($this->compare_price - $this->price) / $this->compare_price) * 100);
    }

    public function getIsInStockAttribute()
    {
        return $this->stock > 0;
    }

    public function getStockStatusAttribute()
    {
        if ($this->stock <= 0) {
            return 'Rupture de stock';
        }
        if ($this->stock <= $this->min_stock) {
            return 'Stock faible';
        }
        return 'En stock';
    }

    public function getStockStatusColorAttribute()
    {
        if ($this->stock <= 0) {
            return 'red';
        }
        if ($this->stock <= $this->min_stock) {
            return 'yellow';
        }
        return 'green';
    }

    public function getFullDescriptionAttribute()
    {
        return $this->short_description
            ? $this->short_description . "\n\n" . $this->description
            : $this->description;
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)
            ->where(function ($q) {
                $q->whereNull('available_from')
                    ->orWhere('available_from', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('available_to')
                    ->orWhere('available_to', '>=', now());
            });
    }

    public function scopeByVendor($query, $vendorId)
    {
        return $query->where('vendor_id', $vendorId);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
                ->orWhere('description', 'LIKE', "%{$search}%")
                ->orWhere('sku', 'LIKE', "%{$search}%")
                ->orWhere('barcode', 'LIKE', "%{$search}%");
        });
    }

    public function scopePriceRange($query, $min, $max)
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    /**
     * Méthodes utilitaires
     */
    public function decreaseStock($quantity)
    {
        $this->decrement('stock', $quantity);
        $this->increment('sales_count', $quantity);
    }

    public function increaseStock($quantity)
    {
        $this->increment('stock', $quantity);
    }

    public function incrementViews()
    {
        $this->increment('views');
    }

    public function updateRating($newRating)
    {
        $totalRating = $this->rating * $this->rating_count;
        $this->rating_count += 1;
        $this->rating = ($totalRating + $newRating) / $this->rating_count;
        $this->save();
    }

    public function isOnSale()
    {
        return $this->compare_price && $this->compare_price > $this->price;
    }

    public function getStockValue()
    {
        return $this->stock * $this->cost_price;
    }

    /**
     * The "booted" method of the model.
     * ⚠️ UNE SEULE FOIS - Ne pas dupliquer cette méthode !
     */
    protected static function booted(): void
    {
        // Appliquer le scope VendorScope
        static::addGlobalScope(new VendorScope);

        // Événement de création
        static::creating(function ($product) {
            if (!$product->sku) {
                $product->sku = strtoupper(Str::random(8));
            }
        });
    }
}
