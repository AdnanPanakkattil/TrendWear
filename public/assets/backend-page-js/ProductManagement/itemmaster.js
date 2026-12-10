$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    const state = {
        viewMode: 'grid',
        page: 1,
        perPage: 12,
        categoryId: '',
        subCategoryId: '',
        brandId: '',
        status: '',
        searchText: '',
    };

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function updateStats(stats) {
        if (!stats) {
            return;
        }
        $('#statTotalProducts').text(stats.total ?? 0);
        $('#statActiveProducts').text(stats.active ?? 0);
        $('#statInactiveProducts').text(stats.inactive ?? 0);
        $('#statFeaturedProducts').text(stats.featured ?? 0);
    }

    function formatCurrency(formattedValue) {
        if (!formattedValue || formattedValue === '-') {
            return '-';
        }
        return '₹ ' + formattedValue;
    }

    function renderGrid(items, totalRecords) {
        const container = $('#itemMasterGridContainer');

        if (!items || !items.length) {
            container.html(
                '<div class="col-12 text-center py-5 text-muted">' +
                '<i class="ti ti-box-off fs-1 d-block mb-2"></i>' +
                'No products found matching your filters.' +
                '</div>'
            );
            renderPagination(0);
            return;
        }

        const cardsHtml = items.map(function (item) {
            const statusClass = item.is_active ? 'im-status-pill--active' : 'im-status-pill--inactive';
            const statusLabel = item.is_active ? '• Active' : '• Inactive';
            const featuredHtml = item.is_featured
                ? '<button type="button" class="im-featured-pill toggle-featured-pill" data-id="' + item.id + '" data-featured="1" title="Remove Featured"><i class="ti ti-star-filled"></i> Featured</button>'
                : '<button type="button" class="im-featured-pill im-featured-pill--off toggle-featured-pill" data-id="' + item.id + '" data-featured="0" title="Mark as Featured"><i class="ti ti-star"></i> Feature</button>';

            const categoryParts = [];
            if (item.category_name && item.category_name !== '-') {
                categoryParts.push(item.category_name);
            }
            if (item.sub_category_name && item.sub_category_name !== '-') {
                categoryParts.push(item.sub_category_name);
            }
            const categoryText = categoryParts.length ? categoryParts.join(' / ') : 'Uncategorized';

            const thumbHtml = item.cover_url
                ? '<img src="' + escapeHtml(item.cover_url) + '" alt="' + escapeHtml(item.name_en) + '" loading="lazy">'
                : '<i class="ti ti-photo text-muted fs-2"></i>';

            const costPrice = formatCurrency(item.cost_price_formatted);
            const sellingPrice = formatCurrency(item.selling_price_formatted);
            const offerPrice = formatCurrency(item.offer_price_plain);

            return (
                '<div class="col-12 col-sm-6 col-lg-4 col-xl-3">' +
                '  <div class="im-product-card">' +
                '    <div class="im-card-badges">' +
                '      <span class="im-status-pill ' + statusClass + '">' + statusLabel + '</span>' +
                       featuredHtml +
                '    </div>' +
                '    <div class="im-card-body">' +
                '      <div class="im-thumb-wrap">' + thumbHtml + '</div>' +
                '      <div class="im-card-info">' +
                '        <span class="im-cat-pill" title="' + escapeHtml(categoryText) + '">' + categoryText + '</span>' +
                '        <div class="im-product-title" title="' + escapeHtml(item.name_en) + '">' + escapeHtml(item.name_en) + '</div>' +
                '        <div class="im-product-sku">SKU: ' + escapeHtml(item.sku_text || '-') + '</div>' +
                '      </div>' +
                '    </div>' +
                '    <div class="im-pricing-grid">' +
                '      <div>' +
                '        <div class="im-price-label">Cost Price</div>' +
                '        <div class="im-price-val">' + escapeHtml(costPrice) + '</div>' +
                '      </div>' +
                '      <div>' +
                '        <div class="im-price-label">Selling Price</div>' +
                '        <div class="im-price-val">' + escapeHtml(sellingPrice) + '</div>' +
                '      </div>' +
                '      <div>' +
                '        <div class="im-price-label">Offer Price</div>' +
                '        <div class="im-price-val ' + (offerPrice !== '-' ? 'im-price-val--offer' : '') + '">' + escapeHtml(offerPrice) + '</div>' +
                '      </div>' +
                '    </div>' +
                '    <div class="im-card-actions">' +
                '      <a href="' + escapeHtml(item.edit_url) + '" class="im-btn-edit">' +
                '        <i class="ti ti-pencil"></i>' +
                '        <span>Edit</span>' +
                '      </a>' +
                '      <button type="button" class="im-btn-delete delete-itemmaster-btn" data-id="' + item.id + '" data-name="' + escapeHtml(item.name_en) + '">' +
                '        <i class="ti ti-trash"></i>' +
                '        <span>Delete</span>' +
                '      </button>' +
                '    </div>' +
                '  </div>' +
                '</div>'
            );
        }).join('');

        container.html(cardsHtml);
        renderPagination(totalRecords);
    }

    function renderPagination(totalRecords) {
        const infoEl = $('#gridPaginationInfo');
        const linksEl = $('#gridPaginationLinks');

        if (!totalRecords) {
            infoEl.text('Showing 0 products');
            linksEl.empty();
            return;
        }

        const totalPages = Math.ceil(totalRecords / state.perPage);
        if (state.page > totalPages) {
            state.page = totalPages;
        }

        const startItem = (state.page - 1) * state.perPage + 1;
        const endItem = Math.min(state.page * state.perPage, totalRecords);
        infoEl.text('Showing ' + startItem + ' to ' + endItem + ' of ' + totalRecords + ' products');

        if (totalPages <= 1) {
            linksEl.empty();
            return;
        }

        let html = '';
        html += '<li class="page-item ' + (state.page <= 1 ? 'disabled' : '') + '">' +
                '<a class="page-link grid-page-link" href="javascript:void(0);" data-page="' + (state.page - 1) + '">Prev</a></li>';

        for (let p = 1; p <= totalPages; p++) {
            html += '<li class="page-item ' + (p === state.page ? 'active' : '') + '">' +
                    '<a class="page-link grid-page-link" href="javascript:void(0);" data-page="' + p + '">' + p + '</a></li>';
        }

        html += '<li class="page-item ' + (state.page >= totalPages ? 'disabled' : '') + '">' +
                '<a class="page-link grid-page-link" href="javascript:void(0);" data-page="' + (state.page + 1) + '">Next</a></li>';

        linksEl.html(html);
    }

    function loadGridData() {
        const start = (state.page - 1) * state.perPage;

        $.ajax({
            url: '/item_master/data',
            type: 'GET',
            dataType: 'json',
            data: {
                draw: 1,
                start: start,
                length: state.perPage,
                category_id: state.categoryId,
                sub_category_id: state.subCategoryId,
                brand_id: state.brandId,
                status: state.status,
                search_text: state.searchText,
            },
            success: function (response) {
                updateStats(response.stats);
                renderGrid(response.data || [], response.recordsFiltered ?? response.recordsTotal ?? 0);
            },
            error: function () {
                $('#itemMasterGridContainer').html(
                    '<div class="col-12 text-center py-5 text-danger">Failed to load products.</div>'
                );
            },
        });
    }

    const itemMasterTable = $('#ItemMaster_table').DataTable({
        processing: true,
        serverSide: true,
        searching: false,
        ajax: {
            url: '/item_master/data',
            type: 'GET',
            data: function (d) {
                d.category_id = state.categoryId;
                d.sub_category_id = state.subCategoryId;
                d.brand_id = state.brandId;
                d.status = state.status;
                d.search_text = state.searchText;
            },
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'category_name', name: 'category_name', orderable: false, searchable: false },
            { data: 'sub_category_name', name: 'sub_category_name', orderable: false, searchable: false },
            { data: 'name_en', name: 'name_en' },
            { data: 'cost_price_formatted', name: 'cost_price', defaultContent: '-' },
            { data: 'selling_price_formatted', name: 'selling_price', defaultContent: '-' },
            { data: 'offer_price_formatted', name: 'offer_price', defaultContent: '-' },
            { data: 'featured_switch', name: 'featured_product', className: 'text-center', orderable: false, searchable: false },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
        ],
    });

    itemMasterTable.on('xhr.dt', function (e, settings, json) {
        if (json && json.stats) {
            updateStats(json.stats);
        }
    });

    function reloadCurrentView() {
        if (state.viewMode === 'grid') {
            loadGridData();
        } else {
            itemMasterTable.ajax.reload(null, false);
        }
    }

    // Custom dropdown click handling + syncing hidden select inputs
    const allSubCategoryItems = $('#subCategoryDropdownMenu li a[data-category-id]').parent().clone();

    $(document).on('click', '.im-filter-menu .dropdown-item', function () {
        const $item = $(this);
        const $dropdown = $item.closest('.im-filter-dropdown');
        const filterType = $dropdown.data('filter');
        const value = String($item.data('value') ?? '');
        const label = $item.text().trim();

        $dropdown.find('.dropdown-item').removeClass('active');
        $item.addClass('active');
        $dropdown.find('.im-filter-label').text(label);

        if (filterType === 'category') {
            $('#filterCategory').val(value).trigger('change');
        } else if (filterType === 'sub_category') {
            $('#filterSubCategory').val(value).trigger('change');
        } else if (filterType === 'brand') {
            $('#filterBrand').val(value).trigger('change');
        } else if (filterType === 'status') {
            $('#filterStatus').val(value).trigger('change');
        }
    });

    // Sub-category options filtering based on selected category
    const allSubCategoryOptions = $('#filterSubCategory option[data-category-id]').clone();

    $('#filterCategory').on('change', function () {
        state.categoryId = $(this).val();
        state.subCategoryId = '';
        state.page = 1;

        const subSelect = $('#filterSubCategory');
        subSelect.find('option[data-category-id]').remove();
        allSubCategoryOptions.each(function () {
            if (!state.categoryId || String($(this).data('category-id')) === String(state.categoryId)) {
                subSelect.append($(this).clone());
            }
        });
        subSelect.val('');

        const subMenu = $('#subCategoryDropdownMenu');
        subMenu.find('li a[data-category-id]').parent().remove();
        allSubCategoryItems.each(function () {
            const catId = $(this).find('a').data('category-id');
            if (!state.categoryId || String(catId) === String(state.categoryId)) {
                subMenu.append($(this).clone());
            }
        });
        subMenu.find('.dropdown-item').removeClass('active');
        subMenu.find('.dropdown-item[data-value=""]').addClass('active');
        subMenu.closest('.im-filter-dropdown').find('.im-filter-label').text('All Sub Categories');

        reloadCurrentView();
    });

    $('#filterSubCategory').on('change', function () {
        state.subCategoryId = $(this).val();
        state.page = 1;
        reloadCurrentView();
    });

    $('#filterBrand').on('change', function () {
        state.brandId = $(this).val();
        state.page = 1;
        reloadCurrentView();
    });

    $('#filterStatus').on('change', function () {
        state.status = $(this).val();
        state.page = 1;
        reloadCurrentView();
    });

    let searchTimer = null;
    $('#productSearchInput').on('input', function () {
        const value = $(this).val();
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            state.searchText = value;
            state.page = 1;
            reloadCurrentView();
        }, 300);
    });

    $(document).on('click', '.grid-page-link', function () {
        const targetPage = Number($(this).data('page'));
        if (!targetPage || targetPage < 1 || targetPage === state.page) {
            return;
        }
        state.page = targetPage;
        loadGridData();
    });

    $('#viewGridBtn').on('click', function () {
        state.viewMode = 'grid';
        $(this).addClass('active').attr('aria-pressed', 'true');
        $('#viewListBtn').removeClass('active').attr('aria-pressed', 'false');
        $('#itemMasterGridView').removeClass('d-none');
        $('#itemMasterListView').addClass('d-none');
        loadGridData();
    });

    $('#viewListBtn').on('click', function () {
        state.viewMode = 'list';
        $(this).addClass('active').attr('aria-pressed', 'true');
        $('#viewGridBtn').removeClass('active').attr('aria-pressed', 'false');
        $('#itemMasterListView').removeClass('d-none');
        $('#itemMasterGridView').addClass('d-none');
        itemMasterTable.ajax.reload(null, false);
    });

    $(document).on('click', '.toggle-featured-pill', function () {
        const itemId = $(this).data('id');
        const currentlyFeatured = Number($(this).data('featured')) === 1;
        const nextFeatured = currentlyFeatured ? 0 : 1;

        $.ajax({
            url: '/item_master/toggle-featured/' + itemId,
            type: 'POST',
            data: {
                featured_product: nextFeatured,
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    reloadCurrentView();
                }
            },
        });
    });

    $(document).on('change', '.featured-toggle-btn', function () {
        const itemId = $(this).data('id');
        const isFeatured = $(this).is(':checked') ? 1 : 0;
        const $checkbox = $(this);

        $.ajax({
            url: '/item_master/toggle-featured/' + itemId,
            type: 'POST',
            data: {
                featured_product: isFeatured,
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    itemMasterTable.ajax.reload(null, false);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: isFeatured ? 'Featured Product Active' : 'Featured Product Inactive',
                            text: response.message || (isFeatured ? 'Item is now marked as a Featured Product.' : 'Item has been removed from Featured Products.'),
                            timer: 1500,
                            showConfirmButton: false,
                            customClass: {
                                confirmButton: 'btn btn-primary',
                            },
                            buttonsStyling: false,
                        });
                    }
                }
            },
            error: function () {
                $checkbox.prop('checked', !isFeatured);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to update featured status. Please try again.',
                    customClass: {
                        confirmButton: 'btn btn-primary',
                    },
                    buttonsStyling: false,
                });
            },
        });
    });

    $(document).on('click', '.delete-itemmaster-btn', function () {
        const itemId = $(this).data('id');
        const itemName = $(this).data('name') || 'this item';

        Swal.fire({
            title: 'Are you sure?',
            text: 'You will not be able to recover "' + itemName + '"!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            customClass: {
                confirmButton: 'btn btn-primary me-2',
                cancelButton: 'btn btn-label-secondary',
            },
            buttonsStyling: false,
        }).then(function (result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/item_master/delete/' + itemId,
                    type: 'POST',
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            reloadCurrentView();
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message || 'Item Master deleted successfully.',
                                customClass: {
                                    confirmButton: 'btn btn-primary',
                                },
                                buttonsStyling: false,
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to delete item.',
                            customClass: {
                                confirmButton: 'btn btn-primary',
                            },
                            buttonsStyling: false,
                        });
                    },
                });
            }
        });
    });

    // Initial load in grid view
    loadGridData();
});
