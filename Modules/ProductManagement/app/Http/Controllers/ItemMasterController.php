<?php

namespace Modules\ProductManagement\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\ProductManagement\Http\Requests\ItemMasterRequest;
use Modules\ProductManagement\Models\Brand;
use Modules\ProductManagement\Models\Category;
use Modules\ProductManagement\Models\ColorManagement;
use Modules\ProductManagement\Models\ItemMaster;
use Modules\ProductManagement\Models\ProductAttribute;
use Modules\ProductManagement\Models\Size;
use Modules\ProductManagement\Models\SubCategory;
use Yajra\DataTables\Facades\DataTables;

class ItemMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::query()
            ->orderBy('name_en')
            ->get(['id', 'name_en']);

        $subCategories = SubCategory::query()
            ->orderBy('name_en')
            ->get(['id', 'category_id', 'name_en']);

        $brands = Brand::query()
            ->where('is_delete', 0)
            ->orderBy('name_en')
            ->get(['id', 'name_en']);

        $stats = $this->getItemMasterStats();

        return view('productmanagement::item_master', compact(
            'categories',
            'subCategories',
            'brands',
            'stats'
        ));
    }

    /**
     * DataTable data source for item masters.
     */
    public function data(Request $request)
    {
        $query = ItemMaster::query()
            ->with([
                'category:id,name_en',
                'subCategory:id,name_en',
                'brand:id,name_en',
                'masterImage:id,mediable_type,mediable_id,disk,path',
                'colorImages:id,item_master_id,color_id,image_path,is_primary,sort_order',
            ])
            ->select([
                'id',
                'sku',
                'item_code',
                'name_en',
                'name_ar',
                'category_id',
                'sub_category_id',
                'brand_id',
                'cost_price',
                'selling_price',
                'offer_price',
                'min_retail_price',
                'min_qty',
                'offer_product_status',
                'best_selling_status',
                'featured_product',
                'new_arrival_product',
                'trending_product',
                'top_selling_product',
                'created_at',
            ]);

        if ($request->filled('category_id')) {
            $query->where('category_id', (int) $request->input('category_id'));
        }

        if ($request->filled('sub_category_id')) {
            $query->where('sub_category_id', (int) $request->input('sub_category_id'));
        }

        if ($request->filled('brand_id')) {
            $query->where('brand_id', (int) $request->input('brand_id'));
        }

        $statusFilter = $request->input('status');
        if ($statusFilter === 'active') {
            $query->where(function ($q): void {
                $q->whereNotNull('selling_price')
                    ->orWhereNotNull('offer_price')
                    ->orWhere('featured_product', true);
            });
        } elseif ($statusFilter === 'inactive') {
            $query->whereNull('selling_price')
                ->whereNull('offer_price')
                ->where('featured_product', false);
        } elseif ($statusFilter === 'featured') {
            $query->where('featured_product', true);
        }

        if ($request->filled('search_text')) {
            $search = trim((string) $request->input('search_text'));
            $query->where(function ($q) use ($search): void {
                $q->where('name_en', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('item_code', 'like', "%{$search}%");
            });
        }

        $stats = $this->getItemMasterStats();

        return DataTables::eloquent($query)
            ->addColumn('image_preview', function (ItemMaster $item): string {
                $coverUrl = $this->resolveCoverUrl($item);

                return $this->imagePreview($coverUrl, $item->name_en);
            })
            ->addColumn('cover_url', function (ItemMaster $item): ?string {
                return $this->resolveCoverUrl($item);
            })
            ->addColumn('category_name', function (ItemMaster $item): string {
                return e($item->category?->name_en ?? '-');
            })
            ->addColumn('sub_category_name', function (ItemMaster $item): string {
                return e($item->subCategory?->name_en ?? '-');
            })
            ->addColumn('brand_name', function (ItemMaster $item): string {
                return e($item->brand?->name_en ?? '-');
            })
            ->addColumn('sku_text', function (ItemMaster $item): string {
                return $item->sku ?: ($item->item_code ?: '-');
            })
            ->addColumn('sku_code', function (ItemMaster $item): string {
                $code = $item->sku ?: ($item->item_code ?: '-');

                return '<span class="badge bg-label-secondary font-monospace">'.e($code).'</span>';
            })
            ->addColumn('cost_price_formatted', function (ItemMaster $item): string {
                return $item->cost_price !== null ? number_format((float) $item->cost_price, 2) : '-';
            })
            ->addColumn('selling_price_formatted', function (ItemMaster $item): string {
                return $item->selling_price !== null ? number_format((float) $item->selling_price, 2) : '-';
            })
            ->addColumn('offer_price_formatted', function (ItemMaster $item): string {
                if ($item->offer_price === null) {
                    return '-';
                }

                return '<span class="badge bg-label-warning font-monospace">'.number_format((float) $item->offer_price, 2).'</span>';
            })
            ->addColumn('offer_price_plain', function (ItemMaster $item): string {
                return $item->offer_price !== null ? number_format((float) $item->offer_price, 2) : '-';
            })
            ->addColumn('is_active', function (ItemMaster $item): bool {
                return $item->selling_price !== null
                    || $item->offer_price !== null
                    || (bool) $item->featured_product;
            })
            ->addColumn('is_featured', function (ItemMaster $item): bool {
                return (bool) $item->featured_product;
            })
            ->addColumn('edit_url', function (ItemMaster $item): string {
                return route('productmanagement.item_master.edit', $item->id);
            })
            ->addColumn('featured_switch', function (ItemMaster $item): string {
                $checked = $item->featured_product ? 'checked' : '';

                return '
                    <div class="d-flex justify-content-center align-items-center">
                        <div class="form-check form-switch m-0 p-0">
                            <input class="form-check-input featured-toggle-btn"
                                   type="checkbox"
                                   role="switch"
                                   data-id="'.$item->id.'"
                                   '.$checked.'>
                        </div>
                    </div>';
            })
            ->addColumn('formatted_price', function (ItemMaster $item): string {
                if ($item->min_retail_price === null) {
                    return '-';
                }

                return number_format((float) $item->min_retail_price, 2);
            })
            ->addColumn('actions', function (ItemMaster $item): string {
                return $this->actionButtons($item->id, $item->name_en);
            })
            ->with(['stats' => $stats])
            ->rawColumns(['image_preview', 'sku_code', 'offer_price_formatted', 'featured_switch', 'actions'])
            ->toJson();
    }

    /**
     * Compute summary statistics for Item Master KPI cards.
     *
     * @return array<string, int>
     */
    private function getItemMasterStats(): array
    {
        $total = ItemMaster::query()->count();
        $active = ItemMaster::query()
            ->where(function ($q): void {
                $q->whereNotNull('selling_price')
                    ->orWhereNotNull('offer_price')
                    ->orWhere('featured_product', true);
            })
            ->count();

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => max(0, $total - $active),
            'featured' => ItemMaster::query()->where('featured_product', true)->count(),
        ];
    }

    /**
     * Resolve the primary image URL for an item master.
     */
    private function resolveCoverUrl(ItemMaster $item): ?string
    {
        return $item->masterImage?->url
            ?? $item->colorImages->firstWhere('is_primary', true)?->url
            ?? $item->colorImages->first()?->url;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::with(['subCategories' => function ($query) {
            $query->orderBy('name_en')->with(['childCategories' => function ($childQuery) {
                $childQuery->orderBy('name_en');
            }]);
        }])->orderBy('name_en')->get();

        $brands = Brand::where('is_delete', 0)->orderBy('name_en')->get();

        $nextItemCode = ItemMaster::generateNextItemCode();

        $colors = ColorManagement::query()
            ->where('is_delete', 0)
            ->where('status', 1)
            ->orderBy('name_en')
            ->get();

        $attributes = ProductAttribute::where('status', 1)->orderBy('sort_order')->get();
        $existingColorImages = [];
        $selectedColorIds = [];
        $selectedSizeIds = [];
        $attributeValues = [];

        return view('productmanagement::add_item_master', compact('categories', 'brands', 'nextItemCode', 'colors', 'attributes', 'existingColorImages', 'selectedColorIds', 'selectedSizeIds', 'attributeValues'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ItemMasterRequest $request): JsonResponse
    {
        $payload = $this->mapPayload($request);

        $requestedCode = $request->input('itemcodeId', $request->input('item_code'));
        if (empty($requestedCode) || is_numeric($requestedCode)) {
            $payload['item_code'] = ItemMaster::generateNextItemCode();
        } else {
            $payload['item_code'] = $requestedCode;
        }

        $itemMaster = ItemMaster::create($payload);

        $this->syncVariants($itemMaster, $request);
        $this->syncColorImages($itemMaster, $request);
        $this->syncAttributes($itemMaster, $request);

        if ($request->hasFile('master_image')) {
            $itemMaster->syncMediaFile($request->file('master_image'), 'item_masters', 'master_image');
        }

        if ($request->hasFile('sub_images')) {
            foreach ($request->file('sub_images') as $subImage) {
                if ($subImage) {
                    $path = $subImage->store('item_masters/gallery', 'public');
                    $itemMaster->mediaFiles()->create([
                        'disk' => 'public',
                        'path' => $path,
                        'file_name' => $subImage->getClientOriginalName(),
                        'mime_type' => $subImage->getClientMimeType(),
                        'size' => $subImage->getSize(),
                        'collection' => 'sub_images',
                    ]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Item Master created successfully.',
            'redirect' => route('productmanagement.item_master'),
            'id' => $itemMaster->id,
        ], 201);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $itemMaster = ItemMaster::with([
            'category',
            'subCategory',
            'childCategory',
            'brand',
            'masterImage',
            'subImages',
            'variants.size',
            'variants.color',
            'colorImages.color',
            'attributeValues.attribute',
        ])->findOrFail($id);

        $categories = Category::with(['subCategories' => function ($query) {
            $query->orderBy('name_en')->with(['childCategories' => function ($childQuery) {
                $childQuery->orderBy('name_en');
            }]);
        }])->orderBy('name_en')->get();

        $brands = Brand::where('is_delete', 0)->orderBy('name_en')->get();

        $availableSizes = collect();
        if ($itemMaster->category_id) {
            $availableSizes = Size::query()
                ->where('category_id', $itemMaster->category_id)
                ->where('is_delete', 0)
                ->where('status', 1)
                ->orderBy('id')
                ->get();
        }

        $selectedColorIds = (array) ($itemMaster->colors ?? []);
        $colors = ColorManagement::query()
            ->where('is_delete', 0)
            ->where(function ($query) use ($selectedColorIds) {
                $query->where('status', 1);
                if (! empty($selectedColorIds)) {
                    $query->orWhereIn('id', $selectedColorIds);
                }
            })
            ->orderBy('name_en')
            ->get();

        $attributes = ProductAttribute::where('status', 1)->orderBy('sort_order')->get();
        $existingColorImages = $itemMaster->colorImages->map(function ($img) {
            return [
                'id' => $img->id,
                'color_id' => $img->color_id,
                'url' => $img->url,
                'file_name' => $img->file_name,
                'is_primary' => (bool) $img->is_primary,
                'sort_order' => $img->sort_order,
            ];
        });

        $selectedColorIds = array_map('intval', (array) ($itemMaster->colors ?? []));
        $selectedSizeIds = array_map('intval', (array) ($itemMaster->size ?? []));

        // attribute_id => saved value
        $attributeValues = $itemMaster->attributeValues->pluck('attribute_value', 'attribute_id')->toArray();

        return view('productmanagement::add_item_master', compact('itemMaster', 'categories', 'brands', 'availableSizes', 'colors', 'attributes', 'existingColorImages', 'selectedColorIds', 'selectedSizeIds', 'attributeValues'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ItemMasterRequest $request, $id): JsonResponse
    {
        $itemMaster = ItemMaster::findOrFail($id);

        $payload = $this->mapPayload($request);
        $payload['item_code'] = $itemMaster->item_code ?? ItemMaster::generateNextItemCode();

        $itemMaster->update($payload);

        $this->syncVariants($itemMaster, $request);
        $this->syncColorImages($itemMaster, $request);
        $this->syncAttributes($itemMaster, $request);

        if ($request->hasFile('master_image')) {
            $itemMaster->syncMediaFile($request->file('master_image'), 'item_masters', 'master_image');
        }

        if ($request->hasFile('sub_images')) {
            foreach ($request->file('sub_images') as $subImage) {
                if ($subImage) {
                    $path = $subImage->store('item_masters/gallery', 'public');
                    $itemMaster->mediaFiles()->create([
                        'disk' => 'public',
                        'path' => $path,
                        'file_name' => $subImage->getClientOriginalName(),
                        'mime_type' => $subImage->getClientMimeType(),
                        'size' => $subImage->getSize(),
                        'collection' => 'sub_images',
                    ]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Item Master updated successfully.',
            'redirect' => route('productmanagement.item_master'),
            'id' => $itemMaster->id,
        ]);
    }

    /**
     * Soft delete the specified resource.
     */
    public function destroy($id): JsonResponse
    {
        $itemMaster = ItemMaster::findOrFail($id);
        $itemMaster->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item Master deleted successfully.',
        ]);
    }

    /**
     * Delete an existing media file attached to item master.
     */
    public function deleteMedia($id, $mediaId): JsonResponse
    {
        $itemMaster = ItemMaster::findOrFail($id);
        $media = $itemMaster->mediaFiles()->where('id', $mediaId)->firstOrFail();

        $disk = $media->disk ?: 'public';
        if ($media->path && Storage::disk($disk)->exists($media->path)) {
            Storage::disk($disk)->delete($media->path);
        }

        $media->delete();

        return response()->json([
            'success' => true,
            'message' => 'Image removed successfully.',
        ]);
    }

    /**
     * Toggle the featured status of an item master.
     */
    public function toggleFeatured(Request $request, $id): JsonResponse
    {
        $itemMaster = ItemMaster::findOrFail($id);
        $itemMaster->featured_product = $request->boolean('featured_product');
        $itemMaster->save();

        return response()->json([
            'success' => true,
            'message' => 'Featured product status updated successfully.',
            'featured_product' => (bool) $itemMaster->featured_product,
        ]);
    }

    /**
     * Map request input to ItemMaster model attributes.
     */
    private function mapPayload(Request $request): array
    {
        $offerEnabled = $request->boolean('offer_product_status');

        $sizeInput = $request->input('size');
        if (is_string($sizeInput)) {
            $decoded = json_decode($sizeInput, true);
            $sizeInput = is_array($decoded) ? $decoded : explode(',', $sizeInput);
        }
        $sizeIds = ! empty($sizeInput)
            ? array_values(array_filter(array_map('intval', (array) $sizeInput)))
            : null;

        $colorsInput = $request->input('colors', $request->input('color'));
        if (is_string($colorsInput)) {
            $decoded = json_decode($colorsInput, true);
            $colorsInput = is_array($decoded) ? $decoded : explode(',', $colorsInput);
        }
        $colorIds = ! empty($colorsInput)
            ? array_values(array_filter(array_map('intval', (array) $colorsInput)))
            : null;

        return [
            'sku' => $request->input('sku'),
            'item_code' => $request->input('itemcodeId', $request->input('item_code')),
            'item_ref_code' => $request->input('item_ref_code'),
            'name_en' => $request->input('itemName_en', $request->input('name_en')),
            'name_ar' => $request->input('itemName_ar', $request->input('name_ar')),
            'category_id' => $request->filled('category_id') ? $request->input('category_id') : null,
            'sub_category_id' => $request->filled('sub_category_id') ? $request->input('sub_category_id') : null,
            'child_category_id' => $request->filled('child_category_id') ? $request->input('child_category_id') : null,
            'brand_id' => $request->filled('brand_id') ? $request->input('brand_id') : ($request->filled('brand') ? $request->input('brand') : null),
            'size' => $sizeIds,
            'colors' => $colorIds,
            'cost_price' => $request->filled('cost_price') ? $request->input('cost_price') : null,
            'selling_price' => $request->filled('selling_price') ? $request->input('selling_price') : null,
            'offer_price' => $offerEnabled && $request->filled('offer_price') ? $request->input('offer_price') : null,
            'min_retail_price' => $request->filled('itemMinRetailPrice') ? $request->input('itemMinRetailPrice') : ($request->filled('min_retail_price') ? $request->input('min_retail_price') : null),
            'profit_level' => $request->input('itemProfitLevel', $request->input('profit_level')),
            'min_qty' => $request->filled('itemMinimunQty') ? (int) $request->input('itemMinimunQty') : ($request->filled('itenMinimunQty') ? (int) $request->input('itenMinimunQty') : null),
            'reorder_qty' => $request->filled('itemReorderQty') ? (int) $request->input('itemReorderQty') : null,
            'max_qty' => $request->filled('itemMaximunQty') ? (int) $request->input('itemMaximunQty') : null,
            'description_en' => $request->input('itemDescription', $request->input('description_en')),
            'description_ar' => $request->input('itemDescriptionAr', $request->input('description_ar')),
            'note' => $request->input('itemNote', $request->input('note')),
            'tests' => $request->input('itemTests', $request->input('tests')),
            'sample' => $request->input('itemSample', $request->input('sample')),
            'results' => $request->input('itemResults', $request->input('results')),
            'offer_product_status' => $offerEnabled,
            'best_selling_status' => $request->boolean('best_selling_status'),
            'featured_product' => $request->boolean('featured_product'),
            'new_arrival_product' => $request->boolean('new_arrival_product') ? 1 : 0,
            'trending_product' => $request->boolean('trending_product') ? 1 : 0,
            'top_selling_product' => $request->boolean('top_selling_product') ? 1 : 0,
            'offer_start_date' => $offerEnabled && $request->filled('value_from_start_date') ? $request->input('value_from_start_date') : ($offerEnabled && $request->filled('offer_start_date') ? $request->input('offer_start_date') : null),
            'offer_end_date' => $offerEnabled && $request->filled('value_from_end_date') ? $request->input('value_from_end_date') : ($offerEnabled && $request->filled('offer_end_date') ? $request->input('offer_end_date') : null),
            'weight' => $request->filled('weight') ? $request->input('weight') : null,
            'length' => $request->filled('length') ? $request->input('length') : null,
            'width' => $request->filled('width') ? $request->input('width') : null,
            'height' => $request->filled('height') ? $request->input('height') : null,
            'is_return_eligible' => $request->boolean('is_return_eligible'),
            'return_period_days' => $request->filled('return_period_days') ? (int) $request->input('return_period_days') : null,
            'is_exchange_available' => $request->boolean('is_exchange_available'),
            'is_free_shipping' => $request->boolean('is_free_shipping'),
            'seo_title' => $request->input('seo_title'),
            'meta_description' => $request->input('meta_description'),
            'slug' => $request->filled('slug')
                ? Str::slug($request->input('slug'))
                : ($request->filled('itemName_en') || $request->filled('name_en') ? Str::slug($request->input('itemName_en', $request->input('name_en'))) : null),
            'search_keywords' => $request->input('search_keywords'),
        ];
    }

    /**
     * Build the thumbnail image preview.
     */
    private function imagePreview(?string $imageUrl, ?string $name): string
    {
        if (! $imageUrl) {
            return '<span class="text-muted">-</span>';
        }

        return '<img src="'.e($imageUrl).'" alt="'.e($name ?? '').'" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">';
    }

    /**
     * Build the action dropdown buttons.
     */
    private function actionButtons(int $id, ?string $name): string
    {
        $safeName = e($name ?? 'this item');
        $editUrl = route('productmanagement.item_master.edit', $id);

        return '
            <div class="dropdown table-action-dropdown d-inline-block">
                <button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false" title="Actions">
                    <i class="ti ti-dots-vertical fs-5"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end m-0 shadow-sm border">
                    <a href="'.$editUrl.'" class="dropdown-item d-flex align-items-center py-2">
                        <i class="ti ti-pencil me-2 text-primary fs-5"></i>
                        <span>Edit</span>
                    </a>
                    <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center py-2 text-danger delete-itemmaster-btn" data-id="'.$id.'" data-name="'.$safeName.'">
                        <i class="ti ti-trash me-2 text-danger fs-5"></i>
                        <span>Delete</span>
                    </a>
                </div>
            </div>
        ';
    }

    /**
     * Synchronize item variants from request input.
     */
    private function syncVariants(ItemMaster $itemMaster, Request $request): void
    {
        $variantsInput = $request->input('variants');
        if (is_string($variantsInput)) {
            $variantsInput = json_decode($variantsInput, true) ?: [];
        }

        $itemMaster->variants()->delete();

        $offerEnabled = $request->boolean('offer_product_status');
        $minVariantOfferPrice = null;

        if (is_array($variantsInput) && ! empty($variantsInput)) {
            foreach ($variantsInput as $v) {
                if (! is_array($v)) {
                    continue;
                }

                $sizeId = ! empty($v['size_id']) ? (int) $v['size_id'] : null;
                $colorId = ! empty($v['color_id']) ? (int) $v['color_id'] : null;
                $sku = ! empty($v['sku']) ? trim((string) $v['sku']) : null;

                if (! $sizeId && ! $colorId && ! $sku) {
                    continue;
                }

                $costPrice = isset($v['cost_price']) && $v['cost_price'] !== '' && is_numeric($v['cost_price'])
                    ? (float) $v['cost_price']
                    : $itemMaster->cost_price;

                $sellingPrice = isset($v['selling_price']) && $v['selling_price'] !== '' && is_numeric($v['selling_price'])
                    ? (float) $v['selling_price']
                    : $itemMaster->selling_price;

                $minRetailPrice = isset($v['min_retail_price']) && $v['min_retail_price'] !== '' && is_numeric($v['min_retail_price'])
                    ? (float) $v['min_retail_price']
                    : null;

                $offerPrice = ($offerEnabled && isset($v['offer_price']) && $v['offer_price'] !== '' && is_numeric($v['offer_price']))
                    ? (float) $v['offer_price']
                    : null;

                if ($offerPrice !== null && ($minVariantOfferPrice === null || $offerPrice < $minVariantOfferPrice)) {
                    $minVariantOfferPrice = $offerPrice;
                }

                $barcode = ! empty($v['barcode']) ? trim((string) $v['barcode']) : null;
                $status = isset($v['status']) && ($v['status'] === '0' || $v['status'] === 0 || $v['status'] === false) ? 0 : 1;

                $itemMaster->variants()->create([
                    'size_id' => $sizeId,
                    'color_id' => $colorId,
                    'sku' => $sku,
                    'cost_price' => $costPrice,
                    'selling_price' => $sellingPrice,
                    'min_retail_price' => $minRetailPrice,
                    'offer_price' => $offerPrice,
                    'barcode' => $barcode,
                    'status' => $status,
                ]);
            }
        }

        if (! $request->filled('offer_price')) {
            $itemMaster->update([
                'offer_price' => $offerEnabled ? $minVariantOfferPrice : null,
            ]);
        }
    }

    /**
     * Synchronize color-wise product images (1 Cover Image + up to 10 Sub Images per color).
     */
    private function syncColorImages(ItemMaster $itemMaster, Request $request): void
    {
        $coverImages = $request->file('color_cover_images');
        $subImages = $request->file('color_sub_images');
        $legacyColorImages = $request->file('color_images');
        $primaryColors = $request->input('color_primary', []);

        // 1. Handle per-color Cover Image (maximum 1 per color)
        if (is_array($coverImages)) {
            foreach ($coverImages as $colorId => $file) {
                if (is_array($file)) {
                    $file = reset($file);
                }
                if (! $file) {
                    continue;
                }

                // Remove any existing cover image for this color before saving the new cover
                $existingCovers = $itemMaster->colorImages()
                    ->where('color_id', (int) $colorId)
                    ->where('is_primary', true)
                    ->get();

                foreach ($existingCovers as $oldCover) {
                    if ($oldCover->image_path && Storage::disk('public')->exists($oldCover->image_path)) {
                        Storage::disk('public')->delete($oldCover->image_path);
                    }
                    $oldCover->delete();
                }

                $path = $file->store('item_masters/colors/'.$colorId.'/cover', 'public');

                $itemMaster->colorImages()->create([
                    'color_id' => (int) $colorId,
                    'image_path' => $path,
                    'file_name' => $file->getClientOriginalName(),
                    'is_primary' => true,
                    'sort_order' => 0,
                ]);
            }
        }

        // 2. Handle per-color Sub Images (requires cover image, maximum 10 sub images per color)
        if (is_array($subImages)) {
            foreach ($subImages as $colorId => $files) {
                if (! is_array($files)) {
                    $files = [$files];
                }

                $hasCover = $itemMaster->colorImages()
                    ->where('color_id', (int) $colorId)
                    ->where('is_primary', true)
                    ->exists();

                if (! $hasCover) {
                    continue;
                }

                $existingSubCount = $itemMaster->colorImages()
                    ->where('color_id', (int) $colorId)
                    ->where('is_primary', false)
                    ->count();

                $remainingSlots = max(0, 10 - $existingSubCount);
                if ($remainingSlots <= 0) {
                    continue;
                }

                $sortOrder = (int) $itemMaster->colorImages()
                    ->where('color_id', (int) $colorId)
                    ->where('is_primary', false)
                    ->max('sort_order') + 1;

                $added = 0;
                foreach ($files as $file) {
                    if (! $file || $added >= $remainingSlots) {
                        continue;
                    }

                    $path = $file->store('item_masters/colors/'.$colorId.'/sub', 'public');

                    $itemMaster->colorImages()->create([
                        'color_id' => (int) $colorId,
                        'image_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                        'is_primary' => false,
                        'sort_order' => $sortOrder++,
                    ]);

                    $added++;
                }
            }
        }

        // 3. Legacy fallback if color_images[{colorId}][] is used directly
        if (is_array($legacyColorImages)) {
            foreach ($legacyColorImages as $colorId => $files) {
                if (! is_array($files)) {
                    $files = [$files];
                }

                $existingPrimaryCount = $itemMaster->colorImages()
                    ->where('color_id', $colorId)
                    ->where('is_primary', true)
                    ->count();

                $existingSubCount = $itemMaster->colorImages()
                    ->where('color_id', $colorId)
                    ->where('is_primary', false)
                    ->count();

                $sortOrder = (int) $itemMaster->colorImages()
                    ->where('color_id', $colorId)
                    ->max('sort_order') + 1;

                foreach ($files as $index => $file) {
                    if (! $file) {
                        continue;
                    }

                    $isPrimary = ($existingPrimaryCount === 0 && $index === 0);
                    if (! $isPrimary && $existingSubCount >= 10) {
                        continue;
                    }

                    $path = $file->store('item_masters/colors/'.$colorId, 'public');

                    $itemMaster->colorImages()->create([
                        'color_id' => (int) $colorId,
                        'image_path' => $path,
                        'file_name' => $file->getClientOriginalName(),
                        'is_primary' => $isPrimary,
                        'sort_order' => $isPrimary ? 0 : $sortOrder++,
                    ]);

                    if ($isPrimary) {
                        $existingPrimaryCount++;
                    } else {
                        $existingSubCount++;
                    }
                }
            }
        }

        if (! empty($primaryColors) && is_array($primaryColors)) {
            foreach ($primaryColors as $colorId => $imageId) {
                if ($imageId) {
                    $itemMaster->colorImages()->where('color_id', $colorId)->update(['is_primary' => false]);
                    $itemMaster->colorImages()->where('id', $imageId)->update(['is_primary' => true]);
                }
            }
        }
    }

    /**
     * Synchronize dynamic product attributes.
     */
    private function syncAttributes(ItemMaster $itemMaster, Request $request): void
    {
        $attributes = $request->input('attributes');
        if (! is_array($attributes)) {
            return;
        }

        $itemMaster->attributeValues()->delete();

        foreach ($attributes as $attributeId => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            if (is_array($value)) {
                $value = implode(', ', array_filter($value));
            }

            $itemMaster->attributeValues()->create([
                'attribute_id' => (int) $attributeId,
                'attribute_value' => (string) $value,
            ]);
        }
    }

    /**
     * Delete a color-wise product image.
     */
    public function deleteColorImage($id, $imageId): JsonResponse
    {
        $itemMaster = ItemMaster::findOrFail($id);
        $image = $itemMaster->colorImages()->where('id', $imageId)->firstOrFail();

        if ($image->image_path && Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        return response()->json([
            'success' => true,
            'message' => 'Color image removed successfully.',
        ]);
    }

    /**
     * Set an image as primary for a color.
     */
    public function setPrimaryColorImage($id, $imageId): JsonResponse
    {
        $itemMaster = ItemMaster::findOrFail($id);
        $image = $itemMaster->colorImages()->where('id', $imageId)->firstOrFail();

        $itemMaster->colorImages()
            ->where('color_id', $image->color_id)
            ->update(['is_primary' => false]);

        $image->is_primary = true;
        $image->save();

        return response()->json([
            'success' => true,
            'message' => 'Primary image updated successfully.',
        ]);
    }

    /**
     * Get dynamic attributes for a category.
     */
    public function getAttributesByCategory($categoryId): JsonResponse
    {
        $category = Category::find($categoryId);
        $categoryName = strtolower($category?->name_en ?? '');

        $categoryType = 'all';
        if (str_contains($categoryName, 'shoe') || str_contains($categoryName, 'footwear')) {
            $categoryType = 'footwear';
        } elseif (str_contains($categoryName, 'accessor')) {
            $categoryType = 'accessories';
        } elseif (
            str_contains($categoryName, 'men') ||
            str_contains($categoryName, 'women') ||
            str_contains($categoryName, 'kid') ||
            str_contains($categoryName, 'cloth')
        ) {
            $categoryType = 'clothing';
        }

        $attributes = ProductAttribute::query()
            ->where('status', 1)
            ->where(function ($query) use ($categoryType) {
                $query->where('category_type', $categoryType)
                    ->orWhere('category_type', 'all');
            })
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'success' => true,
            'category_type' => $categoryType,
            'data' => $attributes,
        ]);
    }
}
