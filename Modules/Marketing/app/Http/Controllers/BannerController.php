<?php

namespace Modules\Marketing\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Modules\Marketing\Http\Requests\BannerRequest;
use Modules\Marketing\Models\Banner;
use Yajra\DataTables\Facades\DataTables;

class BannerController extends Controller
{
    /**
     * Display the banner settings page.
     */
    public function index(): View
    {
        $activeBannerCount = Banner::query()
            ->where('is_delete', 0)
            ->count();

        return view('marketing::banner', [
            'activeBannerCount' => $activeBannerCount,
            'maxBanners' => Banner::MAX_BANNERS,
        ]);
    }

    /**
     * DataTable data source for banners.
     */
    public function data(): JsonResponse
    {
        $activeBannerCount = Banner::query()
            ->where('is_delete', 0)
            ->count();

        $query = Banner::query()
            ->with('mediaFile:id,mediable_type,mediable_id,disk,path')
            ->select(['id', 'text_en', 'text_ar', 'is_delete', 'created_at'])
            ->where('is_delete', 0);

        return DataTables::eloquent($query)
            ->addColumn('image_preview', function (Banner $banner): string {
                return $this->imagePreview($banner->mediaFile?->url, $banner->text_en);
            })
            ->addColumn('actions', function (Banner $banner): string {
                return $this->actionButtons($banner->id, $banner->text_en);
            })
            ->with([
                'activeBannerCount' => $activeBannerCount,
                'maxBanners' => Banner::MAX_BANNERS,
            ])
            ->rawColumns(['image_preview', 'actions'])
            ->toJson();
    }

    /**
     * Store a newly created banner in storage.
     */
    public function store(BannerRequest $request): JsonResponse
    {
        $validated = Arr::except($request->validated(), ['image']);

        $banner = DB::transaction(function () use ($validated): ?Banner {
            $activeCount = Banner::query()
                ->where('is_delete', 0)
                ->lockForUpdate()
                ->count();

            if ($activeCount >= Banner::MAX_BANNERS) {
                return null;
            }

            return Banner::create($validated);
        });

        if ($banner === null) {
            return response()->json([
                'success' => false,
                'message' => 'Maximum '.Banner::MAX_BANNERS.' banners can be stored.',
            ], 422);
        }

        if ($request->hasFile('image')) {
            $banner->syncMediaFile($request->file('image'), 'banners');
        }

        return response()->json([
            'success' => true,
            'message' => 'Banner created successfully.',
            'id' => $banner->id,
        ], 201);
    }

    /**
     * Get the specified banner as JSON for editing.
     */
    public function edit(int $id): JsonResponse
    {
        $banner = Banner::with('mediaFile')
            ->where('id', $id)
            ->where('is_delete', 0)
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $banner->id,
                'text_en' => $banner->text_en,
                'text_ar' => $banner->text_ar,
                'image' => $banner->mediaFile?->path,
                'is_delete' => $banner->is_delete,
                'image_url' => $banner->mediaFile?->url,
            ],
        ]);
    }

    /**
     * Update the specified banner in storage.
     */
    public function update(BannerRequest $request, int $id): JsonResponse
    {
        $banner = Banner::where('id', $id)->where('is_delete', 0)->firstOrFail();
        $validated = Arr::except($request->validated(), ['image']);

        $banner->update($validated);

        if ($request->hasFile('image')) {
            $banner->syncMediaFile($request->file('image'), 'banners');
        }

        return response()->json([
            'success' => true,
            'message' => 'Banner updated successfully.',
            'id' => $banner->id,
        ]);
    }

    /**
     * Soft delete the specified banner by setting is_delete to 1.
     */
    public function destroy(int $id): JsonResponse
    {
        $banner = Banner::where('id', $id)->where('is_delete', 0)->firstOrFail();
        $banner->update(['is_delete' => 1]);

        return response()->json([
            'success' => true,
            'message' => 'Banner deleted successfully.',
        ]);
    }

    /**
     * Build the banner image thumbnail column.
     */
    private function imagePreview(?string $imageUrl, ?string $text): string
    {
        if (! $imageUrl) {
            return '<span class="text-muted">-</span>';
        }

        return '<img src="'.e($imageUrl).'" alt="'.e($text ?? '').'" class="rounded" style="width: 64px; height: 40px; object-fit: cover;">';
    }

    /**
     * Build the banner action buttons column.
     */
    private function actionButtons(int $id, ?string $text): string
    {
        $safeText = e($text ?? 'this banner');

        return '
            <div class="dropdown table-action-dropdown d-inline-block">
                <button type="button" class="btn btn-sm btn-icon btn-text-secondary rounded-pill dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false" title="Actions">
                    <i class="ti ti-dots-vertical fs-5"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end m-0 shadow-sm border">
                    <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center py-2 edit-banner-btn" data-id="'.$id.'">
                        <i class="ti ti-pencil me-2 text-primary fs-5"></i>
                        <span>Edit</span>
                    </a>
                    <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center py-2 text-danger delete-banner-btn" data-id="'.$id.'" data-name="'.$safeText.'">
                        <i class="ti ti-trash me-2 text-danger fs-5"></i>
                        <span>Delete</span>
                    </a>
                </div>
            </div>
        ';
    }
}
