<?php

namespace Modules\Marketing\Models;

use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Model;

class Carousel extends Model
{
    use HasMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'heading',
        'subheading',
        'shop_now_url',
        'is_delete',
    ];
}
