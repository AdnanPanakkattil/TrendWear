<?php

namespace Modules\Marketing\Models;

use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasMedia;

    public const MAX_BANNERS = 6;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'text_en',
        'text_ar',
        'is_delete',
    ];
}
