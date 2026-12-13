$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    const categoriesTable = $('#Categories_table').DataTable({
        processing: true,
        serverSide: true,
        order: [[4, 'asc']],
        ajax: {
            url: '/categories/data',
            type: 'GET',
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name_en', name: 'name_en' },
            { data: 'name_ar', name: 'name_ar' },
            { data: 'image_preview', name: 'image_preview', orderable: false, searchable: false, defaultContent: '-' },
            { data: 'sort_order', name: 'sort_order', className: 'text-center', searchable: false },
            { data: 'featured_switch', name: 'featured_product', className: 'text-center', searchable: false },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
        ],
    });

    const modalEl = document.getElementById('categoryModal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

    let isMovingOrder = false;

    $(document).on('click', '.move-category-order-btn', function () {
        if (isMovingOrder || $(this).prop('disabled')) {
            return;
        }

        const categoryId = $(this).data('id');
        const direction = $(this).data('direction');

        if (!categoryId || !direction) {
            return;
        }

        isMovingOrder = true;
        $('.move-category-order-btn').prop('disabled', true);

        $.ajax({
            url: '/categories/move-order/' + categoryId,
            type: 'POST',
            data: { direction: direction },
            success: function (response) {
                if (response.success) {
                    categoriesTable.ajax.reload(null, false);
                }
            },
            error: function (xhr) {
                showError(xhr.responseJSON?.message || 'Failed to update category order.');
                categoriesTable.ajax.reload(null, false);
            },
            complete: function () {
                isMovingOrder = false;
            },
        });
    });

    $(document).on('change', '.featured-toggle-btn', function () {
        const $checkbox = $(this);
        const categoryId = $checkbox.data('id');
        const isFeatured = $checkbox.is(':checked') ? 1 : 0;

        $.ajax({
            url: '/categories/toggle-featured/' + categoryId,
            type: 'POST',
            data: {
                featured_product: isFeatured,
            },
            dataType: 'json',
            success: function (response) {
                if (response.success) {
                    categoriesTable.ajax.reload(null, false);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'success',
                            title: isFeatured ? 'Featured Category Active' : 'Featured Category Inactive',
                            text: response.message || 'Featured product status updated successfully.',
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
            error: function (xhr) {
                $checkbox.prop('checked', !isFeatured);
                showError(xhr.responseJSON?.message || 'Failed to update featured status. Please try again.');
            },
        });
    });

    function clearErrors() {
        $('.error-text').text('');
        $('.form-control, .form-select').removeClass('is-invalid');
    }

    function resetForm() {
        $('#category_form')[0].reset();
        $('#category_id').val('');
        $('#category_image_preview').empty();
        $('#categoryModalLabel').text('Add Category');
        clearErrors();
    }

    function showError(message) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: message,
            customClass: {
                confirmButton: 'btn btn-primary',
            },
            buttonsStyling: false,
        });
    }

    $('button[data-bs-target="#categoryModal"]').on('click', resetForm);

    $('#categoryModal').on('hidden.bs.modal', resetForm);

    $(document).on('click', '.edit-category-btn', function () {
        const categoryId = $(this).data('id');

        $.ajax({
            url: '/categories/edit/' + categoryId,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                if (!response.success || !response.data) {
                    return;
                }

                const category = response.data;
                $('#category_id').val(category.id);
                $('#name_en').val(category.name_en || '');
                $('#name_ar').val(category.name_ar || '');
                $('#categoryModalLabel').text('Edit Category');

                if (category.image_url) {
                    $('#category_image_preview').html(
                        '<img src="' + category.image_url + '" alt="' + (category.name_en || '') + '" class="rounded" style="width: 80px; height: 80px; object-fit: cover;">'
                    );
                } else {
                    $('#category_image_preview').empty();
                }

                clearErrors();
                modal.show();
            },
            error: function () {
                showError('Unable to load category details.');
            },
        });
    });

    function optimizeInputImage(inputEl, callback) {
        const file = inputEl && inputEl.files && inputEl.files[0];
        if (!file || !file.type || !file.type.startsWith('image/') || file.size <= 500 * 1024) {
            callback(null);
            return;
        }

        const reader = new FileReader();
        reader.onload = function (event) {
            const img = new Image();
            img.onload = function () {
                const maxDim = 1600;
                let width = img.width;
                let height = img.height;

                if (width > maxDim || height > maxDim) {
                    if (width > height) {
                        height = Math.round((height * maxDim) / width);
                        width = maxDim;
                    } else {
                        width = Math.round((width * maxDim) / height);
                        height = maxDim;
                    }
                }

                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, width, height);

                const outputType = file.type === 'image/png' ? 'image/webp' : file.type;
                const ext = outputType === 'image/webp' ? '.webp' : '.jpg';
                const cleanName = file.name.replace(/\.[^/.]+$/, '') + ext;

                canvas.toBlob(function (blob) {
                    if (blob && blob.size < file.size) {
                        callback(new File([blob], cleanName, { type: outputType, lastModified: Date.now() }));
                    } else {
                        callback(null);
                    }
                }, outputType, 0.82);
            };
            img.onerror = function () {
                callback(null);
            };
            img.src = event.target.result;
        };
        reader.readAsDataURL(file);
    }

    $('#category_form').on('submit', function (e) {
        e.preventDefault();
        clearErrors();

        const formEl = this;
        const categoryId = $('#category_id').val();
        const url = categoryId ? '/categories/update/' + categoryId : '/categories/store';
        const button = $('#saveCategoryButton');

        button.prop('disabled', true);

        const imageInput = formEl.querySelector('input[type="file"][name="image"]');
        optimizeInputImage(imageInput, function (optimizedFile) {
            const formData = new FormData(formEl);
            if (optimizedFile) {
                formData.set('image', optimizedFile);
            }

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            customClass: {
                                confirmButton: 'btn btn-primary',
                            },
                            buttonsStyling: false,
                        }).then(function () {
                            modal.hide();
                            categoriesTable.ajax.reload(null, false);
                        });
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        $.each(errors, function (key, value) {
                            $('.' + key + '_error').text(value[0]);
                            $('[name="' + key + '"]').addClass('is-invalid');
                        });
                    } else {
                        showError(xhr.responseJSON?.message || 'Something went wrong.');
                    }
                },
                complete: function () {
                    button.prop('disabled', false);
                },
            });
        });
    });

    $(document).on('click', '.delete-category-btn', function () {
        const categoryId = $(this).data('id');
        const categoryName = $(this).data('name') || 'this category';

        Swal.fire({
            title: 'Are you sure?',
            text: 'Are you sure you want to delete "' + categoryName + '"?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete!',
            cancelButtonText: 'Cancel',
            customClass: {
                confirmButton: 'btn btn-danger me-2',
                cancelButton: 'btn btn-secondary',
            },
            buttonsStyling: false,
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                url: '/categories/delete/' + categoryId,
                type: 'POST',
                success: function (response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted!',
                            text: response.message,
                            customClass: {
                                confirmButton: 'btn btn-success',
                            },
                            buttonsStyling: false,
                        });
                        categoriesTable.ajax.reload(null, false);
                    }
                },
                error: function (xhr) {
                    showError(xhr.responseJSON?.message || 'Failed to delete category.');
                },
            });
        });
    });
});
