$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    const addBannerBtn = $('#addBannerBtn');
    const bannerCountBadge = $('#bannerCountBadge');

    function updateBannerLimitState(activeCount, maxBanners) {
        const count = Number(activeCount) || 0;
        const limit = Number(maxBanners) || 6;
        const limitReached = count >= limit;

        addBannerBtn
            .data('active-count', count)
            .data('max-banners', limit)
            .prop('disabled', limitReached)
            .attr(
                'title',
                limitReached
                    ? 'Maximum ' + limit + ' banners allowed. Delete a banner to add a new one.'
                    : 'Add Banner'
            );

        bannerCountBadge
            .text(count + ' / ' + limit)
            .toggleClass('bg-label-warning', limitReached)
            .toggleClass('bg-label-primary', !limitReached);
    }

    const bannersTable = $('#Banners_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '/banner/data',
            type: 'GET',
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'text_en', name: 'text_en' },
            { data: 'text_ar', name: 'text_ar' },
            { data: 'image_preview', name: 'image_preview', orderable: false, searchable: false, defaultContent: '-' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
        ],
    });

    bannersTable.on('xhr.dt', function (e, settings, json) {
        if (json && typeof json.activeBannerCount !== 'undefined') {
            updateBannerLimitState(json.activeBannerCount, json.maxBanners);
        }
    });

    const modalEl = document.getElementById('bannerModal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

    function clearErrors() {
        $('.error-text').text('');
        $('.form-control, .form-select').removeClass('is-invalid');
    }

    function resetForm() {
        $('#banner_form')[0].reset();
        $('#banner_id').val('');
        $('#banner_image_preview').empty();
        $('#bannerModalLabel').text('Add Banner');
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

    $('button[data-bs-target="#bannerModal"]').on('click', resetForm);

    $('#bannerModal').on('hidden.bs.modal', resetForm);

    $('#image').on('change', function () {
        const file = this.files && this.files[0];
        if (!file || !file.type.startsWith('image/')) {
            return;
        }

        const reader = new FileReader();
        reader.onload = function (event) {
            $('#banner_image_preview').html(
                '<img src="' + event.target.result + '" alt="Banner Preview" class="rounded" style="width: 140px; height: 80px; object-fit: cover;">'
            );
        };
        reader.readAsDataURL(file);
    });

    $(document).on('click', '.edit-banner-btn', function () {
        const bannerId = $(this).data('id');

        $.ajax({
            url: '/banner/edit/' + bannerId,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                if (!response.success || !response.data) {
                    return;
                }

                const banner = response.data;
                $('#banner_id').val(banner.id);
                $('#text_en').val(banner.text_en || '');
                $('#text_ar').val(banner.text_ar || '');
                $('#bannerModalLabel').text('Edit Banner');

                if (banner.image_url) {
                    $('#banner_image_preview').html(
                        '<img src="' + banner.image_url + '" alt="' + (banner.text_en || '') + '" class="rounded" style="width: 140px; height: 80px; object-fit: cover;">'
                    );
                } else {
                    $('#banner_image_preview').empty();
                }

                clearErrors();
                modal.show();
            },
            error: function () {
                showError('Unable to load banner details.');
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
                const maxDim = 1920;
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
                }, outputType, 0.85);
            };
            img.onerror = function () {
                callback(null);
            };
            img.src = event.target.result;
        };
        reader.readAsDataURL(file);
    }

    $('#banner_form').on('submit', function (e) {
        e.preventDefault();
        clearErrors();

        const formEl = this;
        const bannerId = $('#banner_id').val();
        const url = bannerId ? '/banner/update/' + bannerId : '/banner/store';
        const button = $('#saveBannerButton');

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
                            bannersTable.ajax.reload(null, false);
                        });
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON?.errors) {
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

    $(document).on('click', '.delete-banner-btn', function () {
        const bannerId = $(this).data('id');
        const bannerName = $(this).data('name') || 'this banner';

        Swal.fire({
            title: 'Are you sure?',
            text: 'Are you sure you want to delete "' + bannerName + '"?',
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
                url: '/banner/delete/' + bannerId,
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
                        bannersTable.ajax.reload(null, false);
                    }
                },
                error: function (xhr) {
                    showError(xhr.responseJSON?.message || 'Failed to delete banner.');
                },
            });
        });
    });
});
