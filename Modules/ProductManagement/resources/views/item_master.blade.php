@extends('backend.layouts.backendLayout')
@section('content')

<style>
    .im-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .im-header-left {
        display: flex;
        align-items: center;
        gap: 0.9rem;
    }

    .im-header-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background-color: #eef2ff;
        color: #5b46f6;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.45rem;
        flex-shrink: 0;
    }

    .im-breadcrumb {
        font-size: 0.78rem;
        color: #64748b;
        margin-bottom: 0.15rem;
    }

    .im-page-title {
        font-size: 1.35rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
        line-height: 1.2;
    }

    .im-page-subtitle {
        font-size: 0.82rem;
        color: #64748b;
        margin: 0.15rem 0 0;
    }

    .im-add-btn {
        background-color: #5b46f6;
        border-color: #5b46f6;
        color: #fff;
        border-radius: 10px;
        font-weight: 600;
        padding: 0.58rem 1.15rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        box-shadow: 0 4px 12px rgba(91, 70, 246, 0.25);
    }

    .im-add-btn:hover {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: #fff;
    }

    .im-stat-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1rem 1.15rem;
        display: flex;
        align-items: center;
        gap: 0.9rem;
        height: 100%;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }

    .im-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }

    .im-stat-icon--total {
        background-color: #eef2ff;
        color: #5b46f6;
    }

    .im-stat-icon--active {
        background-color: #dcfce7;
        color: #16a34a;
    }

    .im-stat-icon--inactive {
        background-color: #ffedd5;
        color: #ea580c;
    }

    .im-stat-icon--featured {
        background-color: #fce7f3;
        color: #db2777;
    }

    .im-stat-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.15;
    }

    .im-stat-label {
        font-size: 0.78rem;
        color: #64748b;
        margin-top: 0.15rem;
    }

    .im-main-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        overflow: visible;
    }

    .im-toolbar {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .im-filters {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.6rem;
    }

    .im-filter-select {
        min-width: 155px;
        width: auto;
        border-radius: 8px;
        border-color: #cbd5e1;
        font-size: 0.85rem;
        padding: 0.44rem 2rem 0.44rem 0.75rem;
        color: #334155;
    }

    .im-filter-dropdown .im-filter-btn {
        min-width: 155px;
        background-color: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 0.85rem;
        padding: 0.44rem 0.75rem;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .im-filter-dropdown .im-filter-btn:hover,
    .im-filter-dropdown .im-filter-btn:focus,
    .im-filter-dropdown .im-filter-btn.show {
        background-color: #fff;
        border-color: #5b46f6;
        color: #0f172a;
        box-shadow: 0 0 0 3px rgba(91, 70, 246, 0.12);
    }

    .im-filter-dropdown .im-filter-btn::after {
        display: none;
    }

    .im-filter-menu {
        min-width: 190px;
        max-height: 260px;
        overflow-y: auto;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 0.35rem;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.12);
        background-color: #fff;
    }

    .im-filter-menu::-webkit-scrollbar {
        width: 5px;
    }

    .im-filter-menu::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 999px;
    }

    .im-filter-menu .dropdown-item {
        border-radius: 7px;
        font-size: 0.84rem;
        color: #334155;
        padding: 0.42rem 0.75rem;
        transition: background-color 0.12s ease, color 0.12s ease;
    }

    .im-filter-menu .dropdown-item:hover,
    .im-filter-menu .dropdown-item:focus {
        background-color: #f5f3ff;
        color: #4f46e5;
    }

    .im-filter-menu .dropdown-item.active,
    .im-filter-menu .dropdown-item:active {
        background-color: #eef2ff;
        color: #5b46f6;
        font-weight: 600;
    }

    .im-toolbar-right {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.65rem;
    }

    .im-view-toggle {
        display: inline-flex;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
    }

    .im-view-btn {
        border: none;
        background: transparent;
        color: #64748b;
        padding: 0.42rem 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .im-view-btn.active {
        background-color: #5b46f6;
        color: #fff;
    }

    .im-search-box {
        position: relative;
        min-width: 220px;
    }

    .im-search-box i {
        position: absolute;
        left: 0.75rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 0.95rem;
        pointer-events: none;
    }

    .im-search-input {
        padding-left: 2.15rem;
        border-radius: 999px;
        border-color: #cbd5e1;
        font-size: 0.85rem;
        height: 36px;
    }

    .im-product-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.9rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .im-product-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    }

    .im-card-badges {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.4rem;
        margin-bottom: 0.75rem;
        min-height: 24px;
    }

    .im-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.2rem 0.6rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 600;
    }

    .im-status-pill--active {
        background-color: #dcfce7;
        color: #15803d;
    }

    .im-status-pill--inactive {
        background-color: #fee2e2;
        color: #b91c1c;
    }

    .im-featured-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.2rem 0.6rem;
        border-radius: 999px;
        font-size: 0.72rem;
        font-weight: 600;
        background-color: #ede9fe;
        color: #6d28d9;
        border: none;
        cursor: pointer;
    }

    .im-featured-pill--off {
        background-color: #f1f5f9;
        color: #64748b;
    }

    .im-card-body {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        margin-bottom: 0.85rem;
    }

    .im-thumb-wrap {
        width: 74px;
        height: 74px;
        border-radius: 10px;
        background-color: #f8fafc;
        border: 1px solid #f1f5f9;
        overflow: hidden;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .im-thumb-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .im-card-info {
        flex: 1;
        min-width: 0;
    }

    .im-cat-pill {
        display: inline-block;
        padding: 0.16rem 0.55rem;
        border-radius: 999px;
        background-color: #eef2ff;
        color: #4f46e5;
        font-size: 0.7rem;
        font-weight: 600;
        margin-bottom: 0.35rem;
        max-width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .im-product-title {
        font-size: 0.88rem;
        font-weight: 600;
        color: #0f172a;
        line-height: 1.3;
        margin-bottom: 0.25rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .im-product-sku {
        font-size: 0.74rem;
        color: #64748b;
    }

    .im-pricing-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        border-top: 1px solid #f1f5f9;
        border-bottom: 1px solid #f1f5f9;
        padding: 0.55rem 0;
        margin-top: auto;
        margin-bottom: 0.75rem;
        text-align: center;
        gap: 0.25rem;
    }

    .im-price-label {
        font-size: 0.7rem;
        color: #64748b;
        margin-bottom: 0.15rem;
    }

    .im-price-val {
        font-size: 0.82rem;
        font-weight: 600;
        color: #0f172a;
    }

    .im-price-val--offer {
        color: #ea580c;
    }

    .im-card-actions {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.5rem;
    }

    .im-btn-edit {
        background-color: #eef2ff;
        color: #4f46e5;
        border: 1px solid #e0e7ff;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 600;
        padding: 0.42rem 0.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        text-decoration: none;
    }

    .im-btn-edit:hover {
        background-color: #e0e7ff;
        color: #4338ca;
    }

    .im-btn-delete {
        background-color: #fef2f2;
        color: #dc2626;
        border: 1px solid #fee2e2;
        border-radius: 8px;
        font-size: 0.82rem;
        font-weight: 600;
        padding: 0.42rem 0.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        cursor: pointer;
    }

    .im-btn-delete:hover {
        background-color: #fee2e2;
        color: #b91c1c;
    }

    .im-grid-footer {
        padding: 0.85rem 1.25rem;
        border-top: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    @media (max-width: 767.98px) {
        .im-filter-dropdown,
        .im-filter-dropdown .im-filter-btn,
        .im-filter-select,
        .im-search-box {
            width: 100%;
            min-width: 0;
        }

        .im-filters,
        .im-toolbar-right {
            width: 100%;
        }
    }
</style>

<div class="mt-4">
    <div class="col-12">

        <!-- Page Header -->
        <div class="im-page-header">
            <div class="im-header-left">
                <div class="im-header-icon">
                    <i class="ti ti-box" aria-hidden="true"></i>
                </div>
                <div>
                    <div class="im-breadcrumb">Product Management &gt; Item Master</div>
                    <h4 class="im-page-title">Item Master</h4>
                    <p class="im-page-subtitle">Manage your store products (Add, edit, update prices and stock)</p>
                </div>
            </div>
            <div id="add_new_master_div">
                <a href="{{ route('productmanagement.add_item_master') }}" class="btn im-add-btn">
                    <i class="ti ti-plus" aria-hidden="true"></i>
                    <span>Add New Product</span>
                </a>
            </div>
        </div>

        <!-- KPI Summary Cards -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="im-stat-card">
                    <div class="im-stat-icon im-stat-icon--total">
                        <i class="ti ti-box" aria-hidden="true"></i>
                    </div>
                    <div>
                        <div class="im-stat-value" id="statTotalProducts">{{ $stats['total'] }}</div>
                        <div class="im-stat-label">Total Products</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="im-stat-card">
                    <div class="im-stat-icon im-stat-icon--active">
                        <i class="ti ti-shirt" aria-hidden="true"></i>
                    </div>
                    <div>
                        <div class="im-stat-value" id="statActiveProducts">{{ $stats['active'] }}</div>
                        <div class="im-stat-label">Active Products</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="im-stat-card">
                    <div class="im-stat-icon im-stat-icon--inactive">
                        <i class="ti ti-eye-off" aria-hidden="true"></i>
                    </div>
                    <div>
                        <div class="im-stat-value" id="statInactiveProducts">{{ $stats['inactive'] }}</div>
                        <div class="im-stat-label">Inactive Products</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="im-stat-card">
                    <div class="im-stat-icon im-stat-icon--featured">
                        <i class="ti ti-tag" aria-hidden="true"></i>
                    </div>
                    <div>
                        <div class="im-stat-value" id="statFeaturedProducts">{{ $stats['featured'] }}</div>
                        <div class="im-stat-label">Featured Products</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Card: Filters + Grid/List Views -->
        <div class="im-main-card">
            <div class="im-toolbar">
                <div class="im-filters">
                    <!-- Category Filter -->
                    <div class="dropdown im-filter-dropdown" data-filter="category">
                        <button type="button" class="btn im-filter-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="im-filter-label">All Categories</span>
                            <i class="ti ti-chevron-down fs-6 text-muted" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu im-filter-menu" id="categoryDropdownMenu">
                            <li><a class="dropdown-item active" href="javascript:void(0);" data-value="">All Categories</a></li>
                            @foreach ($categories as $category)
                                <li><a class="dropdown-item" href="javascript:void(0);" data-value="{{ $category->id }}">{{ $category->name_en }}</a></li>
                            @endforeach
                        </ul>
                        <select id="filterCategory" class="d-none" aria-label="Filter by category">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name_en }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sub Category Filter -->
                    <div class="dropdown im-filter-dropdown" data-filter="sub_category">
                        <button type="button" class="btn im-filter-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="im-filter-label">All Sub Categories</span>
                            <i class="ti ti-chevron-down fs-6 text-muted" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu im-filter-menu" id="subCategoryDropdownMenu">
                            <li><a class="dropdown-item active" href="javascript:void(0);" data-value="">All Sub Categories</a></li>
                            @foreach ($subCategories as $subCategory)
                                <li><a class="dropdown-item" href="javascript:void(0);" data-value="{{ $subCategory->id }}" data-category-id="{{ $subCategory->category_id }}">{{ $subCategory->name_en }}</a></li>
                            @endforeach
                        </ul>
                        <select id="filterSubCategory" class="d-none" aria-label="Filter by sub category">
                            <option value="">All Sub Categories</option>
                            @foreach ($subCategories as $subCategory)
                                <option value="{{ $subCategory->id }}" data-category-id="{{ $subCategory->category_id }}">{{ $subCategory->name_en }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Brand Filter -->
                    <div class="dropdown im-filter-dropdown" data-filter="brand">
                        <button type="button" class="btn im-filter-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="im-filter-label">All Brands</span>
                            <i class="ti ti-chevron-down fs-6 text-muted" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu im-filter-menu" id="brandDropdownMenu">
                            <li><a class="dropdown-item active" href="javascript:void(0);" data-value="">All Brands</a></li>
                            @foreach ($brands as $brand)
                                <li><a class="dropdown-item" href="javascript:void(0);" data-value="{{ $brand->id }}">{{ $brand->name_en }}</a></li>
                            @endforeach
                        </ul>
                        <select id="filterBrand" class="d-none" aria-label="Filter by brand">
                            <option value="">All Brands</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand->id }}">{{ $brand->name_en }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div class="dropdown im-filter-dropdown" data-filter="status">
                        <button type="button" class="btn im-filter-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="im-filter-label">Status: All</span>
                            <i class="ti ti-chevron-down fs-6 text-muted" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu im-filter-menu" id="statusDropdownMenu">
                            <li><a class="dropdown-item active" href="javascript:void(0);" data-value="">Status: All</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0);" data-value="active">Status: Active</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0);" data-value="inactive">Status: Inactive</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0);" data-value="featured">Status: Featured</a></li>
                        </ul>
                        <select id="filterStatus" class="d-none" aria-label="Filter by status">
                            <option value="">Status: All</option>
                            <option value="active">Status: Active</option>
                            <option value="inactive">Status: Inactive</option>
                            <option value="featured">Status: Featured</option>
                        </select>
                    </div>
                </div>

                <div class="im-toolbar-right">
                    <div class="im-view-toggle" role="group" aria-label="View mode">
                        <button type="button" id="viewGridBtn" class="im-view-btn active" title="Grid View" aria-pressed="true">
                            <i class="ti ti-layout-grid" aria-hidden="true"></i>
                        </button>
                        <button type="button" id="viewListBtn" class="im-view-btn" title="List View" aria-pressed="false">
                            <i class="ti ti-list" aria-hidden="true"></i>
                        </button>
                    </div>

                    <div class="im-search-box">
                        <i class="ti ti-search" aria-hidden="true"></i>
                        <input type="text" id="productSearchInput" class="form-control im-search-input" placeholder="Search products...">
                    </div>
                </div>
            </div>

            <!-- Grid View -->
            <div id="itemMasterGridView">
                <div class="row g-3 p-3" id="itemMasterGridContainer">
                    <div class="col-12 text-center py-5 text-muted">Loading products...</div>
                </div>

                <div class="im-grid-footer" id="gridPaginationBar">
                    <div class="small text-muted" id="gridPaginationInfo">Showing 0 products</div>
                    <nav aria-label="Product grid pagination">
                        <ul class="pagination pagination-sm mb-0" id="gridPaginationLinks"></ul>
                    </nav>
                </div>
            </div>

            <!-- List (DataTable) View -->
            <div id="itemMasterListView" class="d-none">
                <div class="card-datatable table-responsive pt-2">
                    <table class="dt-advanced-search table item-master-table" id="ItemMaster_table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Category</th>
                                <th>Sub Category</th>
                                <th>Item Name EN</th>
                                <th>Cost Price</th>
                                <th>Selling Price</th>
                                <th>Offer Price</th>
                                <th class="text-center">Featured</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('assets/backend-page-js/ProductManagement/itemmaster.js') }}?v={{ filemtime(public_path('assets/backend-page-js/ProductManagement/itemmaster.js')) }}"></script>
@endpush
