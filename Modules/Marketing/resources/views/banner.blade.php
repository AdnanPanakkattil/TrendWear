@extends('backend.layouts.backendLayout')
@section('content')

<div class="mt-5">
    <div class="col-12">

        <div class="divhead d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center gap-2">
                <h5 class="mb-0">Banner Lists</h5>
                <span id="bannerCountBadge"
                      class="badge {{ $activeBannerCount >= $maxBanners ? 'bg-label-warning' : 'bg-label-primary' }}">
                    {{ $activeBannerCount }} / {{ $maxBanners }}
                </span>
            </div>
            <div id="add_new_banner_div">
                <button type="button"
                    id="addBannerBtn"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#bannerModal"
                    data-active-count="{{ $activeBannerCount }}"
                    data-max-banners="{{ $maxBanners }}"
                    aria-controls="bannerModal"
                    @disabled($activeBannerCount >= $maxBanners)
                    title="{{ $activeBannerCount >= $maxBanners ? 'Maximum '.$maxBanners.' banners allowed. Delete a banner to add a new one.' : 'Add Banner' }}">
                    <i class="ti ti-plus me-1"></i>
                    Add Banner
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-datatable table-responsive pt-3">
                <table class="dt-advanced-search table item-master-table" id="Banners_table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Text EN</th>
                            <th>Text AR</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>ID</th>
                            <th>Text EN</th>
                            <th>Text AR</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="bannerModal" tabindex="-1" aria-labelledby="bannerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="bannerModalLabel" class="modal-title">Add Banner</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="banner_form" class="pt-0" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="banner_id" name="id">

                    <div class="mb-3">
                        <label class="form-label" for="text_en">Text English</label>
                        <input type="text" id="text_en" name="text_en" class="form-control" placeholder="Text English">
                        <span class="text-danger error-text text_en_error"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="text_ar">Text Arabic</label>
                        <input type="text" id="text_ar" name="text_ar" class="form-control" placeholder="Text Arabic" dir="rtl">
                        <span class="text-danger error-text text_ar_error"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="image">Image</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/*">
                        <span class="text-danger error-text image_error"></span>
                        <div id="banner_image_preview" class="mt-3"></div>
                    </div>

                    <button type="submit" id="saveBannerButton" class="btn btn-primary me-2">Save</button>
                    <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('assets/backend-page-js/Marketing/banner.js') }}?v={{ filemtime(public_path('assets/backend-page-js/Marketing/banner.js')) }}"></script>
@endpush
