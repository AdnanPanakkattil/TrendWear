@extends('backend.layouts.backendLayout')
@section('content')

<style>
    .carousel-modal-content {
        border: none;
        border-radius: 14px;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.16);
    }

    .carousel-modal-header {
        background-color: #fff;
        padding: 1.1rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
    }

    .carousel-modal-header .modal-title {
        color: #1e293b;
        font-weight: 600;
    }

    .carousel-field-row {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        margin-bottom: 1.1rem;
    }

    .carousel-field-icon {
        color: #64748b;
        font-size: 1.15rem;
        line-height: 1.4;
        margin-top: 1px;
        flex-shrink: 0;
        width: 22px;
        text-align: center;
    }

    .carousel-field-body {
        flex: 1;
        min-width: 0;
    }

    .carousel-field-body .form-label {
        font-weight: 600;
        font-size: 0.875rem;
        color: #1e293b;
        margin-bottom: 0.4rem;
    }

    .carousel-field-body .form-control {
        border-radius: 8px;
        border-color: #cbd5e1;
        padding: 0.55rem 0.85rem;
        font-size: 0.9rem;
    }

    .carousel-field-body .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    .carousel-dropzone {
        border: 1.5px dashed #cbd5e1;
        border-radius: 12px;
        background-color: #f8fafc;
        padding: 1.5rem 1rem;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .carousel-dropzone:hover,
    .carousel-dropzone.is-dragover {
        border-color: #5b46f6;
        background-color: #f5f3ff;
    }

    .carousel-dropzone-icon {
        font-size: 2rem;
        color: #5b46f6;
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .carousel-dropzone-title {
        font-weight: 600;
        font-size: 0.95rem;
        color: #0f172a;
        margin-bottom: 0.25rem;
    }

    .carousel-dropzone-hint {
        font-size: 0.78rem;
        color: #64748b;
        margin-bottom: 0.9rem;
    }

    .carousel-browse-btn {
        background-color: #fff;
        color: #5b46f6;
        border: 1px solid #6366f1;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 0.42rem 0.95rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .carousel-browse-btn:hover {
        background-color: #eef2ff;
        color: #4338ca;
    }

    .carousel-modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 0.65rem;
        padding-top: 0.75rem;
    }

    .carousel-save-btn {
        background-color: #5b46f6;
        border-color: #5b46f6;
        color: #fff;
        border-radius: 8px;
        font-weight: 600;
        padding: 0.5rem 1.15rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .carousel-save-btn:hover {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: #fff;
    }
</style>

<div class="mt-5">
    <div class="col-12">

        <div class="divhead d-flex justify-content-between align-items-center mb-4">
            <div class="d-flex align-items-center gap-2">
                <h5 class="mb-0">Carousel Lists</h5>
            </div>
            <div id="add_new_carousel_div">
                <button type="button"
                    id="addCarouselBtn"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#carouselModal"
                    aria-controls="carouselModal"
                    title="Add Carousel">
                    <i class="ti ti-plus me-1"></i>
                    Add Carousel
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-datatable table-responsive pt-3">
                <table class="dt-advanced-search table item-master-table" id="Carousels_table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Heading</th>
                            <th>Subheading</th>
                            <th>Shop Now URL</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Heading</th>
                            <th>Subheading</th>
                            <th>Shop Now URL</th>
                            <th>Image</th>
                            <th>Actions</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="carouselModal" tabindex="-1" aria-labelledby="carouselModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content carousel-modal-content">
            <div class="modal-header carousel-modal-header">
                <h5 id="carouselModalLabel" class="modal-title">Add Carousel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="carousel_form" class="pt-0" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="carousel_id" name="id">

                    <div class="carousel-field-row">
                        <i class="ti ti-tag carousel-field-icon" aria-hidden="true"></i>
                        <div class="carousel-field-body">
                            <label class="form-label" for="title">Title <span class="text-danger">*</span></label>
                            <input type="text" id="title" name="title" class="form-control" placeholder="Enter title">
                            <span class="text-danger error-text title_error small"></span>
                        </div>
                    </div>

                    <div class="carousel-field-row">
                        <i class="ti ti-heading carousel-field-icon" aria-hidden="true"></i>
                        <div class="carousel-field-body">
                            <label class="form-label" for="heading">Heading <span class="text-danger">*</span></label>
                            <input type="text" id="heading" name="heading" class="form-control" placeholder="Enter heading">
                            <span class="text-danger error-text heading_error small"></span>
                        </div>
                    </div>

                    <div class="carousel-field-row">
                        <i class="ti ti-align-left carousel-field-icon" aria-hidden="true"></i>
                        <div class="carousel-field-body">
                            <label class="form-label" for="subheading">Subheading</label>
                            <input type="text" id="subheading" name="subheading" class="form-control" placeholder="Enter subheading">
                            <span class="text-danger error-text subheading_error small"></span>
                        </div>
                    </div>

                    <div class="carousel-field-row">
                        <i class="ti ti-link carousel-field-icon" aria-hidden="true"></i>
                        <div class="carousel-field-body">
                            <label class="form-label" for="shop_now_url">Shop Now URL</label>
                            <input type="text" id="shop_now_url" name="shop_now_url" class="form-control" placeholder="https://example.com/shop or #collection">
                            <span class="text-danger error-text shop_now_url_error small"></span>
                        </div>
                    </div>

                    <div class="carousel-field-row">
                        <i class="ti ti-photo carousel-field-icon" aria-hidden="true"></i>
                        <div class="carousel-field-body">
                            <label class="form-label" for="image">Image <span class="text-danger">*</span></label>
                            <input type="file" id="image" name="image" class="d-none" accept="image/jpeg,image/png,image/webp">

                            <div id="carousel_dropzone" class="carousel-dropzone" role="button" tabindex="0" aria-label="Choose an image or drag and drop">
                                <div class="carousel-dropzone-icon">
                                    <i class="ti ti-cloud-upload" aria-hidden="true"></i>
                                </div>
                                <div class="carousel-dropzone-title">Choose an image or drag &amp; drop</div>
                                <div class="carousel-dropzone-hint">JPG, PNG, WebP • Max size: 5 MB • Recommended: 1920 × 800 px</div>
                                <button type="button" id="carouselBrowseBtn" class="carousel-browse-btn">
                                    <i class="ti ti-photo-plus" aria-hidden="true"></i>
                                    <span>Browse File</span>
                                </button>
                            </div>

                            <span class="text-danger error-text image_error small d-block mt-1"></span>
                            <div id="carousel_image_preview" class="mt-3"></div>
                        </div>
                    </div>

                    <div class="carousel-modal-footer">
                        <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="saveCarouselButton" class="btn carousel-save-btn">
                            <i class="ti ti-device-floppy" aria-hidden="true"></i>
                            <span>Save</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('assets/backend-page-js/Marketing/carousel.js') }}?v={{ filemtime(public_path('assets/backend-page-js/Marketing/carousel.js')) }}"></script>
@endpush
