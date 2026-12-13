<?php

namespace App\Providers;

use App\Http\Controllers\HomeController;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Modules\ProductManagement\Models\Category;
use Modules\ProductManagement\Models\SubCategory;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Theme colors of the logged in user for the admin layout
        View::composer('backend.layouts.backendLayout', function ($view): void {
            $view->with('userThemePalette', User::resolveThemePalette(auth()->user()?->theme_color));
        });

        // Dynamic categories, subcategories, and child categories for the frontend header
        View::composer('frontend.layouts.partials.header', function ($view): void {
            $isArabic = app()->getLocale() === 'ar';

            $headerCategories = Category::query()
                ->with([
                    'mediaFile:id,mediable_type,mediable_id,disk,path',
                    'subCategories' => fn ($query) => $query
                        ->orderBy('id')
                        ->select(['id', 'category_id', 'name_en', 'name_ar'])
                        ->with([
                            'mediaFile:id,mediable_type,mediable_id,disk,path',
                            'childCategories' => fn ($childQuery) => $childQuery
                                ->orderBy('id')
                                ->select(['id', 'category_id', 'sub_category_id', 'name_en', 'name_ar']),
                        ]),
                ])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['id', 'name_en', 'name_ar', 'sort_order'])
                ->map(function (Category $category) use ($isArabic): Category {
                    $displayName = $isArabic && $category->name_ar
                        ? $category->name_ar
                        : $category->name_en;

                    $category->setAttribute('display_name', $displayName);
                    $category->setAttribute('slug', Str::slug($category->name_en) ?: (string) $category->id);
                    $category->setAttribute('display_image_url', $this->resolveValidMediaUrl($category->mediaFile));

                    $category->subCategories->each(function (SubCategory $subCategory) use ($isArabic): void {
                        $subDisplayName = $isArabic && $subCategory->name_ar
                            ? $subCategory->name_ar
                            : $subCategory->name_en;

                        $subCategory->setAttribute('display_name', $subDisplayName);
                        $subCategory->setAttribute('slug', Str::slug($subCategory->name_en) ?: (string) $subCategory->id);
                        $subCategory->setAttribute('display_image_url', $this->resolveValidMediaUrl($subCategory->mediaFile));

                        $subCategory->childCategories->each(function ($childCategory) use ($isArabic): void {
                            $childDisplayName = $isArabic && $childCategory->name_ar
                                ? $childCategory->name_ar
                                : $childCategory->name_en;

                            $childCategory->setAttribute('display_name', $childDisplayName);
                            $childCategory->setAttribute('slug', Str::slug($childCategory->name_en) ?: (string) $childCategory->id);
                        });
                    });

                    return $category;
                });

            $view->with('headerCategories', $headerCategories);
        });

        // Register clean category/subcategory/child-category slug URLs after all module routes
        $this->app->booted(function (): void {
            Route::middleware('web')
                ->get('/{slug}/{subCategorySlug?}/{childCategorySlug?}', [HomeController::class, 'categoryProducts'])
                ->where('slug', '(?!(?:api|storage|up|sanctum|livewire)$)[^/]+')
                ->name('category.products');
        });
    }

    /**
     * Resolve a valid public URL for a media file if it exists on disk.
     */
    private function resolveValidMediaUrl(?object $media): ?string
    {
        if ($media === null || ! filled($media->path ?? null)) {
            return null;
        }

        $diskName = $media->disk ?: 'public';

        if (! Storage::disk($diskName)->exists($media->path)) {
            return null;
        }

        return $media->url;
    }
}
