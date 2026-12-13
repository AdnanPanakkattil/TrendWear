<?php

namespace Modules\ProductManagement\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Modules\ProductManagement\Http\Requests\ChildCategoryRequest;
use Modules\ProductManagement\Models\Category;
use Modules\ProductManagement\Models\ChildCategory;
use Yajra\DataTables\Facades\DataTables;

class ChildCategoriesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $categories = Category::query()
            ->orderBy('name_en')
            ->get(['id', 'name_en']);

        return view('productmanagement::child_categories', compact('categories'));
    }

    /**
     * DataTable data source for child categories.
     */
    public function data(): JsonResponse
    {
        $query = ChildCategory::query()
            ->with([
                'category:id,name_en',
                'subCategory:id,name_en',
            ])
            ->select(['id', 'category_id', 'sub_category_id', 'name_en', 'name_ar', 'created_at']);

        return DataTables::eloquent($query)
            ->addColumn('category_name', function (ChildCategory $childCategory): string {
                return e($childCategory->category?->name_en ?? '-');
            })
            ->addColumn('sub_category_name', function (ChildCategory $childCategory): string {
                return e($childCategory->subCategory?->name_en ?? '-');
            })
            ->addColumn('actions', function (ChildCategory $childCategory): string {
                return $this->actionButtons($childCategory->id, $childCategory->name_en);
            })
            ->rawColumns(['actions'])
            ->toJson();
    }

    /**
     * Get child categories by sub category id.
     */
    public function getBySubCategory(int $subCategoryId): JsonResponse
    {
        $childCategories = ChildCategory::query()
            ->where('sub_category_id', $subCategoryId)
            ->orderBy('name_en')
            ->get(['id', 'category_id', 'sub_category_id', 'name_en', 'name_ar']);

        return response()->json([
            'success' => true,
            'data' => $childCategories,
        ]);
    }

    /**
     * Store a newly created child category in storage.
     */
    public function store(ChildCategoryRequest $request): JsonResponse
    {
        $childCategory = ChildCategory::create($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Child category created successfully.',
            'id' => $childCategory->id,
            'data' => [
                'id' => $childCategory->id,
                'category_id' => $childCategory->category_id,
                'sub_category_id' => $childCategory->sub_category_id,
                'name_en' => $childCategory->name_en,
                'name_ar' => $childCategory->name_ar,
            ],
        ], 201);
    }

    /**
     * Get the specified child category as JSON for editing.
     */
    public function edit(int $id): JsonResponse
    {
        $childCategory = ChildCategory::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $childCategory->id,
                'category_id' => $childCategory->category_id,
                'sub_category_id' => $childCategory->sub_category_id,
                'name_en' => $childCategory->name_en,
                'name_ar' => $childCategory->name_ar,
            ],
        ]);
    }

    /**
     * Update the specified child category in storage.
     */
    public function update(ChildCategoryRequest $request, int $id): JsonResponse
    {
        $childCategory = ChildCategory::findOrFail($id);
        $childCategory->update($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Child category updated successfully.',
            'id' => $childCategory->id,
        ]);
    }

    /**
     * Soft delete the specified child category.
     */
    public function destroy(int $id): JsonResponse
    {
        $childCategory = ChildCategory::findOrFail($id);
        $childCategory->delete();

        return response()->json([
            'success' => true,
            'message' => 'Child category deleted successfully.',
        ]);
    }

    /**
     * Build the child category action buttons column.
     */
    private function actionButtons(int $id, ?string $name): string
    {
        $safeName = e($name ?? 'this child category');

        return '
            <div class="dropdown table-action-dropdown d-inline-block">
                <button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false" title="Actions">
                    <i class="ti ti-dots-vertical fs-5"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end m-0 shadow-sm border">
                    <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center py-2 edit-childcategory-btn" data-id="'.$id.'">
                        <i class="ti ti-pencil me-2 text-primary fs-5"></i>
                        <span>Edit</span>
                    </a>
                    <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center py-2 text-danger delete-childcategory-btn" data-id="'.$id.'" data-name="'.$safeName.'">
                        <i class="ti ti-trash me-2 text-danger fs-5"></i>
                        <span>Delete</span>
                    </a>
                </div>
            </div>
        ';
    }
}
