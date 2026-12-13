<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Marketing\Models\Banner;
use Modules\Marketing\Models\Carousel;
use Modules\ProductManagement\Models\Category;
use Modules\ProductManagement\Models\ChildCategory;
use Modules\ProductManagement\Models\ColorManagement;
use Modules\ProductManagement\Models\ItemMaster;
use Modules\ProductManagement\Models\ItemVariant;
use Modules\ProductManagement\Models\Size;
use Modules\ProductManagement\Models\SubCategory;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->where('featured_product', true)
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

                $displayText = $banner->text_en;
                if (app()->getLocale() === 'ar' && $banner->text_ar) {
                    $displayText = $banner->text_ar;
                }

                $banner->setAttribute('display_text', $displayText);
                $banner->setAttribute('display_image_url', $hasValidMedia ? $media->url : null);
                $banner->setAttribute('is_wide_image', $isWideImage);

                return $banner;
            });

        $trendingProducts = $this->decorateProducts(
            $this
                ->trendingProductsQuery()
                ->where('featured_product', 1)
                ->orderByDesc('best_selling_status')
                ->orderByDesc('new_arrival_product')
                ->orderByDesc('id')
                ->get($this->productSelectColumns())
        );

        $topSellingProducts = $this->decorateProducts(
            $this
                ->topSellingProductsQuery()
                ->where('featured_product', 1)
                ->orderByDesc('best_selling_status')
                ->orderByDesc('new_arrival_product')
                ->orderByDesc('id')
                ->get($this->productSelectColumns())
        );

        // Banners start auto scrolling only when there are more than 3 banners
        $autoScrollBanners = $banners->count() > 3;
        $bannerScrollTime = max(18, $banners->count() * 6);

        $carousels = Carousel::query()
            ->where('is_delete', 0)
            ->with('mediaFile:id,mediable_type,mediable_id,disk,path')
            ->orderBy('id')
            ->get(['id', 'title', 'heading', 'subheading', 'shop_now_url'])
            ->map(function (Carousel $carousel): Carousel {
                $media = $carousel->mediaFile;
                $diskName = $media?->disk ?: 'public';
                $hasValidMedia = $media !== null &&
                    filled($media->path) &&
                    Storage::disk($diskName)->exists($media->path);

                $heading = trim((string) $carousel->heading);
                if (str_contains($heading, ' ')) {
                    $headingMain = Str::beforeLast($heading, ' ');
                    $headingAccent = Str::afterLast($heading, ' ');
                } else {
                    $headingMain = '';
                    $headingAccent = $heading;
                }

                $carousel->setAttribute('display_image_url', $hasValidMedia ? $media->url : null);
                $carousel->setAttribute('heading_main', $headingMain);
                $carousel->setAttribute('heading_accent', $headingAccent);

                return $carousel;
            });

        return view('frontend.index', compact(
            'categories',
            'banners',
            'carousels',
            'trendingProducts',
            'topSellingProducts',
            'autoScrollBanners',
            'bannerScrollTime'
        ));
    }

    /**
     * Display all trending products (where trending_product = 1) with sidebar filter facets.
     */
    public function trendingProducts(): View
    {
        $trendingProducts = $this->decorateProducts(
            $this
                ->trendingProductsQuery()
                ->orderByDesc('featured_product')
                ->orderByDesc('best_selling_status')
                ->orderByDesc('new_arrival_product')
                ->orderByDesc('id')
                ->get($this->productSelectColumns())
        );

        return view('frontend.trending-products', $this->buildCatalogViewData($trendingProducts));
    }

    /**
     * Display all top selling products (where top_selling_product = 1) with sidebar filter facets.
     */
    public function topSellingProducts(): View
    {
        $topSellingProducts = $this->decorateProducts(
            $this
                ->topSellingProductsQuery()
                ->orderByDesc('featured_product')
                ->orderByDesc('best_selling_status')
                ->orderByDesc('new_arrival_product')
                ->orderByDesc('id')
                ->get($this->productSelectColumns())
        );

        return view('frontend.trending-products', array_merge(
            $this->buildCatalogViewData($topSellingProducts),
            [
                'pageTitle' => 'Top Selling Products',
                'pageSubtitle' => 'Explore our highest-selling and customer-favorite products',
                'toolbarTitle' => 'All Top Selling Products',
                'emptyFilterMessage' => 'No top selling products match your selected filters.',
                'emptyMessage' => 'No top selling products available right now.',
            ]
        ));
    }

    /**
     * Display all products belonging to a specific category resolved by slug.
     */
    public function categoryProducts(
        Request $request,
        string $slug,
        ?string $subCategorySlug = null,
        ?string $childCategorySlug = null
    ): View {
        $isArabic = app()->getLocale() === 'ar';

        $category = Category::query()
            ->get(['id', 'name_en', 'name_ar'])
            ->first(fn (Category $cat): bool => Str::slug($cat->name_en) === $slug || (string) $cat->id === $slug);

        if ($category === null) {
            abort(404);
        }

        $categoryName = $isArabic && $category->name_ar
            ? $category->name_ar
            : $category->name_en;

        $productsQuery = ItemMaster::query()
            ->where('category_id', $category->id);

        $subCategory = null;
        if ($subCategorySlug !== null) {
            $subCategory = SubCategory::query()
                ->where('category_id', $category->id)
                ->get(['id', 'category_id', 'name_en', 'name_ar'])
                ->first(fn (SubCategory $sub): bool => Str::slug($sub->name_en) === $subCategorySlug || (string) $sub->id === $subCategorySlug);

            if ($subCategory === null) {
                abort(404);
            }

            $productsQuery->where('sub_category_id', $subCategory->id);
        } elseif ($request->integer('sub_category') > 0) {
            $productsQuery->where('sub_category_id', $request->integer('sub_category'));
        }

        $childCategory = null;
        if ($childCategorySlug !== null) {
            $childQuery = ChildCategory::query()->where('category_id', $category->id);
            if ($subCategory !== null) {
                $childQuery->where('sub_category_id', $subCategory->id);
            }

            $childCategory = $childQuery
                ->get(['id', 'category_id', 'sub_category_id', 'name_en', 'name_ar'])
                ->first(fn (ChildCategory $child): bool => Str::slug($child->name_en) === $childCategorySlug || (string) $child->id === $childCategorySlug);

            if ($childCategory === null) {
                abort(404);
            }

            $productsQuery->where('child_category_id', $childCategory->id);
        } elseif ($request->integer('child_category') > 0) {
            $productsQuery->where('child_category_id', $request->integer('child_category'));
        }

        $activeTitle = $categoryName;
        if ($childCategory !== null) {
            $activeTitle = $isArabic && $childCategory->name_ar ? $childCategory->name_ar : $childCategory->name_en;
        } elseif ($subCategory !== null) {
            $activeTitle = $isArabic && $subCategory->name_ar ? $subCategory->name_ar : $subCategory->name_en;
        }

        $categoryProducts = $this->decorateProducts(
            $productsQuery
                ->with($this->productCardRelations())
                ->orderByDesc('featured_product')
                ->orderByDesc('best_selling_status')
                ->orderByDesc('new_arrival_product')
                ->orderByDesc('id')
                ->get($this->productSelectColumns())
        );

        return view('frontend.trending-products', array_merge(
            $this->buildCatalogViewData($categoryProducts),
            [
                'pageTitle' => $activeTitle,
                'pageSubtitle' => "Explore our latest {$activeTitle} collection",
                'toolbarTitle' => "All {$activeTitle} Products",
                'emptyFilterMessage' => "No {$activeTitle} products match your selected filters.",
                'emptyMessage' => "No {$activeTitle} products available right now.",
                'hideCategoryFilter' => true,
            ]
        ));
    }

    /**
     * Build shared catalog listing and sidebar filter facet data.
     *
     * @param  Collection<int, ItemMaster>  $trendingProducts
     * @return array<string, mixed>
     */
    private function buildCatalogViewData(Collection $trendingProducts): array
    {
        $categoryCounts = $trendingProducts
            ->filter(fn (ItemMaster $item): bool => $item->category_id !== null)
            ->groupBy('category_id')
            ->map
            ->count();

        $allCategories = Category::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name_en', 'name_ar']);

        $filterCategories = $allCategories
            ->map(function (Category $category) use ($categoryCounts): Category {
                $displayName = $category->name_en;
                if (app()->getLocale() === 'ar' && $category->name_ar) {
                    $displayName = $category->name_ar;
                }

                $category->setAttribute('display_name', $displayName);
                $category->setAttribute('products_count', (int) ($categoryCounts[$category->id] ?? 0));

                return $category;
            })
            ->sortByDesc(fn (Category $category): int => $category->products_count > 0 ? 1 : 0)
            ->values();

        $brandCounts = $trendingProducts
            ->filter(fn (ItemMaster $item): bool => $item->brand_id !== null && $item->brand !== null)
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
            10 => $trendingProducts->filter(fn (ItemMaster $item): bool => (int) ($item->discount_percent ?? 0) >= 10)->count(),
            25 => $trendingProducts->filter(fn (ItemMaster $item): bool => (int) ($item->discount_percent ?? 0) >= 25)->count(),
            50 => $trendingProducts->filter(fn (ItemMaster $item): bool => (int) ($item->discount_percent ?? 0) >= 50)->count(),
        ];

        $highestPrice = (float) ($trendingProducts->max('display_price') ?? 0);
        $maxPriceFilter = max(10000, (int) (ceil($highestPrice / 1000) * 1000));

        return compact(
            'trendingProducts',
            'filterCategories',
            'brandCounts',
            'discountCounts',
            'maxPriceFilter'
        );
    }

    /**
     * Display the product details page with backend colors, sizes, variants, and color-based images.
     */
    public function productDetails(Request $request, string $identifier): View
    {
        $product = ItemMaster::query()
            ->with([
                'category:id,name_en,name_ar',
                'brand:id,name_en,name_ar',
                'masterImage:id,mediable_type,mediable_id,disk,path,collection',
                'mediaFile:id,mediable_type,mediable_id,disk,path,collection',
                'subImages:id,mediable_type,mediable_id,disk,path,collection',
                'colorImages:id,item_master_id,color_id,image_path,is_primary,sort_order',
                'colorImages.color:id,name_en,name_ar,color_code',
                'variants:id,item_master_id,size_id,color_id,sku,selling_price,offer_price,min_retail_price,status',
                'variants.color:id,name_en,name_ar,color_code',
                'variants.size:id,name,code,category_id',
                'attributeValues:id,item_master_id,attribute_id,attribute_value',
                'attributeValues.attribute:id,name',
            ])
            ->where(function (Builder $query) use ($identifier): void {
                $query->where('slug', $identifier);

                if (ctype_digit($identifier)) {
                    $query->orWhere('id', (int) $identifier);
                }
            })
            ->firstOrFail($this->productDetailSelectColumns());

        $this->decorateProducts(collect([$product]));

        $detailData = $this->buildProductDetailData($product, $request->query('color'));

        $relatedProducts = $this->decorateProducts(
            ItemMaster::query()
                ->where('id', '!=', $product->id)
                ->with($this->productCardRelations())
                ->orderByDesc('trending_product')
                ->orderByDesc('id')
                ->limit(14)
                ->get($this->productSelectColumns())
        );

        return view('frontend.product-details', array_merge(
            compact('product', 'relatedProducts'),
            $detailData
        ));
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
            ->with($this->productCardRelations());
    }

    /**
     * Base query for active top selling products.
     *
     * @return Builder<ItemMaster>
     */
    private function topSellingProductsQuery(): Builder
    {
        return ItemMaster::query()
            ->where('top_selling_product', 1)
            ->with($this->productCardRelations());
    }

    /**
     * Eager-loaded relations for product listing cards.
     *
     * @return array<int, string>
     */
    private function productCardRelations(): array
    {
        return [
            'category:id,name_en,name_ar',
            'brand:id,name_en,name_ar',
            'masterImage:id,mediable_type,mediable_id,disk,path,collection',
            'mediaFile:id,mediable_type,mediable_id,disk,path,collection',
            'colorImages:id,item_master_id,color_id,image_path,is_primary,sort_order',
            'colorImages.color:id,name_en,name_ar,color_code',
            'variants:id,item_master_id,size_id,color_id,selling_price,offer_price,min_retail_price,status',
            'variants.color:id,name_en,name_ar,color_code',
        ];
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
            'size',
            'colors',
            'selling_price',
            'offer_price',
            'min_retail_price',
            'offer_product_status',
            'best_selling_status',
            'featured_product',
            'new_arrival_product',
            'trending_product',
            'top_selling_product',
        ];
    }

    /**
     * Columns selected for the product details page.
     *
     * @return array<int, string>
     */
    private function productDetailSelectColumns(): array
    {
        return array_merge($this->productSelectColumns(), [
            'sku',
            'item_code',
            'description_en',
            'description_ar',
            'is_return_eligible',
            'return_period_days',
            'is_exchange_available',
            'is_free_shipping',
        ]);
    }

    /**
     * Batch-load color metadata and decorate a collection of products.
     *
     * @param  Collection<int, ItemMaster>  $products
     * @return Collection<int, ItemMaster>
     */
    private function decorateProducts(Collection $products): Collection
    {
        if ($products->isEmpty()) {
            return $products;
        }

        $allColorIds = $products
            ->flatMap(fn (ItemMaster $item): array => $this->extractProductColorIds($item))
            ->unique()
            ->values();

        $colorsById = $allColorIds->isNotEmpty()
            ? ColorManagement::query()
                ->whereIn('id', $allColorIds)
                ->get(['id', 'name_en', 'name_ar', 'color_code'])
                ->keyBy('id')
            : collect();

        return $products->map(fn (ItemMaster $item): ItemMaster => $this->decorateProduct($item, $colorsById));
    }

    /**
     * Attach display image, pricing, discount, colors, and label attributes to a product.
     *
     * @param  Collection<int, ColorManagement>  $colorsById
     */
    private function decorateProduct(ItemMaster $item, Collection $colorsById): ItemMaster
    {
        $displayColors = $this->resolveProductColors($item, $colorsById);
        $primaryColor = collect($displayColors)->first(fn (array $color): bool => filled($color['cover_image_url']))
            ?? ($displayColors[0] ?? null);

        $imageUrl = $this->resolveProductImageUrl($item, $primaryColor);
        [$displayPrice, $comparePrice, $discountPercent] = $this->resolveProductPricing($item);

        $displayName = app()->getLocale() === 'ar'
            ? ($item->name_ar ?: $item->name_en)
            : $item->name_en;

        $metaLabel = $item->brand?->name_en
            ?: ($item->best_selling_status ? 'Best Seller' : ($item->new_arrival_product ? 'New Arrival' : ($item->category?->name_en ?: 'Trending')));

        $detailsParams = ['identifier' => $item->slug ?: $item->id];
        if ($primaryColor !== null) {
            $detailsParams['color'] = $primaryColor['id'];
        }

        // Add the page link and the active flag to every color, so the view stays simple
        foreach ($displayColors as $key => $color) {
            $displayColors[$key]['url'] = route('product.details', [
                'identifier' => $item->slug ?: $item->id,
                'color' => $color['id'],
            ]);
            $displayColors[$key]['is_active'] = $primaryColor !== null && $primaryColor['id'] === $color['id'];
        }

        $cardTitle = $displayName;
        if ($primaryColor !== null && filled($primaryColor['name'])) {
            $cardTitle .= ' ('.$primaryColor['name'].')';
        }

        $item->setAttribute('display_name', $displayName);
        $item->setAttribute('card_title', $cardTitle);
        $item->setAttribute('details_url', route('product.details', $detailsParams));
        $item->setAttribute('display_image_url', $imageUrl);
        $item->setAttribute('display_colors', $displayColors);
        $item->setAttribute('primary_color', $primaryColor);
        $item->setAttribute('display_price', $displayPrice);
        $item->setAttribute('compare_price', $comparePrice);
        $item->setAttribute('discount_percent', $discountPercent);
        $item->setAttribute('formatted_display_price', $this->formatPrice($displayPrice));
        $item->setAttribute('formatted_compare_price', $comparePrice !== null ? $this->formatPrice($comparePrice) : null);
        $item->setAttribute('meta_label', $metaLabel);

        return $item;
    }

    /**
     * Build structured colors, sizes, variants, gallery images, and JS payload for the product details page.
     *
     * @return array<string, mixed>
     */
    private function buildProductDetailData(ItemMaster $product, mixed $requestedColor): array
    {
        /** @var array<int, array{id: int, name: string, code: string, cover_image_url: string|null, images: array<int, string>}> $productColors */
        $productColors = $product->getAttribute('display_colors') ?? [];
        $fallbackImages = $this->resolveFallbackGalleryImages($product);
        $productSizes = $this->resolveProductSizes($product);
        $productVariants = $this->resolveProductVariants($product);

        $requestedColorId = is_scalar($requestedColor) && ctype_digit((string) $requestedColor)
            ? (int) $requestedColor
            : null;

        $colorMap = collect($productColors)->keyBy('id');
        $selectedColor = null;

        if ($requestedColorId !== null && $colorMap->has($requestedColorId)) {
            $selectedColor = $colorMap->get($requestedColorId);
        } elseif (! empty($productColors)) {
            $selectedColor = collect($productColors)->first(fn (array $color): bool => ! empty($color['images']))
                ?? $productColors[0];
        }

        $selectedColorId = $selectedColor['id'] ?? null;

        $availableSizeIdsForSelectedColor = $this->resolveAvailableSizeIdsForColor($productVariants, $selectedColorId);

        $selectedSize = null;
        if (! empty($productSizes)) {
            if (! empty($availableSizeIdsForSelectedColor)) {
                $selectedSize = collect($productSizes)->first(
                    fn (array $size): bool => in_array($size['id'], $availableSizeIdsForSelectedColor, true)
                );
            }
            $selectedSize ??= $productSizes[0];
        }

        $selectedSizeId = $selectedSize['id'] ?? null;

        $initialGalleryImages = ($selectedColor !== null && ! empty($selectedColor['images']))
            ? $selectedColor['images']
            : $fallbackImages;

        $defaultPricing = [
            'display_price' => (float) $product->display_price,
            'compare_price' => $product->compare_price !== null ? (float) $product->compare_price : null,
            'discount_percent' => $product->discount_percent,
            'formatted_display_price' => $product->formatted_display_price,
            'formatted_compare_price' => $product->formatted_compare_price,
        ];

        $initialPricing = $this->findMatchingVariantPricing(
            $productVariants,
            $selectedColorId,
            $selectedSizeId,
            $defaultPricing
        );

        $productDetailPayload = [
            'productName' => $product->display_name,
            'colors' => array_values($productColors),
            'sizes' => array_values($productSizes),
            'variants' => array_values($productVariants),
            'fallbackImages' => array_values($fallbackImages),
            'defaultPricing' => $defaultPricing,
            'selectedColorId' => $selectedColorId,
            'selectedSizeId' => $selectedSizeId,
        ];

        $productHighlights = $this->resolveProductHighlights($product, $selectedColor);

        // Mark the selected color
        foreach ($productColors as $key => $color) {
            $productColors[$key]['is_active'] = $color['id'] === $selectedColorId;
        }

        // Mark the selected size and the sizes that are available for the selected color
        foreach ($productSizes as $key => $size) {
            $productSizes[$key]['is_active'] = $size['id'] === $selectedSizeId;
            $productSizes[$key]['is_available'] = empty($availableSizeIdsForSelectedColor)
                || in_array($size['id'], $availableSizeIdsForSelectedColor);
        }

        $brandName = $product->brand?->name_en ?: 'TrendWear';

        return [
            'brandName' => $brandName,
            'sellerName' => $product->brand?->name_en ?: 'TrendWear Official',
            'mainImage' => $initialGalleryImages[0] ?? '',
            'hasGalleryImages' => count($initialGalleryImages) > 0,
            'hasMultipleGalleryImages' => count($initialGalleryImages) > 1,
            'deliveryDate' => now()->addDays(4)->format('j M'),
            'returnDays' => $product->return_period_days ?: 7,
            'isFreeDelivery' => $product->is_free_shipping || $initialPricing['display_price'] >= 999,
            'colorNames' => implode(', ', array_column($productColors, 'name')),
            'sizeCodes' => implode(', ', array_column($productSizes, 'code')),
            'productColors' => $productColors,
            'productSizes' => $productSizes,
            'productVariants' => $productVariants,
            'productHighlights' => $productHighlights,
            'fallbackImages' => $fallbackImages,
            'selectedColor' => $selectedColor,
            'selectedColorId' => $selectedColorId,
            'selectedSize' => $selectedSize,
            'selectedSizeId' => $selectedSizeId,
            'availableSizeIdsForSelectedColor' => $availableSizeIdsForSelectedColor,
            'initialGalleryImages' => $initialGalleryImages,
            'initialPricing' => $initialPricing,
            'productDetailPayload' => $productDetailPayload,
        ];
    }

    /**
     * Build ordered product highlight key-value pairs from backend attributes and metadata.
     *
     * @param  array{name: string}|null  $selectedColor
     * @return array<int, array{label: string, value: string, is_color?: bool}>
     */
    private function resolveProductHighlights(ItemMaster $product, ?array $selectedColor): array
    {
        $highlights = [];

        foreach ($product->attributeValues as $attrValue) {
            $label = trim((string) ($attrValue->attribute?->name ?? ''));
            $value = trim((string) ($attrValue->attribute_value ?? ''));

            if ($label === '' || $value === '') {
                continue;
            }

            $highlights[] = [
                'label' => $label,
                'value' => $value,
            ];
        }

        if ($selectedColor !== null && filled($selectedColor['name'])) {
            array_splice($highlights, min(1, count($highlights)), 0, [[
                'label' => 'Color',
                'value' => $selectedColor['name'],
                'is_color' => true,
            ]]);
        }

        if (count($highlights) < 4 && filled($product->brand?->name_en)) {
            $highlights[] = [
                'label' => 'Brand',
                'value' => $product->brand->name_en,
            ];
        }

        if (count($highlights) < 4 && filled($product->category?->name_en)) {
            $highlights[] = [
                'label' => 'Category',
                'value' => $product->category->name_en,
            ];
        }

        return array_slice($highlights, 0, 6);
    }

    /**
     * Collect ordered, deduplicated color IDs associated with an item master.
     *
     * @return array<int, int>
     */
    private function extractProductColorIds(ItemMaster $item): array
    {
        $ids = [];

        if (is_array($item->colors)) {
            foreach ($item->colors as $colorId) {
                if (is_numeric($colorId) && (int) $colorId > 0) {
                    $ids[] = (int) $colorId;
                }
            }
        }

        foreach ($item->colorImages as $colorImage) {
            if ($colorImage->color_id !== null && (int) $colorImage->color_id > 0) {
                $ids[] = (int) $colorImage->color_id;
            }
        }

        foreach ($item->variants as $variant) {
            if ($variant->color_id !== null && (int) $variant->color_id > 0) {
                $ids[] = (int) $variant->color_id;
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * Resolve color definitions and their color-specific existing gallery images for an item master.
     *
     * @param  Collection<int, ColorManagement>  $colorsById
     * @return array<int, array{id: int, name: string, code: string, cover_image_url: string|null, images: array<int, string>}>
     */
    private function resolveProductColors(ItemMaster $item, Collection $colorsById): array
    {
        $colorIds = $this->extractProductColorIds($item);
        if (empty($colorIds)) {
            return [];
        }

        $groupedColorImages = $item->colorImages
            ->filter(fn ($img): bool => $img->color_id !== null && filled($img->image_path) && Storage::disk('public')->exists($img->image_path))
            ->sortBy([
                ['is_primary', 'desc'],
                ['sort_order', 'asc'],
                ['id', 'asc'],
            ])
            ->groupBy('color_id');

        $isArabic = app()->getLocale() === 'ar';
        $resolved = [];

        foreach ($colorIds as $colorId) {
            /** @var ColorManagement|null $colorModel */
            $colorModel = $colorsById->get($colorId);

            if ($colorModel === null) {
                $colorModel = $item->colorImages->firstWhere('color_id', $colorId)?->color
                    ?? $item->variants->firstWhere('color_id', $colorId)?->color;
            }

            if ($colorModel === null) {
                continue;
            }

            $imagesForColor = ($groupedColorImages->get($colorId) ?? collect())
                ->map(fn ($img): string => $img->url)
                ->filter()
                ->unique()
                ->values()
                ->all();

            $name = $isArabic
                ? ($colorModel->name_ar ?: $colorModel->name_en)
                : $colorModel->name_en;

            $resolved[] = [
                'id' => (int) $colorModel->id,
                'name' => (string) $name,
                'code' => $colorModel->color_code ?: '#cbd5e1',
                'cover_image_url' => $imagesForColor[0] ?? null,
                'images' => $imagesForColor,
            ];
        }

        return $resolved;
    }

    /**
     * Resolve ordered sizes associated with an item master.
     *
     * @return array<int, array{id: int, name: string, code: string, display_label: string}>
     */
    private function resolveProductSizes(ItemMaster $product): array
    {
        $sizeIds = [];

        if (is_array($product->size)) {
            foreach ($product->size as $sizeId) {
                if (is_numeric($sizeId) && (int) $sizeId > 0) {
                    $sizeIds[] = (int) $sizeId;
                }
            }
        }

        foreach ($product->variants as $variant) {
            if ($variant->size_id !== null && (int) $variant->size_id > 0) {
                $sizeIds[] = (int) $variant->size_id;
            }
        }

        $sizeIds = array_values(array_unique($sizeIds));
        if (empty($sizeIds)) {
            return [];
        }

        $sizesById = Size::query()
            ->whereIn('id', $sizeIds)
            ->get(['id', 'name', 'code'])
            ->keyBy('id');

        $resolved = [];
        foreach ($sizeIds as $sizeId) {
            /** @var Size|null $sizeModel */
            $sizeModel = $sizesById->get($sizeId) ?? $product->variants->firstWhere('size_id', $sizeId)?->size;
            if ($sizeModel === null) {
                continue;
            }

            $name = trim((string) ($sizeModel->name ?? ''));
            $code = trim((string) ($sizeModel->code ?? ''));
            $buttonText = $code !== '' ? $code : $name;

            if ($buttonText === '') {
                continue;
            }

            $displayLabel = ($name !== '' && $code !== '' && strcasecmp($name, $code) !== 0)
                ? $name.' ('.$code.')'
                : ($name !== '' ? $name : $code);

            $resolved[] = [
                'id' => (int) $sizeModel->id,
                'name' => $name !== '' ? $name : $buttonText,
                'code' => $buttonText,
                'display_label' => $displayLabel,
            ];
        }

        return $resolved;
    }

    /**
     * Resolve active variants with computed pricing for dynamic color/size selection.
     *
     * @return array<int, array{id: int, color_id: int|null, size_id: int|null, sku: string|null, display_price: float, compare_price: float|null, discount_percent: int|null, formatted_display_price: string, formatted_compare_price: string|null}>
     */
    private function resolveProductVariants(ItemMaster $product): array
    {
        $activeVariants = $product->variants->where('status', 1);
        if ($activeVariants->isEmpty()) {
            $activeVariants = $product->variants;
        }

        return $activeVariants->map(function (ItemVariant $variant) use ($product): array {
            [$displayPrice, $comparePrice, $discountPercent] = $this->resolveVariantPricing($product, $variant);

            return [
                'id' => (int) $variant->id,
                'color_id' => $variant->color_id !== null ? (int) $variant->color_id : null,
                'size_id' => $variant->size_id !== null ? (int) $variant->size_id : null,
                'sku' => $variant->sku,
                'display_price' => $displayPrice,
                'compare_price' => $comparePrice,
                'discount_percent' => $discountPercent,
                'formatted_display_price' => $this->formatPrice($displayPrice),
                'formatted_compare_price' => $comparePrice !== null ? $this->formatPrice($comparePrice) : null,
            ];
        })->values()->all();
    }

    /**
     * Resolve size IDs available for a specific color from the product's active variants.
     *
     * @param  array<int, array{color_id: int|null, size_id: int|null}>  $variants
     * @return array<int, int>
     */
    private function resolveAvailableSizeIdsForColor(array $variants, ?int $colorId): array
    {
        if ($colorId === null || empty($variants)) {
            return [];
        }

        $colorVariantsWithSizes = collect($variants)->filter(
            fn (array $variant): bool => $variant['color_id'] === $colorId && $variant['size_id'] !== null
        );

        return $colorVariantsWithSizes
            ->pluck('size_id')
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Find pricing matching the active color and size combination.
     *
     * @param  array<int, array{color_id: int|null, size_id: int|null, display_price: float, compare_price: float|null, discount_percent: int|null, formatted_display_price: string, formatted_compare_price: string|null}>  $variants
     * @param  array{display_price: float, compare_price: float|null, discount_percent: int|null, formatted_display_price: string, formatted_compare_price: string|null}  $fallback
     * @return array{display_price: float, compare_price: float|null, discount_percent: int|null, formatted_display_price: string, formatted_compare_price: string|null}
     */
    private function findMatchingVariantPricing(array $variants, ?int $colorId, ?int $sizeId, array $fallback): array
    {
        $collection = collect($variants);

        $match = null;
        if ($colorId !== null && $sizeId !== null) {
            $match = $collection->first(fn (array $v): bool => $v['color_id'] === $colorId && $v['size_id'] === $sizeId);
        }

        if ($match === null && $colorId !== null) {
            $match = $collection->first(fn (array $v): bool => $v['color_id'] === $colorId && $v['size_id'] === null);
        }

        if ($match === null && $sizeId !== null) {
            $match = $collection->first(fn (array $v): bool => $v['color_id'] === null && $v['size_id'] === $sizeId);
        }

        if ($match === null) {
            return $fallback;
        }

        return [
            'display_price' => $match['display_price'],
            'compare_price' => $match['compare_price'],
            'discount_percent' => $match['discount_percent'],
            'formatted_display_price' => $match['formatted_display_price'],
            'formatted_compare_price' => $match['formatted_compare_price'],
        ];
    }

    /**
     * Resolve non-color-specific fallback gallery images (master image + sub images).
     *
     * @return array<int, string>
     */
    private function resolveFallbackGalleryImages(ItemMaster $product): array
    {
        $urls = [];

        foreach ([$product->masterImage, $product->mediaFile] as $media) {
            if ($media === null || blank($media->path)) {
                continue;
            }

            $diskName = $media->disk ?: 'public';
            if (Storage::disk($diskName)->exists($media->path)) {
                $urls[] = $media->url;
            }
        }

        foreach ($product->subImages as $subMedia) {
            if (blank($subMedia->path)) {
                continue;
            }

            $diskName = $subMedia->disk ?: 'public';
            if (Storage::disk($diskName)->exists($subMedia->path)) {
                $urls[] = $subMedia->url;
            }
        }

        return array_values(array_unique(array_filter($urls)));
    }

    /**
     * Resolve the first existing image URL for a product item.
     *
     * @param  array{cover_image_url: string|null}|null  $primaryColor
     */
    private function resolveProductImageUrl(ItemMaster $item, ?array $primaryColor = null): ?string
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

        if ($primaryColor !== null && filled($primaryColor['cover_image_url'])) {
            return $primaryColor['cover_image_url'];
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

        return $this->computePricing(
            (float) ($item->selling_price ?? 0) ?: (float) ($activeVariant?->selling_price ?? 0),
            (float) ($item->offer_price ?? 0) ?: (float) ($activeVariant?->offer_price ?? 0),
            (float) ($item->min_retail_price ?? 0) ?: (float) ($activeVariant?->min_retail_price ?? 0)
        );
    }

    /**
     * Resolve selling price, compare-at price, and discount percentage for a specific variant.
     *
     * @return array{0: float, 1: float|null, 2: int|null}
     */
    private function resolveVariantPricing(ItemMaster $item, ItemVariant $variant): array
    {
        $sellingPrice = (float) ($variant->selling_price ?? 0);
        if ($sellingPrice <= 0) {
            $sellingPrice = (float) ($item->selling_price ?? 0);
        }

        $offerPrice = (float) ($variant->offer_price ?? 0);
        if ($offerPrice <= 0) {
            $offerPrice = (float) ($item->offer_price ?? 0);
        }

        $mrpPrice = (float) ($variant->min_retail_price ?? 0);
        if ($mrpPrice <= 0) {
            $mrpPrice = (float) ($item->min_retail_price ?? 0);
        }

        return $this->computePricing($sellingPrice, $offerPrice, $mrpPrice);
    }

    /**
     * Compute display price, compare-at price, and discount percentage from price inputs.
     *
     * @return array{0: float, 1: float|null, 2: int|null}
     */
    private function computePricing(float $sellingPrice, float $offerPrice, float $mrpPrice): array
    {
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

        return '₹'.number_format($amount, $hasDecimals ? 2 : 0);
    }
}
