$(document).ready(function () {
    'use strict';

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
        },
    });

    const config = window.ItemMasterConfig || {};
    let categoriesData = Array.isArray(config.categories) ? config.categories : [];
    const initialCatId = config.initialCategoryId ? String(config.initialCategoryId) : '';
    const initialSubCatId = config.initialSubCategoryId ? String(config.initialSubCategoryId) : '';
    const routes = config.routes || {};

    // Initialize TrendWear Selectbox styling (.tw-select)
    if (window.initTwSelect) {
        window.initTwSelect(document);
    }

    // Flatpickr calendar datepicker for offer dates
    if (typeof flatpickr !== 'undefined') {
        const startPicker = $('#value_from_start_date').flatpickr({
            dateFormat: 'Y-m-d',
            allowInput: true,
            monthSelectorType: 'static',
        });
        const endPicker = $('#value_from_end_date').flatpickr({
            dateFormat: 'Y-m-d',
            allowInput: true,
            monthSelectorType: 'static',
        });

        $('#value_from_start_date').next('.input-group-text').on('click', function () {
            if (startPicker) startPicker.open();
        });
        $('#value_from_end_date').next('.input-group-text').on('click', function () {
            if (endPicker) endPicker.open();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Category & Sub-Category Dynamic Rendering
    |--------------------------------------------------------------------------
    */
    function renderCategoryOptions(selectedId) {
        let catOptions = '<option value="">Select Category</option>';
        let modalOptions = '<option value="">Select Category</option>';

        categoriesData.forEach(function (cat) {
            const isCatSelected = selectedId && String(cat.id) === String(selectedId);
            const selAttr = isCatSelected ? ' selected' : '';
            catOptions += `<option value="${cat.id}"${selAttr}>${cat.name_en}</option>`;
            modalOptions += `<option value="${cat.id}"${selAttr}>${cat.name_en}</option>`;
        });

        $('#category_id').html(catOptions).trigger('change');
        $('#quick_subcat_category_id').html(modalOptions).trigger('change');
    }

    function updateSubCategories(categoryId, selectedSubId) {
        const $subSelect = $('#sub_category_id');
        $subSelect.html('<option value="">Select Sub Category</option>');

        if (!categoryId) {
            $subSelect.trigger('change');
            return;
        }

        const category = categoriesData.find(c => String(c.id) === String(categoryId));
        if (category && Array.isArray(category.sub_categories) && category.sub_categories.length > 0) {
            category.sub_categories.forEach(function (sub) {
                const isSubSelected = selectedSubId && String(sub.id) === String(selectedSubId);
                $subSelect.append(`<option value="${sub.id}"${isSubSelected ? ' selected' : ''}>${sub.name_en}</option>`);
            });
            $subSelect.trigger('change');
        } else {
            $.ajax({
                url: '/sub_categories/by-category/' + categoryId,
                type: 'GET',
                dataType: 'json',
                success: function (res) {
                    if (res.success && Array.isArray(res.data)) {
                        if (category) {
                            category.sub_categories = res.data;
                        }
                        res.data.forEach(function (sub) {
                            const isSubSelected = selectedSubId && String(sub.id) === String(selectedSubId);
                            $subSelect.append(`<option value="${sub.id}"${isSubSelected ? ' selected' : ''}>${sub.name_en}</option>`);
                        });
                    }
                    $subSelect.trigger('change');
                },
                error: function () {
                    $subSelect.trigger('change');
                }
            });
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Sizes Dynamic Rendering based on Category
    |--------------------------------------------------------------------------
    */
    const initialSizeIds = Array.isArray(config.initialSizeIds)
        ? config.initialSizeIds.map(id => Number(id))
        : [];

    function updateCategorySizes(categoryId, preSelectedIds = []) {
        const $container = $('#sizes_container');
        const $loader = $('#sizes_loading_indicator');

        if (!categoryId) {
            $loader.addClass('d-none');
            $container.html('<div class="text-muted fst-italic no-sizes-msg">Select a category to view sizes</div>');
            return;
        }

        $loader.removeClass('d-none');

        const baseUrl = routes.sizesByCategory || '/sizes/by-category';
        const url = baseUrl.replace(/\/+$/, '') + '/' + categoryId;

        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function (res) {
                $loader.addClass('d-none');
                if (res.success && Array.isArray(res.data) && res.data.length > 0) {
                    let html = '';
                    res.data.forEach(function (size) {
                        const sizeIdNum = Number(size.id);
                        const isChecked = preSelectedIds.includes(sizeIdNum) || preSelectedIds.includes(String(size.id));
                        const activeClass = isChecked ? ' active' : '';
                        const checkedAttr = isChecked ? ' checked' : '';
                        const titleAttr = size.name ? ` title="${$('<div>').text(size.name + (size.code ? ' (' + size.code + ')' : '')).html()}"` : '';
                        const codeDisplay = $('<div>').text(size.code || size.name).html();

                        html += `
                            <label class="size-pill-option${activeClass}" data-size-id="${size.id}" data-size-code="${size.code || size.name || ''}" data-size-name="${size.name || ''}"${titleAttr}>
                                <input type="checkbox" name="size[]" value="${size.id}" class="size-checkbox d-none"${checkedAttr}>
                                <span class="size-code-text">${codeDisplay}</span>
                            </label>
                        `;
                    });
                    $container.html(html);
                    renderVariantsMatrix();
                } else {
                    $container.html('<div class="text-muted fst-italic no-sizes-msg">No sizes found for this category.</div>');
                    renderVariantsMatrix();
                }
            },
            error: function () {
                $loader.addClass('d-none');
                $container.html('<div class="text-danger fst-italic no-sizes-msg">Failed to load sizes for this category.</div>');
                renderVariantsMatrix();
            }
        });
    }

    // Toggle active class on size checkbox change
    $(document).on('change', '.size-checkbox', function () {
        const $pill = $(this).closest('.size-pill-option');
        if (this.checked) {
            $pill.addClass('active');
        } else {
            $pill.removeClass('active');
        }
        renderVariantsMatrix();
    });

    // Toggle active class on color checkbox change
    $(document).on('change', '.color-checkbox', function () {
        const $item = $(this).closest('.color-swatch-item');
        if (this.checked) {
            $item.addClass('active');
        } else {
            $item.removeClass('active');
        }
        renderVariantsMatrix();
        renderColorImagesSection();
    });

    /*
    |--------------------------------------------------------------------------
    | Color-wise Product Images Management
    |--------------------------------------------------------------------------
    */
    const stagedColorFiles = {}; // colorId -> array of { file, previewUrl, is_primary }
    let existingColorImages = Array.isArray(config.existingColorImages) ? [...config.existingColorImages] : [];

    function renderColorImagesSection() {
        const selectedColors = [];
        $('#colors_container .color-checkbox:checked').each(function () {
            const $item = $(this).closest('.color-swatch-item');
            selectedColors.push({
                id: String($(this).val()),
                name: $item.attr('data-color-name') || $item.find('.color-swatch-name').text().trim(),
                colorCode: $item.attr('data-color-code') || $item.find('.color-swatch-circle').css('background-color') || '#000000'
            });
        });

        const $empty = $('#color_images_empty');
        const $tabsWrap = $('#color_images_tabs_container');
        const $nav = $('#color_images_nav');
        const $content = $('#color_images_tab_content');
        const $badge = $('#color_images_count_badge');

        $badge.text(selectedColors.length + (selectedColors.length === 1 ? ' Color' : ' Colors'));

        if (selectedColors.length === 0) {
            $empty.show();
            $tabsWrap.hide();
            $nav.empty();
            $content.empty();
            return;
        }

        $empty.hide();
        $tabsWrap.show();

        const activeTabId = $nav.find('.color-tab-pill.active').attr('data-color-id') || selectedColors[0].id;

        let navHtml = '';
        let contentHtml = '';

        selectedColors.forEach(function (color, idx) {
            const isActive = String(color.id) === String(activeTabId) || (idx === 0 && !selectedColors.some(c => String(c.id) === String(activeTabId)));
            const activeClass = isActive ? ' active' : '';

            const dbImages = existingColorImages.filter(img => String(img.color_id) === String(color.id));
            const staged = stagedColorFiles[color.id] || [];
            const totalCount = dbImages.length + staged.length;

            navHtml += `
                <li class="nav-item" role="presentation">
                    <button class="nav-link color-tab-pill${activeClass}" id="color-tab-${color.id}" data-bs-toggle="pill" data-bs-target="#color-pane-${color.id}" type="button" role="tab" data-color-id="${color.id}">
                        <span class="color-tab-dot" style="background-color: ${color.colorCode};"></span>
                        <span>${$('<div>').text(color.name).html()}</span>
                        <span class="color-tab-count">${totalCount}</span>
                    </button>
                </li>
            `;

            contentHtml += `
                <div class="tab-pane fade${isActive ? ' show active' : ''}" id="color-pane-${color.id}" role="tabpanel" data-color-id="${color.id}">
                    <div class="color-upload-zone mb-3" data-color-id="${color.id}">
                        <input type="file" class="d-none color-file-input" data-color-id="${color.id}" multiple accept="image/jpeg,image/png,image/webp">
                        <i class="ti ti-photo-plus fs-2 text-primary mb-1 d-block"></i>
                        <h6 class="mb-1 text-heading">Upload ${$('<div>').text(color.name).html()} Images</h6>
                        <p class="text-muted small mb-0">Drag & drop or <span class="text-primary fw-medium">click to browse</span> (JPG, PNG, WEBP)</p>
                    </div>

                    <div class="color-image-grid" id="color_grid_${color.id}">
                        <!-- Images rendered dynamically -->
                    </div>
                </div>
            `;
        });

        $nav.html(navHtml);
        $content.html(contentHtml);

        selectedColors.forEach(function (color) {
            renderColorGrid(color.id);
        });
    }

    function renderColorGrid(colorId) {
        const $grid = $(`#color_grid_${colorId}`);
        const dbImages = existingColorImages.filter(img => String(img.color_id) === String(colorId));
        const staged = stagedColorFiles[colorId] || [];

        let gridHtml = '';

        dbImages.forEach(function (img) {
            const primaryBadge = img.is_primary
                ? '<span class="color-image-card__badge">Primary</span>'
                : '';
            const primaryBtn = !img.is_primary
                ? `<button type="button" class="color-image-card__btn btn-set-primary-color-img" data-image-id="${img.id}" data-color-id="${colorId}" title="Set as Primary">
                    <i class="ti ti-star"></i> Primary
                   </button>`
                : '';

            gridHtml += `
                <div class="color-image-card ${img.is_primary ? 'is-primary' : ''}" data-image-id="${img.id}">
                    ${primaryBadge}
                    <img src="${img.url}" alt="${img.file_name || 'Color image'}">
                    <div class="color-image-card__actions">
                        ${primaryBtn}
                        <button type="button" class="color-image-card__btn text-danger btn-delete-db-color-img" data-image-id="${img.id}" data-color-id="${colorId}" title="Delete image">
                            <i class="ti ti-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        });

        staged.forEach(function (item, idx) {
            const primaryBadge = item.is_primary
                ? '<span class="color-image-card__badge bg-warning">New Primary</span>'
                : '<span class="color-image-card__badge bg-secondary">New</span>';

            const primaryBtn = !item.is_primary
                ? `<button type="button" class="color-image-card__btn btn-set-staged-primary" data-index="${idx}" data-color-id="${colorId}" title="Set as Primary">
                    <i class="ti ti-star"></i> Primary
                   </button>`
                : '';

            gridHtml += `
                <div class="color-image-card ${item.is_primary ? 'is-primary' : ''}" data-staged-index="${idx}">
                    ${primaryBadge}
                    <img src="${item.previewUrl}" alt="Staged image">
                    <div class="color-image-card__actions">
                        ${primaryBtn}
                        <button type="button" class="color-image-card__btn text-danger btn-remove-staged-color-img" data-index="${idx}" data-color-id="${colorId}" title="Remove image">
                            <i class="ti ti-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        });

        if (dbImages.length === 0 && staged.length === 0) {
            gridHtml = '<div class="text-muted small fst-italic py-3 text-center w-100 col-span-full">No images uploaded for this color yet.</div>';
        }

        $grid.html(gridHtml);

        const totalCount = dbImages.length + staged.length;
        $(`#color-tab-${colorId} .color-tab-count`).text(totalCount);
    }

    $(document).on('click', '.color-upload-zone', function (e) {
        if ($(e.target).is('.color-file-input')) return;
        $(this).find('.color-file-input').trigger('click');
    });

    $(document).on('change', '.color-file-input', function () {
        const colorId = $(this).attr('data-color-id');
        const files = Array.from(this.files || []);
        if (files.length === 0) return;

        if (!stagedColorFiles[colorId]) {
            stagedColorFiles[colorId] = [];
        }

        const hasAnyPrimary = existingColorImages.some(img => String(img.color_id) === String(colorId) && img.is_primary)
            || stagedColorFiles[colorId].some(f => f.is_primary);

        let filesRead = 0;
        files.forEach(function (file, fIdx) {
            const reader = new FileReader();
            reader.onload = function (event) {
                const isPrimary = !hasAnyPrimary && fIdx === 0 && stagedColorFiles[colorId].length === 0;
                stagedColorFiles[colorId].push({
                    file: file,
                    previewUrl: event.target.result,
                    is_primary: isPrimary
                });

                filesRead++;
                if (filesRead === files.length) {
                    renderColorGrid(colorId);
                }
            };
            reader.readAsDataURL(file);
        });

        $(this).val('');
    });

    $(document).on('click', '.btn-delete-db-color-img', function (e) {
        e.stopPropagation();
        const imageId = $(this).attr('data-image-id');
        const colorId = $(this).attr('data-color-id');
        const itemId = config.itemId || $('#item_master_id').val();

        if (!itemId || !imageId) return;

        Swal.fire({
            title: 'Delete Image?',
            text: 'Are you sure you want to remove this color image?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            customClass: {
                confirmButton: 'btn btn-danger me-2',
                cancelButton: 'btn btn-label-secondary'
            },
            buttonsStyling: false
        }).then(function (result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/item_master/${itemId}/color-image/delete/${imageId}`,
                    type: 'POST',
                    dataType: 'json',
                    success: function (res) {
                        if (res.success) {
                            existingColorImages = existingColorImages.filter(img => String(img.id) !== String(imageId));
                            renderColorGrid(colorId);
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted',
                                text: res.message || 'Image removed.',
                                timer: 1500,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to delete color image.'
                        });
                    }
                });
            }
        });
    });

    $(document).on('click', '.btn-set-primary-color-img', function (e) {
        e.stopPropagation();
        const imageId = $(this).attr('data-image-id');
        const colorId = $(this).attr('data-color-id');
        const itemId = config.itemId || $('#item_master_id').val();

        if (!itemId || !imageId) return;

        $.ajax({
            url: `/item_master/${itemId}/color-image/set-primary/${imageId}`,
            type: 'POST',
            dataType: 'json',
            success: function (res) {
                if (res.success) {
                    existingColorImages.forEach(img => {
                        if (String(img.color_id) === String(colorId)) {
                            img.is_primary = (String(img.id) === String(imageId));
                        }
                    });
                    if (stagedColorFiles[colorId]) {
                        stagedColorFiles[colorId].forEach(s => s.is_primary = false);
                    }
                    renderColorGrid(colorId);
                }
            }
        });
    });

    $(document).on('click', '.btn-remove-staged-color-img', function (e) {
        e.stopPropagation();
        const colorId = $(this).attr('data-color-id');
        const idx = parseInt($(this).attr('data-index'), 10);
        if (stagedColorFiles[colorId] && stagedColorFiles[colorId][idx]) {
            const wasPrimary = stagedColorFiles[colorId][idx].is_primary;
            stagedColorFiles[colorId].splice(idx, 1);
            if (wasPrimary && stagedColorFiles[colorId].length > 0) {
                stagedColorFiles[colorId][0].is_primary = true;
            }
            renderColorGrid(colorId);
        }
    });

    $(document).on('click', '.btn-set-staged-primary', function (e) {
        e.stopPropagation();
        const colorId = $(this).attr('data-color-id');
        const idx = parseInt($(this).attr('data-index'), 10);

        existingColorImages.forEach(img => {
            if (String(img.color_id) === String(colorId)) {
                img.is_primary = false;
            }
        });
        if (stagedColorFiles[colorId]) {
            stagedColorFiles[colorId].forEach((item, i) => {
                item.is_primary = (i === idx);
            });
        }
        renderColorGrid(colorId);
    });

    /*
    |--------------------------------------------------------------------------
    | Variant Pricing & SKU Matrix Logic
    |--------------------------------------------------------------------------
    */
    function getColorShortCode(colorName) {
        if (!colorName) return 'CLR';
        const name = colorName.trim().toLowerCase();
        const map = {
            'black': 'BK',
            'white': 'WH',
            'red': 'RD',
            'blue': 'BL',
            'green': 'GR',
            'grey': 'GY',
            'gray': 'GY',
            'yellow': 'YL',
            'navy': 'NV',
            'navy blue': 'NV',
            'pink': 'PK',
            'orange': 'OR',
            'brown': 'BR',
            'beige': 'BG',
            'purple': 'PR',
            'maroon': 'MR',
            'olive': 'OL',
            'cyan': 'CY',
            'teal': 'TL',
            'gold': 'GLD',
            'silver': 'SLV'
        };
        if (map[name]) {
            return map[name];
        }
        const clean = colorName.replace(/[^a-zA-Z0-9]/g, '').toUpperCase();
        return clean.substring(0, 2) || 'CL';
    }

    function getBaseItemCode() {
        const rawCode = ($('#itemcodeId').val() || $('#sku').val() || '1').trim();
        if (!isNaN(rawCode) && rawCode !== '') {
            return 'TW' + String(rawCode).padStart(3, '0');
        }
        return rawCode.toUpperCase() || 'TW001';
    }

    function renderVariantsMatrix() {
        const $table = $('#variants_matrix_table');
        const $tbody = $('#variants_matrix_tbody');
        const $empty = $('#variants_empty_state');

        // Capture existing input values in DOM before rerender
        const existingValues = {};
        $tbody.find('tr').each(function () {
            const key = $(this).attr('data-combo-key');
            if (key) {
                existingValues[key] = {
                    sku: $(this).find('.variant-sku-input').val(),
                    cost_price: $(this).find('.variant-cost-input').val(),
                    selling_price: $(this).find('.variant-selling-input').val(),
                    min_retail_price: $(this).find('.variant-minretail-input').val(),
                    offer_price: $(this).find('.variant-offer-input').val(),
                    barcode: $(this).find('.variant-barcode-input').val(),
                    status: $(this).find('.variant-status-toggle').is(':checked') ? 1 : 0
                };
            }
        });

        // Also check initial saved variants from window.ItemMasterConfig.initialVariants
        if (config.initialVariants && Array.isArray(config.initialVariants)) {
            config.initialVariants.forEach(function (iv) {
                const key = `s_${iv.size_id || 0}_c_${iv.color_id || 0}`;
                if (!existingValues[key]) {
                    existingValues[key] = {
                        sku: iv.sku,
                        cost_price: iv.cost_price,
                        selling_price: iv.selling_price,
                        min_retail_price: iv.min_retail_price,
                        offer_price: iv.offer_price,
                        barcode: iv.barcode,
                        status: iv.status !== undefined ? iv.status : 1
                    };
                }
            });
        }

        const selectedSizes = [];
        $('#sizes_container .size-checkbox:checked').each(function () {
            const $pill = $(this).closest('.size-pill-option');
            selectedSizes.push({
                id: $(this).val(),
                code: $pill.attr('data-size-code') || $pill.find('.size-code-text').text().trim(),
                name: $pill.attr('data-size-name') || $pill.find('.size-code-text').text().trim()
            });
        });

        const selectedColors = [];
        $('#colors_container .color-checkbox:checked').each(function () {
            const $item = $(this).closest('.color-swatch-item');
            selectedColors.push({
                id: $(this).val(),
                name: $item.attr('data-color-name') || $item.find('.color-swatch-name').text().trim(),
                colorCode: $item.attr('data-color-code') || $item.find('.color-swatch-circle').css('background-color') || '#000000'
            });
        });

        const combinations = [];
        if (selectedSizes.length > 0 && selectedColors.length > 0) {
            selectedSizes.forEach(function (s) {
                selectedColors.forEach(function (c) {
                    combinations.push({ size: s, color: c });
                });
            });
        } else if (selectedSizes.length > 0) {
            selectedSizes.forEach(function (s) {
                combinations.push({ size: s, color: null });
            });
        } else if (selectedColors.length > 0) {
            selectedColors.forEach(function (c) {
                combinations.push({ size: null, color: c });
            });
        }

        if (combinations.length === 0) {
            $table.hide();
            $tbody.empty();
            $empty.show();
            $('#variant_count_badge').hide();
            return;
        }

        $('#variant_count_badge').text(combinations.length + (combinations.length === 1 ? ' Variant' : ' Variants')).show();

        const defaultCost = $('#cost_price').val() ? $('#cost_price').val().trim() : '';
        const defaultSelling = $('#selling_price').val() ? $('#selling_price').val().trim() : '';
        const defaultMinRetail = $('#itemMinRetailPrice').val() ? $('#itemMinRetailPrice').val().trim() : '';
        const defaultOffer = $('#offer_price').val() ? $('#offer_price').val().trim() : '';
        const baseCode = getBaseItemCode();

        let html = '';
        combinations.forEach(function (combo, idx) {
            const sizeId = combo.size ? combo.size.id : '';
            const colorId = combo.color ? combo.color.id : '';
            const key = `s_${sizeId || 0}_c_${colorId || 0}`;

            const existing = existingValues[key] || {};

            let autoSku = '';
            const parts = [baseCode];
            if (combo.size && combo.size.code) {
                parts.push(combo.size.code);
            }
            if (combo.color && combo.color.name) {
                parts.push(getColorShortCode(combo.color.name));
            }
            autoSku = parts.join('-');

            const skuVal = existing.sku !== undefined ? existing.sku : autoSku;
            const costVal = existing.cost_price !== undefined ? existing.cost_price : defaultCost;
            const sellVal = existing.selling_price !== undefined ? existing.selling_price : defaultSelling;
            const minRetailVal = existing.min_retail_price !== undefined ? existing.min_retail_price : defaultMinRetail;
            const offerVal = existing.offer_price !== undefined ? existing.offer_price : defaultOffer;
            const barcodeVal = existing.barcode !== undefined ? existing.barcode : '';
            const statusVal = existing.status !== undefined ? (existing.status == 1 || existing.status === true) : true;

            const sizeDisplay = combo.size
                ? `<span class="badge bg-label-dark font-monospace fw-bold px-2 py-1 border shadow-xs">${$('<div>').text(combo.size.code).html()}</span>`
                : '<span class="text-muted small">-</span>';

            const colorDisplay = combo.color
                ? `<div class="d-flex align-items-center gap-1">
                    <span class="rounded-circle border shadow-xs d-inline-block" style="width: 14px; height: 14px; background-color: ${combo.color.colorCode}; flex-shrink: 0;"></span>
                    <span class="fw-semibold text-heading small text-truncate" style="max-width: 80px;" title="${$('<div>').text(combo.color.name).html()}">${$('<div>').text(combo.color.name).html()}</span>
                   </div>`
                : '<span class="text-muted small">-</span>';

            html += `
                <tr data-combo-key="${key}">
                    <td>
                        ${sizeDisplay}
                        <input type="hidden" name="variants[${idx}][size_id]" value="${sizeId}">
                    </td>
                    <td>
                        ${colorDisplay}
                        <input type="hidden" name="variants[${idx}][color_id]" value="${colorId}">
                    </td>
                    <td>
                        <input type="text" name="variants[${idx}][sku]" class="form-control form-control-sm variant-sku-input" value="${$('<div>').text(skuVal).html()}" placeholder="SKU">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" name="variants[${idx}][cost_price]" class="form-control form-control-sm variant-cost-input text-end" value="${costVal}" placeholder="0.00">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" name="variants[${idx}][selling_price]" class="form-control form-control-sm variant-selling-input text-end text-primary fw-semibold" value="${sellVal}" placeholder="0.00">
                        <small class="text-danger variant-price-error d-none" style="font-size: 10px;">Selling &lt; Cost</small>
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" name="variants[${idx}][min_retail_price]" class="form-control form-control-sm variant-minretail-input text-end" value="${minRetailVal}" placeholder="0.00">
                    </td>
                    <td>
                        <input type="number" step="0.01" min="0" name="variants[${idx}][offer_price]" class="form-control form-control-sm variant-offer-input text-end" value="${offerVal}" placeholder="0.00">
                    </td>
                    <td class="text-center">
                        <span class="badge bg-label-secondary variant-margin-badge">-</span>
                    </td>
                    <td>
                        <input type="text" name="variants[${idx}][barcode]" class="form-control form-control-sm variant-barcode-input" value="${$('<div>').text(barcodeVal).html()}" placeholder="Barcode">
                    </td>
                    <td class="text-center">
                        <div class="form-check form-switch d-inline-block m-0">
                            <input class="form-check-input variant-status-toggle" type="checkbox" name="variants[${idx}][status]" value="1" ${statusVal ? 'checked' : ''}>
                        </div>
                    </td>
                </tr>
            `;
        });

        $tbody.html(html);
        $empty.hide();
        $table.show();

        const $scrollWrap = $table.closest('.variant-matrix-scroll');
        if ($scrollWrap.length) {
            const $rows = $tbody.find('tr');
            if ($rows.length > 5) {
                const headerHeight = $table.find('thead').outerHeight() || 42;
                let fiveRowsHeight = 0;
                $rows.slice(0, 5).each(function () {
                    fiveRowsHeight += $(this).outerHeight() || 56;
                });
                $scrollWrap.css('max-height', (headerHeight + fiveRowsHeight) + 'px');
            } else {
                $scrollWrap.css('max-height', 'none');
            }
        }

        validateVariantPrices();
    }

    function validateVariantPrices() {
        let hasError = false;
        $('#variants_matrix_tbody tr').each(function () {
            const cost = parseFloat($(this).find('.variant-cost-input').val());
            const sell = parseFloat($(this).find('.variant-selling-input').val());
            const $sellInput = $(this).find('.variant-selling-input');
            const $err = $(this).find('.variant-price-error');
            const $marginBadge = $(this).find('.variant-margin-badge');

            if (!isNaN(cost) && !isNaN(sell)) {
                const diff = sell - cost;
                const pct = cost > 0 ? ((diff / cost) * 100).toFixed(0) : 0;

                if (diff < 0) {
                    $sellInput.addClass('is-invalid');
                    $err.removeClass('d-none');
                    $marginBadge.removeClass('bg-label-success bg-label-secondary').addClass('bg-label-danger').text(diff.toFixed(2));
                    hasError = true;
                } else {
                    $sellInput.removeClass('is-invalid');
                    $err.addClass('d-none');
                    $marginBadge.removeClass('bg-label-danger bg-label-secondary').addClass('bg-label-success').text('+' + diff.toFixed(2) + ' (' + pct + '%)');
                }
            } else {
                $sellInput.removeClass('is-invalid');
                $err.addClass('d-none');
                $marginBadge.removeClass('bg-label-danger bg-label-success').addClass('bg-label-secondary').text('-');
            }
        });
        return !hasError;
    }

    $(document).on('input change blur', '.variant-cost-input, .variant-selling-input', function () {
        validateVariantPrices();
    });

    $('#btn_sync_base_prices').on('click', function () {
        const baseCost = $('#cost_price').val();
        const baseSell = $('#selling_price').val();
        const baseMinRetail = $('#itemMinRetailPrice').val();
        const baseOffer = $('#offer_price').val();

        if (baseCost !== undefined && baseCost !== '') {
            $('.variant-cost-input').val(baseCost);
        }
        if (baseSell !== undefined && baseSell !== '') {
            $('.variant-selling-input').val(baseSell);
        }
        if (baseMinRetail !== undefined && baseMinRetail !== '') {
            $('.variant-minretail-input').val(baseMinRetail);
        }
        if (baseOffer !== undefined && baseOffer !== '') {
            $('.variant-offer-input').val(baseOffer);
        }
        validateVariantPrices();
    });

    $('#btn_generate_skus').on('click', function () {
        const baseCode = getBaseItemCode();
        $('#variants_matrix_tbody tr').each(function () {
            const sizeText = $(this).find('td:nth-child(1) .badge').text().trim();
            const colorText = $(this).find('td:nth-child(2) .text-heading').text().trim();

            const parts = [baseCode];
            if (sizeText && sizeText !== '-') {
                parts.push(sizeText);
            }
            if (colorText && colorText !== '-') {
                parts.push(getColorShortCode(colorText));
            }
            $(this).find('.variant-sku-input').val(parts.join('-'));
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Dynamic Product Attributes Logic
    |--------------------------------------------------------------------------
    */
    function updateDynamicAttributes(categoryId) {
        let categoryType = 'all';
        let categoryName = '';

        if (categoryId) {
            const category = categoriesData.find(c => String(c.id) === String(categoryId));
            categoryName = category ? (category.name_en || '') : ($('#category_id option:selected').text() || '');
            const lower = categoryName.toLowerCase();

            if (lower.includes('shoe') || lower.includes('footwear')) {
                categoryType = 'footwear';
            } else if (lower.includes('accessor')) {
                categoryType = 'accessories';
            } else if (
                lower.includes('men') ||
                lower.includes('women') ||
                lower.includes('kid') ||
                lower.includes('cloth') ||
                lower.includes('apparel')
            ) {
                categoryType = 'clothing';
            }
        }

        const labelMap = {
            'clothing': 'Clothing',
            'footwear': 'Footwear & Shoes',
            'accessories': 'Accessories',
            'all': 'All Categories'
        };
        $('#attr_category_label').text(labelMap[categoryType] || categoryName || 'All Categories');

        let visibleCount = 0;
        $('#product_attributes_container .attribute-field-wrap').each(function () {
            const attrType = $(this).attr('data-category-type') || 'all';
            if (attrType === categoryType || attrType === 'all') {
                $(this).show();
                visibleCount++;
            } else {
                $(this).hide();
            }
        });

        if (visibleCount === 0) {
            $('#no_attributes_msg').removeClass('d-none');
        } else {
            $('#no_attributes_msg').addClass('d-none');
        }
    }

    if (initialCatId) {
        updateSubCategories(initialCatId, initialSubCatId);
        updateDynamicAttributes(initialCatId);
        if ($('#sizes_container .size-pill-option').length === 0) {
            updateCategorySizes(initialCatId, initialSizeIds);
        } else {
            renderVariantsMatrix();
        }
    } else {
        renderVariantsMatrix();
        updateDynamicAttributes('');
    }
    renderColorImagesSection();

    $('#category_id').on('change', function () {
        const catId = $(this).val();
        updateSubCategories(catId);
        updateDynamicAttributes(catId);
        const preSelect = (String(catId) === String(initialCatId)) ? initialSizeIds : [];
        updateCategorySizes(catId, preSelect);
    });

    /*
    |--------------------------------------------------------------------------
    | Price Relationship Validation (Selling Price >= Cost Price)
    |--------------------------------------------------------------------------
    */
    function validateCostAndSellingPrice() {
        const costVal = $('#cost_price').val() ? $('#cost_price').val().trim() : '';
        const sellingVal = $('#selling_price').val() ? $('#selling_price').val().trim() : '';

        if (costVal !== '' && !isNaN(costVal)) {
            const costPrice = parseFloat(costVal);
            $('#selling_price').attr('min', costPrice >= 0 ? costPrice : 0);

            if (sellingVal !== '' && !isNaN(sellingVal)) {
                const sellingPrice = parseFloat(sellingVal);
                if (sellingPrice < costPrice) {
                    $('#selling_price').addClass('is-invalid');
                    $('.selling_price_error').text('Selling price cannot be less than cost price (' + costPrice.toFixed(2) + ').');
                    return false;
                } else {
                    $('#selling_price').removeClass('is-invalid');
                    $('.selling_price_error').text('');
                    return true;
                }
            }
        } else {
            $('#selling_price').removeAttr('min');
            if ($('#selling_price').hasClass('is-invalid') && $('.selling_price_error').text().includes('cost price')) {
                $('#selling_price').removeClass('is-invalid');
                $('.selling_price_error').text('');
            }
        }
        return true;
    }

    $('#cost_price, #selling_price').on('input change blur', function () {
        validateCostAndSellingPrice();
    });

    /*
    |--------------------------------------------------------------------------
    | Offer Product Toggle
    |--------------------------------------------------------------------------
    */
    $('#offer_product_status').on('change', function () {
        if ($(this).is(':checked')) {
            $('#offer_date_range_box').slideDown();
        } else {
            $('#offer_date_range_box').slideUp();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | Master Image Upload & Preview
    |--------------------------------------------------------------------------
    */
    $('#btnBrowse, #item_master_image_upload_form').on('click', function (e) {
        if ($(e.target).is('#master_image')) return;
        $('#master_image').trigger('click');
    });

    $('#master_image').on('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                $('#lab_item_preview_container').html(`
                    <div class="position-relative d-inline-block">
                        <img src="${e.target.result}" class="rounded border" style="width: 100px; height: 100px; object-fit: cover;">
                        <button type="button" class="btn btn-danger btn-xs position-absolute top-0 end-0 p-1 rounded-circle" id="clear_master_image" style="transform: translate(25%, -25%);" title="Clear image">
                            <i class="ti ti-x ti-xs"></i>
                        </button>
                    </div>
                `);
                $('#lab_item_preview_wrapper').slideDown();
            };
            reader.readAsDataURL(file);
        }
    });

    $(document).on('click', '#clear_master_image', function () {
        $('#master_image').val('');
        $('#lab_item_preview_container').empty();
        $('#lab_item_preview_wrapper').slideUp();
    });

    /*
    |--------------------------------------------------------------------------
    | Sub Images Upload & Preview
    |--------------------------------------------------------------------------
    */
    $('#btnBrowseSub, #item_sub_image_upload_form').on('click', function (e) {
        if ($(e.target).is('#sub_images')) return;
        $('#sub_images').trigger('click');
    });

    $('#sub_images').on('change', function () {
        const files = this.files;
        if (files && files.length > 0) {
            $('#sub_item_preview_wrapper').slideDown();
            Array.from(files).forEach(function (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    $('#sub_item_preview_container').append(`
                        <div class="position-relative new-sub-preview">
                            <img src="${e.target.result}" class="rounded border" style="width: 75px; height: 75px; object-fit: cover;">
                        </div>
                    `);
                };
                reader.readAsDataURL(file);
            });
        }
    });

    // Delete existing sub media
    $(document).on('click', '.remove-sub-media-btn', function () {
        const $card = $(this).closest('.existing-sub-media');
        const mediaId = $(this).data('media-id');
        const itemId = $('#item_master_id').val();

        if (!itemId || !mediaId) return;

        Swal.fire({
            title: 'Delete Image?',
            text: 'Are you sure you want to remove this gallery image?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete',
            customClass: {
                confirmButton: 'btn btn-primary me-2',
                cancelButton: 'btn btn-label-secondary',
            },
            buttonsStyling: false,
        }).then(function (result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/item_master/${itemId}/media/delete/${mediaId}`,
                    type: 'POST',
                    dataType: 'json',
                    success: function (res) {
                        if (res.success) {
                            $card.fadeOut(300, function () {
                                $(this).remove();
                            });
                        }
                    }
                });
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Quick Add Category Modal
    |--------------------------------------------------------------------------
    */
    $('#quickCategoryModal').on('show.bs.modal', function () {
        $('#quick_category_form')[0].reset();
        $('#quick_category_form .error-text').text('');
        $('#quick_category_form .form-control').removeClass('is-invalid');
    });

    $('#quick_category_form').on('submit', function (e) {
        e.preventDefault();
        const $btn = $('#saveQuickCategoryBtn');
        const originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');
        $('#quick_category_form .error-text').text('');
        $('#quick_category_form .form-control').removeClass('is-invalid');

        const formData = new FormData(this);
        const url = routes.categoriesStore || '/categories/store';

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $btn.prop('disabled', false).html(originalHtml);
                if (response.success) {
                    const newCatId = response.id || response.data?.id;
                    const newCategory = {
                        id: newCatId,
                        name_en: response.data?.name_en || $('#quick_cat_name_en').val(),
                        name_ar: response.data?.name_ar || $('#quick_cat_name_ar').val(),
                        sub_categories: []
                    };
                    categoriesData.push(newCategory);
                    renderCategoryOptions(newCategory.id);
                    $('#category_id').val(newCategory.id).trigger('change');

                    const modalEl = document.getElementById('quickCategoryModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) {
                        modal.hide();
                    }

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message || 'Category created successfully.',
                            timer: 2000,
                            showConfirmButton: false,
                        });
                    }
                }
            },
            error: function (xhr) {
                $btn.prop('disabled', false).html(originalHtml);
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors || {};
                    if (errors.name_en) {
                        $('#quick_cat_name_en').addClass('is-invalid');
                        $('.quick_cat_name_en_error').text(errors.name_en[0]);
                    }
                    if (errors.name_ar) {
                        $('#quick_cat_name_ar').addClass('is-invalid');
                        $('.quick_cat_name_ar_error').text(errors.name_ar[0]);
                    }
                    if (errors.image) {
                        $('#quick_cat_image').addClass('is-invalid');
                        $('.quick_cat_image_error').text(errors.image[0]);
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to create category. Please try again.',
                        });
                    }
                }
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Quick Add Sub Category Modal
    |--------------------------------------------------------------------------
    */
    $('#quickSubCategoryModal').on('show.bs.modal', function () {
        $('#quick_sub_category_form')[0].reset();
        $('#quick_sub_category_form .error-text').text('');
        $('#quick_sub_category_form .form-control, #quick_sub_category_form .form-select').removeClass('is-invalid');
        const currentCat = $('#category_id').val();
        if (currentCat) {
            $('#quick_subcat_category_id').val(currentCat).trigger('change');
        }
    });

    $('#quick_sub_category_form').on('submit', function (e) {
        e.preventDefault();
        const $btn = $('#saveQuickSubCategoryBtn');
        const originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');
        $('#quick_sub_category_form .error-text').text('');
        $('#quick_sub_category_form .form-control, #quick_sub_category_form .form-select').removeClass('is-invalid');

        const formData = new FormData(this);
        const selectedCatId = $('#quick_subcat_category_id').val();
        const subNameEn = $('#quick_subcat_name_en').val();
        const subNameAr = $('#quick_subcat_name_ar').val();
        const url = routes.subCategoriesStore || '/sub_categories/store';

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $btn.prop('disabled', false).html(originalHtml);
                if (response.success) {
                    const newSubId = response.id || response.data?.id;
                    const newSub = {
                        id: newSubId,
                        category_id: selectedCatId,
                        name_en: response.data?.name_en || subNameEn,
                        name_ar: response.data?.name_ar || subNameAr,
                    };

                    let catObj = categoriesData.find(c => String(c.id) === String(selectedCatId));
                    if (catObj) {
                        if (!Array.isArray(catObj.sub_categories)) {
                            catObj.sub_categories = [];
                        }
                        catObj.sub_categories.push(newSub);
                    }

                    $('#category_id').val(selectedCatId).trigger('change');
                    updateSubCategories(selectedCatId, newSubId);

                    const modalEl = document.getElementById('quickSubCategoryModal');
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) {
                        modal.hide();
                    }

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message || 'Sub category created successfully.',
                            timer: 2000,
                            showConfirmButton: false,
                        });
                    }
                }
            },
            error: function (xhr) {
                $btn.prop('disabled', false).html(originalHtml);
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors || {};
                    if (errors.category_id) {
                        $('#quick_subcat_category_id').addClass('is-invalid');
                        $('.quick_subcat_category_id_error').text(errors.category_id[0]);
                    }
                    if (errors.name_en) {
                        $('#quick_subcat_name_en').addClass('is-invalid');
                        $('.quick_subcat_name_en_error').text(errors.name_en[0]);
                    }
                    if (errors.name_ar) {
                        $('#quick_subcat_name_ar').addClass('is-invalid');
                        $('.quick_subcat_name_ar_error').text(errors.name_ar[0]);
                    }
                    if (errors.image) {
                        $('#quick_subcat_image').addClass('is-invalid');
                        $('.quick_subcat_image_error').text(errors.image[0]);
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to create sub category. Please try again.',
                        });
                    }
                }
            }
        });
    });

    /*
    |--------------------------------------------------------------------------
    | Shipping & Return Logic
    |--------------------------------------------------------------------------
    */
    $('#is_return_eligible').on('change', function () {
        if ($(this).is(':checked')) {
            $('#return_period_wrap').slideDown();
        } else {
            $('#return_period_wrap').slideUp();
        }
    });

    /*
    |--------------------------------------------------------------------------
    | SEO & URL Slug Auto Generation
    |--------------------------------------------------------------------------
    */
    function slugify(text) {
        return text
            .toString()
            .toLowerCase()
            .trim()
            .replace(/\s+/g, '-')
            .replace(/[^\w\-]+/g, '')
            .replace(/\-\-+/g, '-')
            .replace(/^-+/, '')
            .replace(/-+$/, '');
    }

    let slugManuallyEdited = Boolean($('#slug').val());

    $('#itemName_en').on('input', function () {
        const title = $(this).val();
        if (!slugManuallyEdited || !$('#slug').val()) {
            const generated = slugify(title);
            $('#slug').val(generated);
            $('#slug_preview').text(generated || 'product-slug');
        }
        if (!$('#seo_title').val()) {
            $('#seo_title').val(title).trigger('input');
        }
    });

    $('#btn_generate_slug').on('click', function () {
        const title = $('#itemName_en').val() || '';
        const generated = slugify(title);
        $('#slug').val(generated);
        $('#slug_preview').text(generated || 'product-slug');
        slugManuallyEdited = true;
    });

    $('#slug').on('input', function () {
        slugManuallyEdited = true;
        const val = slugify($(this).val());
        $('#slug_preview').text(val || 'product-slug');
    });

    function updateCharCount($input, $countDisplay, max) {
        const len = ($input.val() || '').length;
        $countDisplay.text(len + '/' + max);
        if (len > max) {
            $countDisplay.addClass('text-danger');
        } else {
            $countDisplay.removeClass('text-danger');
        }
    }

    $('#seo_title').on('input', function () {
        updateCharCount($(this), $('#seo_title_count'), 255);
    });
    $('#meta_description').on('input', function () {
        updateCharCount($(this), $('#meta_desc_count'), 500);
    });

    updateCharCount($('#seo_title'), $('#seo_title_count'), 255);
    updateCharCount($('#meta_description'), $('#meta_desc_count'), 500);

    /*
    |--------------------------------------------------------------------------
    | Main Form Submit (Create & Update)
    |--------------------------------------------------------------------------
    */
    $('#item_master').on('submit', function (e) {
        e.preventDefault();

        const $btn = $('#saveItemMasterButton');
        const originalHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');

        $('.error-text').text('');
        $('.form-control, .form-select').removeClass('is-invalid');
        $('#skuError').addClass('d-none');

        const itemId = $('#item_master_id').val();
        const submitUrl = itemId
            ? ('/item_master/update/' + itemId)
            : (routes.itemMasterStore || '/item_master/store');

        const costVal = $('#cost_price').val() ? $('#cost_price').val().trim() : '';
        const sellingVal = $('#selling_price').val() ? $('#selling_price').val().trim() : '';

        if (costVal !== '' && !isNaN(costVal)) {
            const costPrice = parseFloat(costVal);
            const sellingPrice = parseFloat(sellingVal);

            if (costPrice > 0 && (sellingVal === '' || isNaN(sellingPrice))) {
                $('#selling_price').addClass('is-invalid').focus();
                $('.selling_price_error').text('Selling price is required and must be greater than or equal to cost price (' + costPrice.toFixed(2) + ').');
                $btn.prop('disabled', false).html(originalHtml);
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Selling Price',
                    text: 'Please enter a selling price that is greater than or equal to the cost price.',
                    customClass: { confirmButton: 'btn btn-primary' },
                    buttonsStyling: false,
                });
                return;
            }

            if (!isNaN(sellingPrice) && sellingPrice < costPrice) {
                $('#selling_price').addClass('is-invalid').focus();
                $('.selling_price_error').text('Selling price cannot be less than cost price (' + costPrice.toFixed(2) + ').');
                $btn.prop('disabled', false).html(originalHtml);
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Selling Price',
                    text: 'Selling price cannot be less than cost price (' + costPrice.toFixed(2) + ').',
                    customClass: { confirmButton: 'btn btn-primary' },
                    buttonsStyling: false,
                });
                return;
            }
        }

        if (!validateVariantPrices()) {
            $btn.prop('disabled', false).html(originalHtml);
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Variant Pricing',
                text: 'One or more variants have a selling price lower than their cost price. Please fix them before saving.',
                customClass: { confirmButton: 'btn btn-primary' },
                buttonsStyling: false,
            });
            return;
        }

        const formData = new FormData(this);

        // Append staged color-wise images
        for (const [colorId, fileList] of Object.entries(stagedColorFiles)) {
            if (Array.isArray(fileList)) {
                fileList.forEach(function (item) {
                    if (item.file) {
                        formData.append(`color_images[${colorId}][]`, item.file);
                    }
                });
            }
        }

        $.ajax({
            url: submitUrl,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $btn.prop('disabled', false).html(originalHtml);
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message || 'Item Master saved successfully.',
                        timer: 1500,
                        showConfirmButton: false,
                    }).then(function () {
                        window.location.href = response.redirect || routes.itemMasterIndex || '/item_master';
                    });
                }
            },
            error: function (xhr) {
                $btn.prop('disabled', false).html(originalHtml);

                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors || {};

                    const fieldMapping = {
                        'sku': '#sku',
                        'itemcodeId': '#itemcodeId',
                        'item_code': '#itemcodeId',
                        'item_ref_code': '#item_ref_code',
                        'itemName_en': '#itemName_en',
                        'name_en': '#itemName_en',
                        'itemName_ar': '#itemName_ar',
                        'name_ar': '#itemName_ar',
                        'category_id': '#category_id',
                        'sub_category_id': '#sub_category_id',
                        'brand_id': '#brand_id',
                        'brand': '#brand_id',
                        'size': '#sizes_container',
                        'colors': '#colors_container',
                        'color': '#colors_container',
                        'variants': '#variants_matrix_table',
                        'itemMinRetailPrice': '#itemMinRetailPrice',
                        'min_retail_price': '#itemMinRetailPrice',
                        'itemProfitLevel': '#itemProfitLevel',
                        'profit_level': '#itemProfitLevel',
                        'itemMinimunQty': '#itemMinimunQty',
                        'itenMinimunQty': '#itemMinimunQty',
                        'min_qty': '#itemMinimunQty',
                        'itemReorderQty': '#itemReorderQty',
                        'reorder_qty': '#itemReorderQty',
                        'itemMaximunQty': '#itemMaximunQty',
                        'max_qty': '#itemMaximunQty',
                        'itemDescription': '#itemDescription',
                        'description_en': '#itemDescription',
                        'itemDescriptionAr': '#itemDescriptionAr',
                        'description_ar': '#itemDescriptionAr',
                        'itemNote': '#itemNote',
                        'note': '#itemNote',
                        'itemTests': '#itemTests',
                        'tests': '#itemTests',
                        'itemSample': '#itemSample',
                        'sample': '#itemSample',
                        'itemResults': '#itemResults',
                        'results': '#itemResults',
                        'cost_price': '#cost_price',
                        'selling_price': '#selling_price',
                        'offer_price': '#offer_price',
                        'featured_product': '#featured_product',
                        'value_from_start_date': '#value_from_start_date',
                        'offer_start_date': '#value_from_start_date',
                        'value_from_end_date': '#value_from_end_date',
                        'offer_end_date': '#value_from_end_date',
                        'weight': '#weight',
                        'length': '#length',
                        'width': '#width',
                        'height': '#height',
                        'return_period_days': '#return_period_days',
                        'seo_title': '#seo_title',
                        'meta_description': '#meta_description',
                        'slug': '#slug',
                        'search_keywords': '#search_keywords'
                    };

                    for (const [key, msg] of Object.entries(errors)) {
                        const selector = fieldMapping[key];
                        if (selector) {
                            $(selector).addClass('is-invalid');
                            $('.' + key + '_error').text(msg[0]);
                        }
                    }

                    Swal.fire({
                        icon: 'error',
                        title: 'Validation Error',
                        text: 'Please check the required fields and errors in the form.',
                        customClass: {
                            confirmButton: 'btn btn-primary',
                        },
                        buttonsStyling: false,
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong while saving the item. Please try again.',
                        customClass: {
                            confirmButton: 'btn btn-primary',
                        },
                        buttonsStyling: false,
                    });
                }
            }
        });
    });
});
