<?php

namespace Modules\Marketing\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;
use Modules\Marketing\Http\Requests\CarouselRequest;
use Modules\Marketing\Models\Carousel;
use Yajra\DataTables\Facades\DataTables;

class CarouselController extends Controller
{
    /**
     * Display the carousel settings page.
     */
    public function index(): View
    {
        return view('marketing::carousel');
    }

    /**
     * DataTable data source for carousels.
     */
    public function data(): JsonResponse
    {
        $query = Carousel::query()
            ->with('mediaFile:id,mediable_type,mediable_id,disk,path')
            ->select(['id', 'title', 'heading', 'subheading', 'shop_now_url', 'is_delete', 'created_at'])
            ->where('is_delete', 0);

        return DataTables::eloquent($query)
            ->editColumn('subheading', function (Carousel $carousel): string {
                return $carousel->subheading ? e($carousel->subheading) : '<span class="text-muted">-</span>';
            })
            ->editColumn('shop_now_url', function (Carousel $carousel): string {
                if (! $carousel->shop_now_url) {
                    return '<span class="text-muted">-</span>';
                }

                $url = e($carousel->shop_now_url);

                return '<a href="'.$url.'" target="_blank" rel="noopener noreferrer" class="text-truncate d-inline-block" style="max-width: 200px;">'.$url.'</a>';
            })
            ->addColumn('image_preview', function (Carousel $carousel): string {
                return $this->imagePreview($carousel->mediaFile?->url, $carousel->title);
            })
            ->addColumn('actions', function (Carousel $carousel): string {
                return $this->actionButtons($carousel->id, $carousel->title);
            })
            ->rawColumns(['subheading', 'shop_now_url', 'image_preview', 'actions'])
            ->toJson();
    }

    /**
     * Store a newly created carousel in storage.
     */
    public function store(CarouselRequest $request): JsonResponse
    {
        $validated = Arr::except($request->validated(), ['image']);

        $carousel = Carousel::create($validated);

        if ($request->hasFile('image')) {
            $carousel->syncMediaFile($request->file('image'), 'carousels');
        }

        return response()->json([
            'success' => true,
            'message' => 'Carousel created successfully.',
            'id' => $carousel->id,
        ], 201);
    }

    /**
     * Get the specified carousel as JSON for editing.
     */
    public function edit(int $id): JsonResponse
    {
        $carousel = Carousel::with('mediaFile')
            ->where('id', $id)
            ->where('is_delete', 0)
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $carousel->id,
                'title' => $carousel->title,
                'heading' => $carousel->heading,
                'subheading' => $carousel->subheading,
                'shop_now_url' => $carousel->shop_now_url,
                'image' => $carousel->mediaFile?->path,
                'is_delete' => $carousel->is_delete,
                'image_url' => $carousel->mediaFile?->url,
            ],
        ]);
    }

    /**
     * Update the specified carousel in storage.
     */
    public function update(CarouselRequest $request, int $id): JsonResponse
    {
        $carousel = Carousel::where('id', $id)->where('is_delete', 0)->firstOrFail();
        $validated = Arr::except($request->validated(), ['image']);

        $carousel->update($validated);

        if ($request->hasFile('image')) {
            $carousel->syncMediaFile($request->file('image'), 'carousels');
        }

        return response()->json([
            'success' => true,
            'message' => 'Carousel updated successfully.',
            'id' => $carousel->id,
        ]);
    }

    /**
     * Soft delete the specified carousel by setting is_delete to 1.
     */
    public function destroy(int $id): JsonResponse
    {
        $carousel = Carousel::where('id', $id)->where('is_delete', 0)->firstOrFail();
        $carousel->update(['is_delete' => 1]);

        return response()->json([
            'success' => true,
            'message' => 'Carousel deleted successfully.',
        ]);
    }

    /**
     * Build the carousel image thumbnail column.
     */
    private function imagePreview(?string $imageUrl, ?string $title): string
    {
        if (! $imageUrl) {
            return '<span class="text-muted">-</span>';
        }

        return '<img src="'.e($imageUrl).'" alt="'.e($title ?? '').'" class="rounded" style="width: 64px; height: 40px; object-fit: cover;">';
    }

    /**
     * Build the carousel action buttons column.
     */
    private function actionButtons(int $id, ?string $title): string
    {
        $safeTitle = e($title ?? 'this carousel');

        return '
            <div class="dropdown table-action-dropdown d-inline-block">
                <button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false" title="Actions">
                    <i class="ti ti-dots-vertical fs-5"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end m-0 shadow-sm border">
                    <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center py-2 edit-carousel-btn" data-id="'.$id.'">
                        <i class="ti ti-pencil me-2 text-primary fs-5"></i>
                        <span>Edit</span>
                    </a>
                    <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center py-2 text-danger delete-carousel-btn" data-id="'.$id.'" data-name="'.$safeTitle.'">
                        <i class="ti ti-trash me-2 text-danger fs-5"></i>
                        <span>Delete</span>
                    </a>
                </div>
            </div>
        ';
    }
}
