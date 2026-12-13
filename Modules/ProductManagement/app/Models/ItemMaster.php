<?php

namespace Modules\ProductManagement\Models;

use App\Models\MediaFile;
use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

class ItemMaster extends Model
{
    use HasMedia, SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'item_masters';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'sku',
        'item_code',
        'item_ref_code',
        'name_en',
        'name_ar',
        'category_id',
        'sub_category_id',
        'child_category_id',
        'brand_id',
        'size',
        'colors',
        'cost_price',
        'selling_price',
        'offer_price',
        'min_retail_price',
        'profit_level',
        'min_qty',
        'reorder_qty',
        'max_qty',
        'description_en',
        'description_ar',
        'note',
        'tests',
        'sample',
        'results',
        'offer_product_status',
        'best_selling_status',
        'featured_product',
        'new_arrival_product',
        'trending_product',
        'top_selling_product',
        'offer_start_date',
        'offer_end_date',
        'weight',
        'length',
        'width',
        'height',
        'is_return_eligible',
        'return_period_days',
        'is_exchange_available',
        'is_free_shipping',
        'seo_title',
        'meta_description',
        'slug',
        'search_keywords',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'offer_product_status' => 'boolean',
        'best_selling_status' => 'boolean',
        'featured_product' => 'boolean',
        'new_arrival_product' => 'boolean',
        'trending_product' => 'boolean',
        'top_selling_product' => 'boolean',
        'offer_start_date' => 'date',
        'offer_end_date' => 'date',
        'min_retail_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'offer_price' => 'decimal:2',
        'size' => 'array',
        'colors' => 'array',
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
        'is_return_eligible' => 'boolean',
        'return_period_days' => 'integer',
        'is_exchange_available' => 'boolean',
        'is_free_shipping' => 'boolean',
    ];

    /**
     * Get the category that owns the item.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the sub category that owns the item.
     */
    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class);
    }

    /**
     * Get the child category that owns the item.
     */
    public function childCategory(): BelongsTo
    {
        return $this->belongsTo(ChildCategory::class);
    }

    /**
     * Get the brand that owns the item.
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    /**
     * Get the variants for the item master.
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ItemVariant::class, 'item_master_id');
    }

    /**
     * Get color-specific gallery images for the item master.
     */
    public function colorImages(): HasMany
    {
        return $this->hasMany(ItemColorImage::class, 'item_master_id')->orderBy('sort_order');
    }

    /**
     * Get dynamic attribute values for the item master.
     */
    public function attributeValues(): HasMany
    {
        return $this->hasMany(ItemAttributeValue::class, 'item_master_id');
    }

    /**
     * Get inventory stock record for the item master.
     */
    public function inventoryStock(): HasOne
    {
        return $this->hasOne(InventoryStock::class, 'item_master_id');
    }

    /**
     * Allow setting brand ID via 'brand' attribute.
     */
    public function setBrandAttribute($value): void
    {
        if (is_numeric($value)) {
            $this->attributes['brand_id'] = (int) $value;
        } elseif ($value instanceof Brand) {
            $this->attributes['brand_id'] = $value->id;
        } else {
            $this->attributes['brand_id'] = $value;
        }
    }

    /**
     * Get ColorManagement models associated with this item master.
     *
     * @return Collection<int, ColorManagement>
     */
    public function getColorModelsAttribute()
    {
        if (empty($this->colors) || ! is_array($this->colors)) {
            return collect();
        }

        return ColorManagement::whereIn('id', $this->colors)->get();
    }

    /**
     * Get the master cover image media file.
     */
    public function masterImage(): MorphOne
    {
        return $this->morphOne(MediaFile::class, 'mediable')
            ->where('collection', 'master_image');
    }

    /**
     * Get all gallery sub images media files.
     */
    public function subImages(): MorphMany
    {
        return $this->morphMany(MediaFile::class, 'mediable')
            ->where('collection', 'sub_images');
    }

    /**
     * Get master image URL accessor (falls back to primary color cover image).
     */
    public function getMasterImageUrlAttribute(): ?string
    {
        return $this->masterImage?->url
            ?? $this->mediaFile?->url
            ?? $this->colorImages()->where('is_primary', true)->first()?->url
            ?? $this->colorImages()->first()?->url;
    }

    /**
     * Generate the next sequential numeric item code.
     */
    public static function generateNextItemCode(): string
    {
        $allCodes = static::withTrashed()
            ->whereNotNull('item_code')
            ->pluck('item_code');

        $max = 0;
        foreach ($allCodes as $code) {
            if (is_numeric($code) && (int) $code > $max) {
                $max = (int) $code;
            }
        }

        return (string) ($max + 1);
    }
}
