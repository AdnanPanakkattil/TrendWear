<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Modules\ProductManagement\Models\Category;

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

        return view('frontend.index', compact('categories'));
    }
}
