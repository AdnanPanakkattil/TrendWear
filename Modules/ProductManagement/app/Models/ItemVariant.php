<?php

namespace Modules\ProductManagement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemVariant extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'item_variants';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'item_master_id',
        'size_id',
        'color_id',
        'sku',
        'cost_price',
        'selling_price',
        'min_retail_price',
        'offer_price',
        'barcode',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'cost_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'min_retail_price' => 'decimal:2',
        'offer_price' => 'decimal:2',
        'status' => 'integer',
    ];

    /**
     * Get the item master that owns the variant.
     */
    public function itemMaster(): BelongsTo
    {
        return $this->belongsTo(ItemMaster::class, 'item_master_id');
    }

    /**
     * Get the size of the variant.
     */
    public function size(): BelongsTo
    {
        return $this->belongsTo(Size::class, 'size_id');
    }

    /**
     * Get the color of the variant.
     */
    public function color(): BelongsTo
    {
        return $this->belongsTo(ColorManagement::class, 'color_id');
    }
}
