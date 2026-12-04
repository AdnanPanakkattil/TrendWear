<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Modules\ProductManagement\Models\Category;
use Modules\Settings\Models\Banner;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->whereHas('mediaFile')
            ->with('mediaFile:id,mediable_type,mediable_id,disk,path')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name_en', 'name_ar', 'sort_order'])
            ->filter(function (Category $category): bool {
                $media = $category->mediaFile;

                return $media !== null
                    && filled($media->path)
                    && Storage::disk($media->disk ?: 'public')->exists($media->path);
            })
            ->values();

        $banners = Banner::query()
            ->where('is_delete', 0)
            ->with('mediaFile:id,mediable_type,mediable_id,disk,path')
            ->orderBy('id')
            ->limit(Banner::MAX_BANNERS)
            ->get(['id', 'text_en', 'text_ar'])
            ->map(function (Banner $banner): Banner {
                $media = $banner->mediaFile;
                $diskName = $media?->disk ?: 'public';
                $hasValidMedia = $media !== null
                    && filled($media->path)
                    && Storage::disk($diskName)->exists($media->path);

                $isWideImage = false;

                if ($hasValidMedia) {
                    $fullPath = Storage::disk($diskName)->path($media->path);
                    $dimensions = is_file($fullPath) ? @getimagesize($fullPath) : false;

                    if (is_array($dimensions) && $dimensions[1] > 0) {
                        $isWideImage = ($dimensions[0] / $dimensions[1]) >= 1.7;
                    }
                }

                $banner->setAttribute('display_image_url', $hasValidMedia ? $media->url : null);
                $banner->setAttribute('is_wide_image', $isWideImage);

                return $banner;
            });

        return view('frontend.index', compact('categories', 'banners'));
    }
}
