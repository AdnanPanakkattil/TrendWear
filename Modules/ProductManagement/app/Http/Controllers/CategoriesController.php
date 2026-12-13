<?php

namespace Modules\ProductManagement\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Modules\ProductManagement\Http\Requests\CategoryRequest;
use Modules\ProductManagement\Models\Category;
use Yajra\DataTables\Facades\DataTables;

class CategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('productmanagement::categories');
    }

    /**
     * DataTable data source for categories.
     */
    public function data()
    {
        $orderedIds = Category::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->pluck('id');

        $firstId = $orderedIds->first();
        $lastId = $orderedIds->last();

        $query = Category::query()
            ->with('mediaFile:id,mediable_type,mediable_id,disk,path')
            ->select(['id', 'name_en', 'name_ar', 'sort_order', 'featured_product', 'created_at']);

        return DataTables::eloquent($query)
            ->editColumn('sort_order', function (Category $category) use ($firstId, $lastId): string {
                return $this->orderControls(
                    $category->id,
                    (int) $category->sort_order,
                    $category->id === $firstId,
                    $category->id === $lastId
                );
            })
            ->addColumn('image_preview', function (Category $category): string {
                return $this->imagePreview($category->mediaFile?->url, $category->name_en);
            })
            ->addColumn('featured_switch', function (Category $category): string {
                $checked = $category->featured_product ? 'checked' : '';

                return '
                    <div class="d-flex justify-content-center align-items-center">
                        <div class="form-check form-switch m-0 p-0">
                            <input class="form-check-input featured-toggle-btn"
                                   type="checkbox"
                                   role="switch"
                                   data-id="'.$category->id.'"
                                   '.$checked.'>
                        </div>
                    </div>';
            })
            ->addColumn('actions', function (Category $category): string {
                return $this->actionButtons($category->id, $category->name_en);
            })
            ->rawColumns(['sort_order', 'image_preview', 'featured_switch', 'actions'])
            ->toJson();
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(CategoryRequest $request): JsonResponse
    {
        $validated = Arr::except($request->validated(), ['image']);
        $validated['sort_order'] = ((int) Category::max('sort_order')) + 1;

        $category = Category::create($validated);

        if ($request->hasFile('image')) {
            $category->syncMediaFile($request->file('image'), 'categories');
        }

        return response()->json([
            'success' => true,
            'message' => 'Category created successfully.',
            'id' => $category->id,
            'data' => [
                'id' => $category->id,
                'name_en' => $category->name_en,
                'name_ar' => $category->name_ar,
                'sort_order' => $category->sort_order,
            ],
        ], 201);
    }

    /**
     * Get all categories as JSON.
     */
    public function list(): JsonResponse
    {
        $categories = Category::with(['subCategories' => function ($query) {
            $query->orderBy('name_en');
        }])->orderBy('sort_order')->orderBy('id')->get(['id', 'name_en', 'name_ar', 'sort_order']);

        return response()->json([
            'success' => true,
            'data' => $categories,
        ]);
    }

    /**
     * Get the specified category as JSON for editing.
     */
    public function edit($id): JsonResponse
    {
        $category = Category::with('mediaFile')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $category->id,
                'name_en' => $category->name_en,
                'name_ar' => $category->name_ar,
                'image' => $category->mediaFile?->path,
                'image_url' => $category->mediaFile?->url,
            ],
        ]);
    }

    /**
     * Update the specified category in storage.
     */
    public function update(CategoryRequest $request, $id): JsonResponse
    {
        $category = Category::findOrFail($id);
        $validated = Arr::except($request->validated(), ['image']);

        $category->update($validated);

        if ($request->hasFile('image')) {
            $category->syncMediaFile($request->file('image'), 'categories');
        }

        return response()->json([
            'success' => true,
            'message' => 'Category updated successfully.',
            'id' => $category->id,
        ]);
    }

    /**
     * Move a category one step up or down in display order.
     */
    public function moveOrder(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'direction' => ['required', 'in:up,down'],
        ]);

        Category::findOrFail($id);

        DB::transaction(function () use ($id, $validated): void {
            $orderedIds = Category::query()
                ->orderBy('sort_order')
                ->orderBy('id')
                ->pluck('id')
                ->values()
                ->all();

            $currentIndex = array_search($id, $orderedIds, true);

            if ($currentIndex === false) {
                return;
            }

            $targetIndex = $validated['direction'] === 'up'
                ? $currentIndex - 1
                : $currentIndex + 1;

            if ($targetIndex < 0 || $targetIndex >= count($orderedIds)) {
                return;
            }

            [$orderedIds[$currentIndex], $orderedIds[$targetIndex]] = [
                $orderedIds[$targetIndex],
                $orderedIds[$currentIndex],
            ];

            foreach ($orderedIds as $index => $categoryId) {
                Category::where('id', $categoryId)->update([
                    'sort_order' => $index + 1,
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Category order updated successfully.',
        ]);
    }

    /**
     * Toggle the featured product status of a category.
     */
    public function toggleFeatured(Request $request, int $id): JsonResponse
    {
        $category = Category::findOrFail($id);
        $category->featured_product = $request->boolean('featured_product');
        $category->save();

        return response()->json([
            'success' => true,
            'message' => 'Featured product status updated successfully.',
            'featured_product' => (bool) $category->featured_product,
        ]);
    }

    /**
     * Soft delete the specified category.
     */
    public function destroy($id): JsonResponse
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully.',
        ]);
    }

    /**
     * Build the centered Order column with left Up arrow and right Down arrow.
     */
    private function orderControls(int $id, int $sortOrder, bool $isFirst, bool $isLast): string
    {
        $upDisabled = $isFirst ? ' disabled' : '';
        $downDisabled = $isLast ? ' disabled' : '';

        return '<div class="d-inline-flex align-items-center justify-content-center gap-2 category-order-controls">'
            .'<button type="button" class="btn btn-sm btn-icon btn-label-primary rounded-pill move-category-order-btn" data-id="'.$id.'" data-direction="up" title="Move Up"'.$upDisabled.'>'
            .'<i class="ti ti-arrow-up"></i>'
            .'</button>'
            .'<span class="fw-semibold category-order-num">'.$sortOrder.'</span>'
            .'<button type="button" class="btn btn-sm btn-icon btn-label-primary rounded-pill move-category-order-btn" data-id="'.$id.'" data-direction="down" title="Move Down"'.$downDisabled.'>'
            .'<i class="ti ti-arrow-down"></i>'
            .'</button>'
            .'</div>';
    }

    /**
     * Build the category image thumbnail column.
     */
    private function imagePreview(?string $imageUrl, ?string $name): string
    {
        if (! $imageUrl) {
            return '<span class="text-muted">-</span>';
        }

        return '<img src="'.e($imageUrl).'" alt="'.e($name ?? '').'" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">';
    }

    /**
     * Build the category action buttons column.
     */
    private function actionButtons(int $id, ?string $name): string
    {
        $safeName = e($name ?? 'this category');

        return '
            <div class="dropdown table-action-dropdown d-inline-block">
                <button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false" title="Actions">
                    <i class="ti ti-dots-vertical fs-5"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end m-0 shadow-sm border">
                    <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center py-2 edit-category-btn" data-id="'.$id.'">
                        <i class="ti ti-pencil me-2 text-primary fs-5"></i>
                        <span>Edit</span>
                    </a>
                    <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center py-2 text-danger delete-category-btn" data-id="'.$id.'" data-name="'.$safeName.'">
                        <i class="ti ti-trash me-2 text-danger fs-5"></i>
                        <span>Delete</span>
                    </a>
                </div>
            </div>
        ';
    }
}
