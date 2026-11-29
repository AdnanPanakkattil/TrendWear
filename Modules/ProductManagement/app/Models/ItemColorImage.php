<?php

namespace Modules\ProductManagement\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class ItemColorImage extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'item_color_images';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'item_master_id',
        'color_id',
        'image_path',
        'file_name',
        'is_primary',
        'sort_order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_primary' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get the item master that owns the image.
     */
    public function itemMaster(): BelongsTo
    {
        return $this->belongsTo(ItemMaster::class, 'item_master_id');
    }

    /**
     * Get the color associated with this image.
     */
    public function color(): BelongsTo
    {
        return $this->belongsTo(ColorManagement::class, 'color_id');
    }

    /**
     * Get the full URL to the image file.
     */
    public function getUrlAttribute(): string
    {
        if (empty($this->image_path)) {
            return '';
        }

        return Storage::disk('public')->url($this->image_path);
    }
}
