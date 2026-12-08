<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use Modules\ProductManagement\Models\Category;
use Modules\ProductManagement\Models\ItemMaster;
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

                return $media !== null &&
                    filled($media->path) &&
                    Storage::disk($media->disk ?: 'public')->exists($media->path);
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
                $hasValidMedia = $media !== null &&
                    filled($media->path) &&
                    Storage::disk($diskName)->exists($media->path);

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

        $trendingProducts = $this
            ->trendingProductsQuery()
            ->where('featured_product', 1)
            ->orderByDesc('best_selling_status')
            ->orderByDesc('new_arrival_product')
            ->orderByDesc('id')
            ->get($this->productSelectColumns())
            ->map(fn(ItemMaster $item): ItemMaster => $this->decorateProduct($item));

        return view('frontend.index', compact('categories', 'banners', 'trendingProducts'));
    }

    /**
     * Display all trending products (where trending_product = 1) with sidebar filter facets.
     */
    public function trendingProducts(): View
    {
        $trendingProducts = $this
            ->trendingProductsQuery()
            ->orderByDesc('featured_product')
            ->orderByDesc('best_selling_status')
            ->orderByDesc('new_arrival_product')
            ->orderByDesc('id')
            ->get($this->productSelectColumns())
            ->map(fn(ItemMaster $item): ItemMaster => $this->decorateProduct($item));

        $categoryCounts = $trendingProducts
            ->filter(fn(ItemMaster $item): bool => $item->category_id !== null)
            ->groupBy('category_id')
            ->map
            ->count();

        $allCategories = Category::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name_en', 'name_ar']);

        $filterCategories = $allCategories
            ->map(function (Category $category) use ($categoryCounts): Category {
                $category->setAttribute('products_count', (int) ($categoryCounts[$category->id] ?? 0));

                return $category;
            })
            ->sortByDesc(fn(Category $category): int => $category->products_count > 0 ? 1 : 0)
            ->values();

        $brandCounts = $trendingProducts
            ->filter(fn(ItemMaster $item): bool => $item->brand_id !== null && $item->brand !== null)
            ->groupBy('brand_id')
            ->map(function ($items): array {
                $brand = $items->first()->brand;

                return [
                    'id' => $brand->id,
                    'name' => app()->getLocale() === 'ar' ? ($brand->name_ar ?: $brand->name_en) : $brand->name_en,
                    'count' => $items->count(),
                ];
            })
            ->sortByDesc('count')
            ->values();

        $discountCounts = [
            10 => $trendingProducts->filter(fn(ItemMaster $item): bool => (int) ($item->discount_percent ?? 0) >= 10)->count(),
            25 => $trendingProducts->filter(fn(ItemMaster $item): bool => (int) ($item->discount_percent ?? 0) >= 25)->count(),
            50 => $trendingProducts->filter(fn(ItemMaster $item): bool => (int) ($item->discount_percent ?? 0) >= 50)->count(),
        ];

        $highestPrice = (float) ($trendingProducts->max('display_price') ?? 0);
        $maxPriceFilter = max(10000, (int) (ceil($highestPrice / 1000) * 1000));

        return view('frontend.trending-products', compact(
            'trendingProducts',
            'filterCategories',
            'brandCounts',
            'discountCounts',
            'maxPriceFilter'
        ));
    }

    /**
     * Display the product details page using only the product's name, image, and price.
     */
    public function productDetails(string $identifier): View
    {
        $product = ItemMaster::query()
            ->with([
                'category:id,name_en,name_ar',
                'brand:id,name_en,name_ar',
                'masterImage:id,mediable_type,mediable_id,disk,path,collection',
                'mediaFile:id,mediable_type,mediable_id,disk,path,collection',
                'colorImages:id,item_master_id,image_path,is_primary,sort_order',
                'variants:id,item_master_id,selling_price,offer_price,min_retail_price,status',
            ])
            ->where(function (Builder $query) use ($identifier): void {
                $query->where('slug', $identifier);

                if (ctype_digit($identifier)) {
                    $query->orWhere('id', (int) $identifier);
                }
            })
            ->firstOrFail($this->productSelectColumns());

        $this->decorateProduct($product);

        $relatedProducts = ItemMaster::query()
            ->where('id', '!=', $product->id)
            ->with([
                'category:id,name_en,name_ar',
                'brand:id,name_en,name_ar',
                'masterImage:id,mediable_type,mediable_id,disk,path,collection',
                'mediaFile:id,mediable_type,mediable_id,disk,path,collection',
                'colorImages:id,item_master_id,image_path,is_primary,sort_order',
                'variants:id,item_master_id,selling_price,offer_price,min_retail_price,status',
            ])
            ->orderByDesc('trending_product')
            ->orderByDesc('id')
            ->limit(14)
            ->get($this->productSelectColumns())
            ->map(fn(ItemMaster $item): ItemMaster => $this->decorateProduct($item));

        return view('frontend.product-details', compact('product', 'relatedProducts'));
    }

    /**
     * Base query for active trending products.
     *
     * @return Builder<ItemMaster>
     */
    private function trendingProductsQuery(): Builder
    {
        return ItemMaster::query()
            ->where('trending_product', 1)
            ->with([
                'category:id,name_en,name_ar',
                'brand:id,name_en,name_ar',
                'masterImage:id,mediable_type,mediable_id,disk,path,collection',
                'mediaFile:id,mediable_type,mediable_id,disk,path,collection',
                'colorImages:id,item_master_id,image_path,is_primary,sort_order',
                'variants:id,item_master_id,selling_price,offer_price,min_retail_price,status',
            ]);
    }

    /**
     * Columns selected for product card rendering.
     *
     * @return array<int, string>
     */
    private function productSelectColumns(): array
    {
        return [
            'id',
            'name_en',
            'name_ar',
            'slug',
            'category_id',
            'brand_id',
            'selling_price',
            'offer_price',
            'min_retail_price',
            'offer_product_status',
            'best_selling_status',
            'featured_product',
            'new_arrival_product',
            'trending_product',
        ];
    }

    /**
     * Attach display image, pricing, discount, and label attributes to a product.
     */
    private function decorateProduct(ItemMaster $item): ItemMaster
    {
        $imageUrl = $this->resolveProductImageUrl($item);
        [$displayPrice, $comparePrice, $discountPercent] = $this->resolveProductPricing($item);

        $displayName = app()->getLocale() === 'ar'
            ? ($item->name_ar ?: $item->name_en)
            : $item->name_en;

        $metaLabel = $item->brand?->name_en
            ?: ($item->best_selling_status ? 'Best Seller' : ($item->new_arrival_product ? 'New Arrival' : ($item->category?->name_en ?: 'Trending')));

        $item->setAttribute('display_name', $displayName);
        $item->setAttribute('details_url', route('product.details', $item->slug ?: $item->id));
        $item->setAttribute('display_image_url', $imageUrl);
        $item->setAttribute('display_price', $displayPrice);
        $item->setAttribute('compare_price', $comparePrice);
        $item->setAttribute('discount_percent', $discountPercent);
        $item->setAttribute('formatted_display_price', $this->formatPrice($displayPrice));
        $item->setAttribute('formatted_compare_price', $comparePrice !== null ? $this->formatPrice($comparePrice) : null);
        $item->setAttribute('meta_label', $metaLabel);

        return $item;
    }

    /**
     * Resolve the first existing image URL for a product item.
     */
    private function resolveProductImageUrl(ItemMaster $item): ?string
    {
        foreach ([$item->masterImage, $item->mediaFile] as $media) {
            if ($media === null || blank($media->path)) {
                continue;
            }

            $diskName = $media->disk ?: 'public';
            if (Storage::disk($diskName)->exists($media->path)) {
                return $media->url;
            }
        }

        $orderedColorImages = $item
            ->colorImages
            ->sortBy([
                ['is_primary', 'desc'],
                ['sort_order', 'asc'],
            ]);

        foreach ($orderedColorImages as $colorImage) {
            if (filled($colorImage->image_path) && Storage::disk('public')->exists($colorImage->image_path)) {
                return $colorImage->url;
            }
        }

        return null;
    }

    /**
     * Resolve selling price, optional compare-at price, and discount percentage.
     *
     * @return array{0: float, 1: float|null, 2: int|null}
     */
    private function resolveProductPricing(ItemMaster $item): array
    {
        $activeVariant = $item->variants->firstWhere('status', 1) ?? $item->variants->first();

        $sellingPrice = (float) ($item->selling_price ?? 0);
        if ($sellingPrice <= 0 && $activeVariant !== null) {
            $sellingPrice = (float) ($activeVariant->selling_price ?? 0);
        }

        $offerPrice = (float) ($item->offer_price ?? 0);
        if ($offerPrice <= 0 && $activeVariant !== null) {
            $offerPrice = (float) ($activeVariant->offer_price ?? 0);
        }

        $mrpPrice = (float) ($item->min_retail_price ?? 0);
        if ($mrpPrice <= 0 && $activeVariant !== null) {
            $mrpPrice = (float) ($activeVariant->min_retail_price ?? 0);
        }

        $displayPrice = $sellingPrice;
        $comparePrice = null;

        if ($offerPrice > 0 && $sellingPrice > $offerPrice) {
            $displayPrice = $offerPrice;
            $comparePrice = $sellingPrice;
        } elseif ($mrpPrice > $sellingPrice && $sellingPrice > 0) {
            $displayPrice = $sellingPrice;
            $comparePrice = $mrpPrice;
        }

        $discountPercent = null;
        if ($comparePrice !== null && $comparePrice > $displayPrice && $displayPrice > 0) {
            $discountPercent = (int) round((($comparePrice - $displayPrice) / $comparePrice) * 100);
        }

        return [$displayPrice, $comparePrice, $discountPercent];
    }

    /**
     * Format currency price cleanly without trailing .00 on whole numbers.
     */
    private function formatPrice(float $amount): string
    {
        $hasDecimals = abs($amount - floor($amount)) > 0.001;

        return '₹' . number_format($amount, $hasDecimals ? 2 : 0);
    }
}
