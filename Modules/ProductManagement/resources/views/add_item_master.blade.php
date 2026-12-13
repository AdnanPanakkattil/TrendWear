@extends('backend.layouts.backendLayout')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/patient.css') }}">
<link rel="stylesheet" href="{{ asset('assets/page-css/add_item_master.css') }}?v={{ filemtime(public_path('assets/page-css/add_item_master.css')) }}">
@endpush

@section('content')
<div id="loader-overlay">
    <div id="loader-center">
        <div class="sk-chase sk-primary">
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
            <div class="sk-chase-dot"></div>
        </div>
    </div>
</div>
<form id="item_master" enctype="multipart/form-data">
    @csrf
    <input type="hidden" id="item_master_id" name="id" value="{{ $itemMaster->id ?? '' }}">

    <div class="mt-5">
        <div class="">
            <div class="app-ecommerce">
                <div class=" " style="zoom: 85%;">
                    <div class="row">
                        <div class="col-12 col-lg-8">
                            <div class="card mb-6">
                                <div class="card invoice-preview-card p-sm-12 p-6">
                                    <div class="d-flex align-items-center justify-content-between mt-8 mb-8">
                                        <div class="d-flex align-items-center flex-column">
                                            <h4 class="m-0 primarycol">{{ isset($itemMaster) ? 'Edit Item Master' : 'Item Master' }}</h4>
                                        </div>
                                        <div class="d-flex align-items-center">

                                           
                                            <button type="submit" class="btn btn-primary waves-effect waves-light me-2" id="saveItemMasterButton">
                                                <i class="ti ti-box me-2"></i> {{ isset($itemMaster) ? 'Update' : 'Save' }}
                                            </button>


                                            <a id="backToItemMasterView" href="{{ route('productmanagement.item_master') }}" class="btn btn-label-secondary waves-effect waves-light me-2">
                                                <i class="ti ti-arrow-left icon-directional me-2"></i> Back
                                            </a>
                                        </div>
                                    </div>

                                    <hr class="mt-0 mb-6 custom-line">

                                    <div class="d-flex flex-wrap flex-column flex-sm-row justify-content-end text-heading">
                                        <input type="hidden" name="sku" id="sku" value="{{ old('sku', $itemMaster->sku ?? '') }}">

                                        <div class="col-md-5 pe-0 ps-0 ps-md-2">
                                            <dl class="row mb-0">
                                                <dt class="col-sm-5 mb-2 d-md-flex align-items-center justify-content-end text-end">
                                                    <span class="h5 text-capitalize mb-0 text-nowrap">
                                                        Item Code
                                                    </span>
                                                </dt>
                                                <dd class="col-sm-7">
                                                    <div class="input-group input-group-merge">
                                                        <input
                                                            type="text"
                                                            class="form-control"
                                                            id="itemcodeId"
                                                            name="itemcodeId"
                                                            value="{{ old('itemcodeId', isset($itemMaster) ? ($itemMaster->item_code ?? '') : ($nextItemCode ?? '1')) }}"
                                                            readonly
                                                            tabindex="-1"
                                                            style="background-color: #f8f9fa; cursor: not-allowed;">
                                                    </div>
                                                </dd>
                                            </dl>
                                        </div>
                                    </div>

                
                                    <div class="row mb-4 align-items-end">
                                        <div class="col-md-4 mb-0 d-none" id="item_ref_code_wrap">
                                            <label class="form-label labez" for="item_ref_code">Item Reference Code</label>
                                            <input type="text" class="form-control" id="item_ref_code" name="item_ref_code" value="{{ old('item_ref_code', $itemMaster->item_ref_code ?? '') }}">
                                        </div>
               

                                        <div class="col-12 mt-1">
                                            <span class="text-danger item_ref_code_error error-text"></span>
                                        </div>
                                    </div>
                                    <div class="alert alert-secondary d-none mb-6" id="item_ref_details" role="status"></div>

                                    <div class="row mb-6">
                                        <div class="col">
                                            <label class="form-label labe" for="itemName_en">Title (English)</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="itemName_en"
                                                placeholder=""
                                                name="itemName_en"
                                                value="{{ old('itemName_en', $itemMaster->name_en ?? '') }}"
                                                aria-label="Product title" />
                                            <span class="text-danger itemName_en_error error-text"></span>
                                        </div>
                                        <div class="col">
                                            <label class="form-label labe" for="itemName_ar">Title (Arabic)</label>
                                            <input
                                                type="text"
                                                class="form-control"
                                                id="itemName_ar"
                                                placeholder=""
                                                name="itemName_ar"
                                                value="{{ old('itemName_ar', $itemMaster->name_ar ?? '') }}"
                                                aria-label="Product title" />
                                            <span class="text-danger itemName_ar_error error-text"></span>
                                        </div>
                                    </div>
                                    <div class="row mb-6">
                                        <div class="col-md-3 mb-3 mb-md-0">
                                            <label class="form-label labe" for="category_id">Category</label>
                                            <div class="input-group">
                                                <select class="form-select tw-select" id="category_id" name="category_id" data-search="true" data-placeholder="Select Category">
                                                    <option value="">Select Category</option>
                                                    @foreach ($categories ?? [] as $category)
                                                        <option value="{{ $category->id }}" {{ (old('category_id', $itemMaster->category_id ?? '') == $category->id) ? 'selected' : '' }}>{{ $category->name_en }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="button" class="btn btn-primary" id="btn_quick_add_category" title="Add Category" data-bs-toggle="modal" data-bs-target="#quickCategoryModal">
                                                    <i class="ti ti-plus"></i>
                                                </button>
                                            </div>
                                            <span class="text-danger category_id_error error-text"></span>
                                        </div>

                                        <div class="col-md-3 mb-3 mb-md-0">
                                            <label class="form-label labe" for="sub_category_id">Sub Category</label>
                                            <div class="input-group">
                                                <select class="form-select tw-select" id="sub_category_id" name="sub_category_id" data-search="true" data-placeholder="Select Sub Category">
                                                    <option value="">Select Sub Category</option>
                                                </select>
                                                <button type="button" class="btn btn-primary" id="btn_quick_add_subcategory" title="Add Sub Category" data-bs-toggle="modal" data-bs-target="#quickSubCategoryModal">
                                                    <i class="ti ti-plus"></i>
                                                </button>
                                            </div>
                                            <span class="text-danger sub_category_id_error error-text"></span>
                                        </div>

                                        <div class="col-md-3 mb-3 mb-md-0">
                                            <label class="form-label labe" for="child_category_id">Child Category</label>
                                            <select class="form-select tw-select" id="child_category_id" name="child_category_id" data-search="true" data-placeholder="Select Child Category">
                                                <option value="">Select Child Category</option>
                                            </select>
                                            <span class="text-danger child_category_id_error error-text"></span>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label labez" for="brand_id">Brand</label>
                                            <div class="input-group">
                                                <select class="form-select tw-select" id="brand_id" name="brand_id" data-search="true" data-placeholder="Select Brand">
                                                    <option value="">Select Brand</option>
                                                    @foreach ($brands ?? [] as $brand)
                                                        <option value="{{ $brand->id }}" {{ (old('brand_id', $itemMaster->brand_id ?? '') == $brand->id) ? 'selected' : '' }}>{{ $brand->name_en }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="button" class="btn btn-primary" id="btn_quick_add_brand" title="Add Brand" data-bs-toggle="modal" data-bs-target="#quickBrandModal">
                                                    <i class="ti ti-plus"></i>
                                                </button>
                                            </div>
                                            <span class="text-danger brand_id_error error-text"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-6">
                                        <div class="col-md-4">
                                            <label class="form-label labez" for="cost_price">Cost Price</label>
                                            <input
                                                type="number"
                                                step="0.01"
                                                id="cost_price"
                                                class="form-control"
                                                name="cost_price"
                                                value="{{ old('cost_price', $itemMaster->cost_price ?? '') }}"
                                                placeholder="0.00" />
                                            <span class="text-danger cost_price_error error-text"></span>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label labez" for="selling_price">Selling Price</label>
                                            <input
                                                type="number"
                                                step="0.01"
                                                id="selling_price"
                                                class="form-control"
                                                name="selling_price"
                                                value="{{ old('selling_price', $itemMaster->selling_price ?? '') }}"
                                                min="{{ old('cost_price', $itemMaster->cost_price ?? '0') }}"
                                                placeholder="0.00" />
                                            <span class="text-danger selling_price_error error-text"></span>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label labez" for="itemMinRetailPrice">Min Retail Price</label>
                                            <input
                                                type="number"
                                                step="0.01"
                                                id="itemMinRetailPrice"
                                                class="form-control"
                                                name="itemMinRetailPrice"
                                                value="{{ old('itemMinRetailPrice', $itemMaster->min_retail_price ?? '') }}"
                                                placeholder="0.00" />
                                            <span class="text-danger itemMinRetailPrice_error error-text"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-6">

                                        <div class="col-md-6">
                                            <label class="form-label labe ecommerce-required-label" for="itemDescription">Description (English)</label>
                                            <textarea
                                                id="itemDescription"
                                                class="form-control"
                                                name="itemDescription"
                                                rows="3"
                                                placeholder="">{{ old('itemDescription', $itemMaster->description_en ?? '') }}</textarea>
                                            <span class="text-danger itemDescription_error error-text"></span>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label labe ecommerce-required-label" for="itemDescriptionAr">Description (Arabic)</label>
                                            <textarea
                                                id="itemDescriptionAr"
                                                class="form-control"
                                                name="itemDescriptionAr"
                                                rows="3"
                                                placeholder="">{{ old('itemDescriptionAr', $itemMaster->description_ar ?? '') }}</textarea>
                                            <span class="text-danger itemDescriptionAr_error error-text"></span>
                                        </div>

                                    </div>

                                    <div class="row mb-6" id="offer_date_range_box" style="{{ old('offer_product_status', $itemMaster->offer_product_status ?? false) ? '' : 'display: none;' }}">
                                        <div class="col-md-6">
                                            <label class="form-label labez" for="value_from_start_date">Offer Start Date</label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control start_date"
                                                    id="value_from_start_date"
                                                    name="value_from_start_date"
                                                    value="{{ old('value_from_start_date', isset($itemMaster) && $itemMaster->offer_start_date ? $itemMaster->offer_start_date->format('Y-m-d') : '') }}"
                                                    placeholder="YYYY-MM-DD"
                                                    autocomplete="off" />
                                                <span class="input-group-text cursor-pointer"><i class="ti ti-calendar"></i></span>
                                            </div>
                                            <span class="text-danger value_from_start_date_error error-text"></span>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label labez" for="value_from_end_date">Offer End Date</label>
                                            <div class="input-group">
                                                <input
                                                    type="text"
                                                    class="form-control end_date"
                                                    id="value_from_end_date"
                                                    name="value_from_end_date"
                                                    value="{{ old('value_from_end_date', isset($itemMaster) && $itemMaster->offer_end_date ? $itemMaster->offer_end_date->format('Y-m-d') : '') }}"
                                                    placeholder="YYYY-MM-DD"
                                                    autocomplete="off" />
                                                <span class="input-group-text cursor-pointer"><i class="ti ti-calendar"></i></span>
                                            </div>
                                            <span class="text-danger value_from_end_date_error error-text"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-5" id="color_theme_section">
                                        <div class="col-12">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <label class="form-label labez mb-0">Color Theme</label>
                                            </div>
                                            <div id="colors_container" class="d-flex flex-wrap gap-3 align-items-start pt-1">
                                                @if(!empty($colors) && $colors->count() > 0)
                                                    @foreach($colors as $color)
                                                        <label class="color-swatch-item @if(in_array($color->id, $selectedColorIds)) active @endif" data-color-id="{{ $color->id }}" data-color-name="{{ $color->name_en }}" data-color-code="{{ $color->color_code }}" title="{{ $color->name_en }} ({{ $color->color_code }})">
                                                            <input type="checkbox" name="colors[]" value="{{ $color->id }}" class="color-checkbox d-none" @if(in_array($color->id, $selectedColorIds)) checked @endif>
                                                            <span class="color-swatch-circle" style="background-color: {{ $color->color_code }};"></span>
                                                            <span class="color-swatch-name">{{ $color->name_en }}</span>
                                                        </label>
                                                    @endforeach
                                                @else
                                                    <div class="text-muted small fst-italic no-colors-msg">
                                                        No colors found in Color Management.
                                                    </div>
                                                @endif
                                            </div>
                                            <span class="text-danger colors_error error-text mt-1 d-block"></span>
                                        </div>
                                    </div>

                                    <!-- Color-wise Product Images Management -->
                                    <div class="row mb-5" id="color_images_section">
                                        <div class="col-12">
                                            <div class="variant-matrix-card">
                                                <div class="variant-matrix-card__header">
                                                    <div class="d-flex align-items-center">
                                                        <span class="avatar avatar-sm bg-label-info rounded p-1 me-3 d-flex align-items-center justify-content-center">
                                                            <i class="ti ti-photo-heart fs-4"></i>
                                                        </span>
                                                        <div>
                                                            <h6 class="mb-0 primarycol labez">Color-wise Product Images</h6>
                                                            <small class="text-muted">Upload 1 Cover Image per color, then add up to 10 Sub Images for that color</small>
                                                        </div>
                                                    </div>
                                                    <span class="badge bg-label-info rounded-pill" id="color_images_count_badge">0 Colors</span>
                                                </div>
                                                <div class="card-body p-4">
                                                    <div id="color_images_empty" class="text-center py-4">
                                                        <i class="ti ti-palette fs-1 text-muted mb-2 d-block"></i>
                                                        <p class="text-muted small mb-0">Select one or more colors from <strong>Color Theme</strong> above to manage color-specific image galleries.</p>
                                                    </div>
                                                    <div id="color_images_tabs_container" style="display: none;">
                                                        <ul class="nav nav-pills color-tabs-nav mb-3 gap-2 flex-wrap" id="color_images_nav" role="tablist">
                                                            <!-- Dynamic Color Tabs -->
                                                        </ul>
                                                        <div class="tab-content p-0" id="color_images_tab_content">
                                                            <!-- Dynamic Color Image Panels -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mb-5" id="sizes_section">
                                        <div class="col-12">
                                            <div class="d-flex align-items-center justify-content-between mb-2">
                                                <label class="form-label labez mb-0">Select Sizes</label>
                                                <small class="text-muted d-none" id="sizes_loading_indicator">
                                                    <span class="spinner-border spinner-border-sm me-1 text-primary"></span> Loading sizes...
                                                </small>
                                            </div>
                                            <div id="sizes_container" class="d-flex flex-wrap gap-2 align-items-center">
                                                @if(!empty($availableSizes) && $availableSizes->count() > 0)
                                                    @foreach($availableSizes as $size)
                                                        <label class="size-pill-option @if(in_array($size->id, $selectedSizeIds)) active @endif" data-size-id="{{ $size->id }}" data-size-code="{{ $size->code }}" data-size-name="{{ $size->name }}" title="{{ $size->name }} ({{ $size->code }})">
                                                            <input type="checkbox" name="size[]" value="{{ $size->id }}" class="size-checkbox d-none" @if(in_array($size->id, $selectedSizeIds)) checked @endif>
                                                            <span class="size-code-text">{{ $size->code }}</span>
                                                        </label>
                                                    @endforeach
                                                @else
                                                    <div class="text-muted small no-sizes-msg">
                                                        @if(isset($itemMaster) && $itemMaster->category_id)
                                                            No sizes found for this category.
                                                        @else
                                                            Select a category to view sizes
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                            <span class="text-danger size_error error-text mt-1 d-block"></span>
                                        </div>
                                    </div>

                                    <div class="row mb-5" id="variants_matrix_section">
                                        <div class="col-12">
                                            <div class="variant-matrix-card">
                                                <div class="variant-matrix-card__header">
                                                    <div class="d-flex align-items-center">
                                                        <span class="avatar avatar-sm bg-label-primary rounded p-1 me-3 d-flex align-items-center justify-content-center">
                                                            <i class="ti ti-layers-intersect fs-4"></i>
                                                        </span>
                                                        <div>
                                                            <div class="d-flex align-items-center gap-2">
                                                                <h6 class="mb-0 primarycol labez">Variant Pricing & SKU Matrix</h6>
                                                                <span class="badge bg-label-primary rounded-pill px-2 py-0" id="variant_count_badge" style="display: none; font-size: 11px;">0 Variants</span>
                                                            </div>
                                                            <small class="text-muted">Custom cost, selling price, min retail, offer price, and SKU per variant</small>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                                        <button type="button" class="btn btn-sm btn-label-secondary waves-effect" id="btn_generate_skus" title="Auto-generate SKU codes for all variants">
                                                            <i class="ti ti-barcode me-1"></i> Auto SKUs
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-label-primary waves-effect" id="btn_sync_base_prices" title="Apply main Cost & Selling Price to all variants">
                                                            <i class="ti ti-replace me-1"></i> Apply Base Prices
                                                        </button>
                                                    </div>
                                                </div>
                                                <div class="card-body p-0">
                                                    <div class="table-responsive variant-matrix-scroll">
                                                        <table class="table align-middle mb-0" id="variants_matrix_table" style="display: none;">
                                                            <thead>
                                                                <tr>
                                                                    <th style="width: 8%;">Size</th>
                                                                    <th style="width: 12%;">Color</th>
                                                                    <th style="width: 17%;">SKU Code</th>
                                                                    <th style="width: 11%;">Cost</th>
                                                                    <th style="width: 12%;">Selling</th>
                                                                    <th style="width: 11%;">Min Retail</th>
                                                                    <th class="variant-offer-col" style="width: 11%; {{ old('offer_product_status', $itemMaster->offer_product_status ?? false) ? '' : 'display: none;' }}">Offer Price</th>
                                                                    <th style="width: 6%; text-align: center;">Margin</th>
                                                                    <th style="width: 11%;">Barcode</th>
                                                                    <th style="width: 7%; text-align: center;">Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody id="variants_matrix_tbody">
                                                                <!-- Dynamic Matrix Rows -->
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div id="variants_empty_state" class="p-5 text-center">
                                                        <div class="avatar avatar-lg mx-auto mb-3 bg-label-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                                            <i class="ti ti-layers-intersect fs-2"></i>
                                                        </div>
                                                        <h6 class="mb-1 fw-semibold text-heading">No Variants Generated Yet</h6>
                                                        <p class="text-muted small mb-0" style="max-width: 380px; margin: 0 auto;">Select sizes and colors from the sections above to automatically generate your size and color pricing matrix.</p>
                                                    </div>
                                                    <span class="text-danger variants_error error-text px-3 py-2 d-block"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Dynamic Product Attributes Section -->
                                    <div class="row mb-5" id="product_attributes_section">
                                        <div class="col-12">
                                            <div class="variant-matrix-card">
                                                <div class="variant-matrix-card__header">
                                                    <div class="d-flex align-items-center">
                                                        <span class="avatar avatar-sm bg-label-warning rounded p-1 me-3 d-flex align-items-center justify-content-center">
                                                            <i class="ti ti-tags fs-4"></i>
                                                        </span>
                                                        <div>
                                                            <h6 class="mb-0 primarycol labez">Product Attributes & Specifications</h6>
                                                            <small class="text-muted">Dynamic specifications tailored to the selected category (<span id="attr_category_label" class="fw-medium text-primary">All Categories</span>)</small>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-body p-4">
                                                    <div class="row g-3" id="product_attributes_container">
                                                        @foreach($attributes ?? [] as $attr)
                                                            <div class="col-md-6 attribute-field-wrap" data-category-type="{{ $attr->category_type }}">
                                                                <label class="form-label labez" for="attr_{{ $attr->id }}">
                                                                    {{ $attr->name }}
                                                                    @if($attr->is_required) <span class="text-danger">*</span> @endif
                                                                </label>
                                                                @if($attr->input_type === 'select' && !empty($attr->options))
                                                                    <select class="form-select tw-select" id="attr_{{ $attr->id }}" name="attributes[{{ $attr->id }}]">
                                                                        <option value="">Select {{ $attr->name }}</option>
                                                                        @foreach($attr->options as $opt)
                                                                            <option value="{{ $opt }}" @if(($attributeValues[$attr->id] ?? '') == $opt) selected @endif>{{ $opt }}</option>
                                                                        @endforeach
                                                                    </select>
                                                                @elseif($attr->input_type === 'number')
                                                                    <input type="number" step="any" class="form-control" id="attr_{{ $attr->id }}" name="attributes[{{ $attr->id }}]" value="{{ $attributeValues[$attr->id] ?? '' }}" placeholder="{{ $attr->name }}">
                                                                @else
                                                                    <input type="text" class="form-control" id="attr_{{ $attr->id }}" name="attributes[{{ $attr->id }}]" value="{{ $attributeValues[$attr->id] ?? '' }}" placeholder="{{ $attr->name }}">
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <div id="no_attributes_msg" class="text-muted small fst-italic py-2 d-none">
                                                        No dynamic attributes available for this category.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <div class="col-12 col-lg-4">
                            <!-- Shipping & Returns Card -->
                            <div class="card item-image-card mb-6">
                                <div class="card-body">
                                    <div class="item-image-card__header mb-3">
                                        <div class="item-image-card__title-wrap">
                                            <span class="item-image-card__icon bg-label-info text-info">
                                                <i class="ti ti-truck-delivery"></i>
                                            </span>
                                            <div>
                                                <h5 class="mb-0 card-title primarycol labez">Shipping & Delivery</h5>
                                                <p class="item-image-card__subtitle">Weight, parcel size, and return policies</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label labez" for="weight">Product Weight</label>
                                            <div class="input-group input-group-sm">
                                                <input type="number" step="0.01" min="0" class="form-control" id="weight" name="weight" value="{{ old('weight', $itemMaster->weight ?? '') }}" placeholder="0.00">
                                                <span class="input-group-text">kg</span>
                                            </div>
                                            <span class="text-danger weight_error error-text"></span>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label labez mb-1">Package Dimensions (cm)</label>
                                            <div class="row g-2">
                                                <div class="col-4">
                                                    <input type="number" step="0.1" min="0" class="form-control form-control-sm" id="length" name="length" value="{{ old('length', $itemMaster->length ?? '') }}" placeholder="L (cm)" title="Length (cm)">
                                                </div>
                                                <div class="col-4">
                                                    <input type="number" step="0.1" min="0" class="form-control form-control-sm" id="width" name="width" value="{{ old('width', $itemMaster->width ?? '') }}" placeholder="W (cm)" title="Width (cm)">
                                                </div>
                                                <div class="col-4">
                                                    <input type="number" step="0.1" min="0" class="form-control form-control-sm" id="height" name="height" value="{{ old('height', $itemMaster->height ?? '') }}" placeholder="H (cm)" title="Height (cm)">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-12 pt-2 border-top">
                                            <div class="d-flex align-items-center justify-content-between mb-3">
                                                <div>
                                                    <label class="form-check-label labez mb-0" for="is_free_shipping">Free Shipping</label>
                                                    <div class="text-muted small" style="font-size: 11px;">Customer pays no shipping fee</div>
                                                </div>
                                                <div class="form-check form-switch m-0">
                                                    <input class="form-check-input" type="checkbox" id="is_free_shipping" name="is_free_shipping" value="1" {{ old('is_free_shipping', $itemMaster->is_free_shipping ?? false) ? 'checked' : '' }}>
                                                </div>
                                            </div>

                                            <div class="d-flex align-items-center justify-content-between mb-3">
                                                <div>
                                                    <label class="form-check-label labez mb-0" for="is_return_eligible">Return Eligible</label>
                                                    <div class="text-muted small" style="font-size: 11px;">Allows customer return requests</div>
                                                </div>
                                                <div class="form-check form-switch m-0">
                                                    <input class="form-check-input" type="checkbox" id="is_return_eligible" name="is_return_eligible" value="1" {{ old('is_return_eligible', $itemMaster->is_return_eligible ?? false) ? 'checked' : '' }}>
                                                </div>
                                            </div>

                                            <div class="mb-3" id="return_period_wrap" style="{{ old('is_return_eligible', $itemMaster->is_return_eligible ?? false) ? '' : 'display: none;' }}">
                                                <label class="form-label labez" for="return_period_days">Return Period</label>
                                                <div class="input-group input-group-sm">
                                                    <input type="number" min="0" max="365" class="form-control" id="return_period_days" name="return_period_days" value="{{ old('return_period_days', $itemMaster->return_period_days ?? '7') }}" placeholder="7">
                                                    <span class="input-group-text">days</span>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- SEO & Meta Card -->
                            <div class="card item-image-card mb-6">
                                <div class="card-body">
                                    <div class="item-image-card__header mb-3">
                                        <div class="item-image-card__title-wrap">
                                            <span class="item-image-card__icon bg-label-success text-success">
                                                <i class="ti ti-brand-google"></i>
                                            </span>
                                            <div>
                                                <h5 class="mb-0 card-title primarycol labez">SEO & Optimization</h5>
                                                <p class="item-image-card__subtitle">Search ranking and metadata</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-12">
                                            <label class="form-label labez" for="seo_title">SEO Title</label>
                                            <input type="text" class="form-control form-control-sm" id="seo_title" name="seo_title" value="{{ old('seo_title', $itemMaster->seo_title ?? '') }}" placeholder="Meta Title for search engines" maxlength="255">
                                            <div class="d-flex justify-content-between text-muted mt-1" style="font-size: 11px;">
                                                <span>Recommended: 50-60 chars</span>
                                                <span id="seo_title_count">0/255</span>
                                            </div>
                                            <span class="text-danger seo_title_error error-text"></span>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label labez" for="slug">URL Slug</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control" id="slug" name="slug" value="{{ old('slug', $itemMaster->slug ?? '') }}" placeholder="product-slug" maxlength="191">
                                                <button type="button" class="btn btn-outline-secondary" id="btn_generate_slug" title="Generate slug from title">
                                                    <i class="ti ti-refresh ti-xs"></i>
                                                </button>
                                            </div>
                                            <small class="text-muted d-block mt-1" style="font-size: 11px;">https://trendwear.com/product/<span id="slug_preview" class="text-primary font-monospace">{{ old('slug', $itemMaster->slug ?? 'product-slug') }}</span></small>
                                            <span class="text-danger slug_error error-text"></span>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label labez" for="meta_description">Meta Description</label>
                                            <textarea class="form-control form-control-sm" id="meta_description" name="meta_description" rows="2" placeholder="Brief summary of product for search results..." maxlength="500">{{ old('meta_description', $itemMaster->meta_description ?? '') }}</textarea>
                                            <div class="d-flex justify-content-between text-muted mt-1" style="font-size: 11px;">
                                                <span>Recommended: 150-160 chars</span>
                                                <span id="meta_desc_count">0/500</span>
                                            </div>
                                            <span class="text-danger meta_description_error error-text"></span>
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label labez" for="search_keywords">Search Keywords</label>
                                            <input type="text" class="form-control form-control-sm" id="search_keywords" name="search_keywords" value="{{ old('search_keywords', $itemMaster->search_keywords ?? '') }}" placeholder="e.g. t-shirt, casual, cotton, slim fit">
                                            <small class="text-muted d-block mt-1" style="font-size: 11px;">Comma-separated keywords for internal site search</small>
                                            <span class="text-danger search_keywords_error error-text"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Product Status & Visibility Card -->
                            <div class="card item-image-card mb-6">
                                <div class="card-body">
                                    <div class="item-image-card__header mb-3">
                                        <div class="item-image-card__title-wrap">
                                            <span class="item-image-card__icon bg-label-warning text-warning">
                                                <i class="ti ti-sparkles"></i>
                                            </span>
                                            <div>
                                                <h5 class="mb-0 card-title primarycol labez">Product Highlights</h5>
                                                <p class="item-image-card__subtitle">Offer, best selling, and featured visibility</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex flex-column gap-3">
                                        <div class="d-flex align-items-center justify-content-between pb-2 border-bottom">
                                            <div>
                                                <label class="form-check-label labez mb-0" for="offer_product_status">Offer Product</label>
                                                <div class="text-muted small" style="font-size: 11px;">Active / Inactive</div>
                                            </div>
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input"
                                                    type="checkbox"
                                                    id="offer_product_status"
                                                    name="offer_product_status"
                                                    value="1"
                                                    {{ old('offer_product_status', $itemMaster->offer_product_status ?? false) ? 'checked' : '' }}>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between pb-2 border-bottom">
                                            <div>
                                                <label class="form-check-label labez mb-0" for="best_selling_status">Best Selling Status</label>
                                                <div class="text-muted small" style="font-size: 11px;">Active / Inactive</div>
                                            </div>
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input"
                                                    type="checkbox"
                                                    id="best_selling_status"
                                                    name="best_selling_status"
                                                    value="1"
                                                    {{ old('best_selling_status', $itemMaster->best_selling_status ?? false) ? 'checked' : '' }}>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between pb-2 border-bottom">
                                            <div>
                                                <label class="form-check-label labez mb-0" for="featured_product">Featured Product</label>
                                                <div class="text-muted small" style="font-size: 11px;">Active / Inactive</div>
                                            </div>
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input"
                                                    type="checkbox"
                                                    id="featured_product"
                                                    name="featured_product"
                                                    value="1"
                                                    {{ old('featured_product', $itemMaster->featured_product ?? false) ? 'checked' : '' }}>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between pb-2 border-bottom">
                                            <div>
                                                <label class="form-check-label labez mb-0" for="new_arrival_product">New Arrival Product</label>
                                                <div class="text-muted small" style="font-size: 11px;">Active / Inactive</div>
                                            </div>
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input"
                                                    type="checkbox"
                                                    id="new_arrival_product"
                                                    name="new_arrival_product"
                                                    value="1"
                                                    {{ old('new_arrival_product', $itemMaster->new_arrival_product ?? false) ? 'checked' : '' }}>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between border-bottom pb-3">
                                            <div>
                                                <label class="form-check-label labez mb-0" for="trending_product">Trending Products</label>
                                                <div class="text-muted small" style="font-size: 11px;">Active / Inactive</div>
                                            </div>
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input"
                                                    type="checkbox"
                                                    id="trending_product"
                                                    name="trending_product"
                                                    value="1"
                                                    {{ old('trending_product', $itemMaster->trending_product ?? false) ? 'checked' : '' }}>
                                            </div>
                                        </div>

                                        <div class="d-flex align-items-center justify-content-between">
                                            <div>
                                                <label class="form-check-label labez mb-0" for="top_selling_product">Top Selling</label>
                                                <div class="text-muted small" style="font-size: 11px;">Active / Inactive</div>
                                            </div>
                                            <div class="form-check form-switch m-0">
                                                <input class="form-check-input"
                                                    type="checkbox"
                                                    id="top_selling_product"
                                                    name="top_selling_product"
                                                    value="1"
                                                    {{ (int) old('top_selling_product', $itemMaster->top_selling_product ?? 0) === 1 ? 'checked' : '' }}>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<div class="content-backdrop fade"></div>

<div class="modal fade" id="itemMasterSettingsModal" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="">Item Master Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form id="service_common_group_form" action="">
                    <input type="hidden" id="common_group_id">
                    <input type="hidden" id="type" name="type" class="type">
                    <div class="row g-4 d-flex" style="justify-content: center;">

                        <div class="col-12  d-flex" style="flex-direction: column; align-items: center;">

                            <label for="selectpickerLiveSearch" class="form-label labez mb-5">Disable or Enable</label>
                            <div class="" style="display: flex; gap: 50px">

                                <div class="d-flex gap-7 mb-2">
                                    <div class="form-check form-switch me-n2">
                                        <input type="checkbox" class="form-check-input" id="otherUnitFlag" name="otherUnitFlag" value="0">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </form>

            </div>

            <div class="modal-footer" id="service_common_group_form_footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">
                    Close
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="file-view-modal" tabindex="-1" aria-hidden="true" style="display: none;">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">View Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center" id="file-view-modal-content">
            </div>
        </div>
    </div>
</div>


<div class="modal fade" id="printBarcodeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Print Barcode</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label labez" for="printBarcodeCopies">Copies</label>
                        <input type="number" id="printBarcodeCopies" class="form-control" min="1" max="500" value="1">
                    </div>
                    <div class="col-6">
                        <label class="form-label labez" for="printBarcodeSize">Label Size</label>
                        <select id="printBarcodeSize" class="form-select tw-select">
                            <option value="38x25">38 x 25 mm</option>
                            <option value="50x25">50 x 25 mm</option>
                            <option value="50x30">50 x 30 mm</option>
                            <option value="60x30" selected>60 x 30 mm</option>
                            <option value="60x40">60 x 40 mm</option>
                            <option value="100x50">100 x 50 mm</option>
                            <option value="custom">Custom</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label labez" for="printBarcodeWidth">Width (mm)</label>
                        <div class="input-group">
                            <input type="number" id="printBarcodeWidth" class="form-control print-barcode-dim" min="20" max="200" step="1" value="60">
                            <span class="input-group-text">mm</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <label class="form-label labez" for="printBarcodeHeight">Height (mm)</label>
                        <div class="input-group">
                            <input type="number" id="printBarcodeHeight" class="form-control print-barcode-dim" min="10" max="200" step="1" value="30">
                            <span class="input-group-text">mm</span>
                        </div>
                    </div>
                    <div class="col-12 d-flex flex-wrap gap-4">
                        <div class="form-check">
                            <input class="form-check-input print-barcode-opt" type="checkbox" id="printBarcodeShowName" checked>
                            <label class="form-check-label" for="printBarcodeShowName">Show Name</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input print-barcode-opt" type="checkbox" id="printBarcodeShowPrice" checked>
                            <label class="form-check-label" for="printBarcodeShowPrice">Show Price</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input print-barcode-opt" type="checkbox" id="printBarcodeShowCode">
                            <label class="form-check-label" for="printBarcodeShowCode">Show Code</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label labez">Preview</label>
                        <div id="printBarcodePreview" class="border rounded p-3 d-flex justify-content-center bg-white"
                            data-invalid="Invalid barcode value."
                            data-price-label="Price"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="printBarcodeConfirmBtn">
                    <i class="ti ti-printer ti-xs me-1"></i>Print
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="quickCategoryModal" tabindex="-1" aria-labelledby="quickCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="quickCategoryModalLabel" class="modal-title">Add Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="quick_category_form" class="pt-0" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label labe" for="quick_cat_name_en">Name English</label>
                        <input type="text" id="quick_cat_name_en" name="name_en" class="form-control" placeholder="Name English" required>
                        <span class="text-danger error-text quick_cat_name_en_error"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label labe" for="quick_cat_name_ar">Name Arabic</label>
                        <input type="text" id="quick_cat_name_ar" name="name_ar" class="form-control" placeholder="Name Arabic" required>
                        <span class="text-danger error-text quick_cat_name_ar_error"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label labez" for="quick_cat_image">Image</label>
                        <input type="file" id="quick_cat_image" name="image" class="form-control" accept="image/*">
                        <span class="text-danger error-text quick_cat_image_error"></span>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="saveQuickCategoryBtn" class="btn btn-primary">
                            <i class="ti ti-check me-1"></i> Save Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="quickSubCategoryModal" tabindex="-1" aria-labelledby="quickSubCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="quickSubCategoryModalLabel" class="modal-title">Add Sub Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="quick_sub_category_form" class="pt-0" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label labe" for="quick_subcat_category_id">Category</label>
                        <select id="quick_subcat_category_id" name="category_id" class="form-select tw-select" data-search="true" data-placeholder="Select Category" required>
                            <option value="">Select Category</option>
                            @foreach ($categories ?? [] as $category)
                                <option value="{{ $category->id }}">{{ $category->name_en }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger error-text quick_subcat_category_id_error"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label labe" for="quick_subcat_name_en">Name English</label>
                        <input type="text" id="quick_subcat_name_en" name="name_en" class="form-control" placeholder="Name English" required>
                        <span class="text-danger error-text quick_subcat_name_en_error"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label labe" for="quick_subcat_name_ar">Name Arabic</label>
                        <input type="text" id="quick_subcat_name_ar" name="name_ar" class="form-control" placeholder="Name Arabic" required>
                        <span class="text-danger error-text quick_subcat_name_ar_error"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label labez" for="quick_subcat_image">Image</label>
                        <input type="file" id="quick_subcat_image" name="image" class="form-control" accept="image/*">
                        <span class="text-danger error-text quick_subcat_image_error"></span>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="saveQuickSubCategoryBtn" class="btn btn-primary">
                            <i class="ti ti-check me-1"></i> Save Sub Category
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="quickBrandModal" tabindex="-1" aria-labelledby="quickBrandModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 id="quickBrandModalLabel" class="modal-title">Add Brand</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="quick_brand_form" class="pt-0" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label labe" for="quick_brand_name_en">Name English</label>
                        <input type="text" id="quick_brand_name_en" name="name_en" class="form-control" placeholder="Name English" required>
                        <span class="text-danger error-text quick_brand_name_en_error"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label labe" for="quick_brand_name_ar">Name Arabic</label>
                        <input type="text" id="quick_brand_name_ar" name="name_ar" class="form-control" placeholder="Name Arabic" required>
                        <span class="text-danger error-text quick_brand_name_ar_error"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label labez" for="quick_brand_image">Image</label>
                        <input type="file" id="quick_brand_image" name="image" class="form-control" accept="image/*">
                        <span class="text-danger error-text quick_brand_image_error"></span>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="saveQuickBrandBtn" class="btn btn-primary">
                            <i class="ti ti-check me-1"></i> Save Brand
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    window.ItemMasterConfig = {
        itemId: @json($itemMaster->id ?? null),
        categories: @json($categories ?? []),
        initialCategoryId: @json(old('category_id', $itemMaster->category_id ?? '')),
        initialSubCategoryId: @json(old('sub_category_id', $itemMaster->sub_category_id ?? '')),
        initialChildCategoryId: @json(old('child_category_id', $itemMaster->child_category_id ?? '')),
        initialSizeIds: @json($selectedSizeIds ?? []),
        initialColorIds: @json($selectedColorIds ?? []),
        colors: @json($colors ?? []),
        attributes: @json($attributes ?? []),
        initialVariants: @json(isset($itemMaster) && $itemMaster->variants ? $itemMaster->variants : []),
        existingColorImages: @json($existingColorImages ?? []),
        routes: {
            categoriesStore: @json(route('productmanagement.categories.store')),
            subCategoriesStore: @json(route('productmanagement.sub_categories.store')),
            brandsStore: @json(route('productmanagement.brands.store')),
            sizesByCategory: "{{ url('/sizes/by-category') }}",
            attributesByCategory: "{{ url('/product_attributes/by-category') }}",
            itemMasterStore: @json(route('productmanagement.item_master.store')),
            itemMasterIndex: @json(route('productmanagement.item_master')),
            deleteColorImageBase: "{{ url('/item_master') }}/" + @json($itemMaster->id ?? 0) + "/color-image/delete",
            setPrimaryColorImageBase: "{{ url('/item_master') }}/" + @json($itemMaster->id ?? 0) + "/color-image/set-primary",
        }
    };
</script>
<script src="{{ asset('assets/backend-page-js/ProductManagement/add_item_master.js') }}?v={{ filemtime(public_path('assets/backend-page-js/ProductManagement/add_item_master.js')) }}"></script>
@endpush