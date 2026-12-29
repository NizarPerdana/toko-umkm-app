<?php

// Tujuan file: Model Eloquent untuk tabel products - produk yang dijual toko.

namespace App\Models;

use App\Enums\ProductStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'store_id', 'category_id', 'name', 'slug', 'description', 'condition', 'min_order', 'weight_gram',
        'base_price', 'compare_price', 'cost_price', 'stock', 'low_stock_threshold', 'has_variants',
        'avg_rating', 'reviews_count', 'sold_count', 'status', 'moderation_note', 'moderated_by',
        'moderated_at',
    ];

    protected $casts = [
        'min_order' => 'integer',
        'weight_gram' => 'integer',
        'base_price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'stock' => 'integer',
        'low_stock_threshold' => 'integer',
        'has_variants' => 'boolean',
        'avg_rating' => 'decimal:2',
        'reviews_count' => 'integer',
        'sold_count' => 'integer',
        'moderated_at' => 'datetime',
        'status' => ProductStatus::class,
    ];

    /** Milik satu Store. */
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class)->withTrashed();
    }

    /** Milik satu Category. */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class)->withTrashed();
    }

    /** Milik satu User. */
    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by')->withTrashed();
    }

    /** Memiliki banyak ProductImage. */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    /** Memiliki banyak ProductVariant. */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    /** Memiliki banyak StockMovement. */
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    /** Memiliki banyak ProductReview. */
    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    /** Memiliki banyak OrderItem. */
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /** Gambar utama produk. */
    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->orderByDesc('is_primary')->orderBy('sort_order');
    }

    /** Produk yang boleh tampil di katalog: aktif dan tokonya aktif. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', ProductStatus::ACTIVE)->whereHas('store', fn ($store) => $store->active());
    }

    /** Pencarian berdasarkan nama produk. */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, fn ($q) => $q->where('products.name', 'like', '%'.addcslashes($keyword, '%_\\').'%'));
    }

    /** Filter katalog: kategori (termasuk subkategori), rentang harga, kota, rating, dan ketersediaan stok. */
    public function scopeFilter(Builder $query, array $filter): Builder
    {
        return $query
            ->when($filter['category'] ?? null, fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c
                ->where('slug', $slug)->orWhereHas('parent', fn ($p) => $p->where('slug', $slug))))
            ->when($filter['min_price'] ?? null, fn ($q, $min) => $q->where('base_price', '>=', $min))
            ->when($filter['max_price'] ?? null, fn ($q, $max) => $q->where('base_price', '<=', $max))
            ->when($filter['city'] ?? null, fn ($q, $city) => $q->whereHas('store', fn ($s) => $s->where('city', $city)))
            ->when($filter['rating'] ?? null, fn ($q, $rating) => $q->where('avg_rating', '>=', $rating))
            ->when($filter['in_stock'] ?? null, fn ($q) => $q->where('stock', '>', 0));
    }

    /** Alamat gambar utama; memakai gambar pengganti bila belum ada. */
    public function getImageUrlAttribute(): string
    {
        return media_url($this->primaryImage?->image_path);
    }

    /** Apakah stok sudah menyentuh batas minimum. */
    public function isLowStock(): bool
    {
        return $this->stock <= $this->low_stock_threshold;
    }

    /** Samakan harga, stok, dan penanda varian produk induk dengan varian aktifnya. */
    public function syncFromVariants(): void
    {
        $variants = $this->variants()->where('is_active', true)->get();
        $this->update($variants->isEmpty()
            ? ['has_variants' => false, 'stock' => $this->has_variants ? 0 : $this->stock]
            : ['has_variants' => true, 'stock' => $variants->sum('stock'), 'base_price' => $variants->min('price')]);
    }

    /** Hitung ulang rating produk dari ulasan yang tampil. */
    public function recalculateRating(): void
    {
        $visible = $this->reviews()->visible();
        $this->update(['avg_rating' => round((float) $visible->avg('rating'), 2), 'reviews_count' => $visible->count()]);
    }
}
