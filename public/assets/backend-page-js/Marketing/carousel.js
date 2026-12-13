$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    const carouselsTable = $('#Carousels_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '/carousel/data',
            type: 'GET',
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'title', name: 'title' },
            { data: 'heading', name: 'heading' },
            { data: 'subheading', name: 'subheading' },
            { data: 'shop_now_url', name: 'shop_now_url' },
            { data: 'image_preview', name: 'image_preview', orderable: false, searchable: false, defaultContent: '-' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
        ],
    });

    const modalEl = document.getElementById('carouselModal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

    function clearErrors() {
        $('.error-text').text('');
        $('.form-control, .form-select').removeClass('is-invalid');
    }

    function resetForm() {
        $('#carousel_form')[0].reset();
        $('#carousel_id').val('');
        $('#carousel_image_preview').empty();
        $('#carouselModalLabel').text('Add Carousel');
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

    $('button[data-bs-target="#carouselModal"]').on('click', resetForm);

    $('#carouselModal').on('hidden.bs.modal', resetForm);

    const imageInputEl = document.getElementById('image');
    const dropzoneEl = $('#carousel_dropzone');

    function renderImagePreview(src, altText) {
        $('#carousel_image_preview').html(
            '<div class="d-inline-flex align-items-center gap-3 p-2 border rounded bg-light">' +
            '<img src="' + src + '" alt="' + (altText || 'Carousel Preview') + '" class="rounded" style="width: 140px; height: 80px; object-fit: cover;">' +
            '</div>'
        );
    }

    function handleSelectedImage(file) {
        if (!file || !file.type.startsWith('image/')) {
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            $('.image_error').text('The image size must not exceed 5 MB.');
            imageInputEl.value = '';
            return;
        }

        $('.image_error').text('');

        const reader = new FileReader();
        reader.onload = function (event) {
            renderImagePreview(event.target.result, file.name);
        };
        reader.readAsDataURL(file);
    }

    $('#carouselBrowseBtn').on('click', function (e) {
        e.stopPropagation();
        imageInputEl.click();
    });

    dropzoneEl.on('click', function () {
        imageInputEl.click();
    });

    dropzoneEl.on('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            imageInputEl.click();
        }
    });

    dropzoneEl.on('dragover dragenter', function (e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).addClass('is-dragover');
    });

    dropzoneEl.on('dragleave dragend drop', function (e) {
        e.preventDefault();
        e.stopPropagation();
        $(this).removeClass('is-dragover');
    });

    dropzoneEl.on('drop', function (e) {
        const files = e.originalEvent.dataTransfer && e.originalEvent.dataTransfer.files;
        if (!files || !files.length) {
            return;
        }

        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(files[0]);
        imageInputEl.files = dataTransfer.files;
        handleSelectedImage(files[0]);
    });

    $('#image').on('change', function () {
        const file = this.files && this.files[0];
        handleSelectedImage(file);
    });

    $(document).on('click', '.edit-carousel-btn', function () {
        const carouselId = $(this).data('id');

        $.ajax({
            url: '/carousel/edit/' + carouselId,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                if (!response.success || !response.data) {
                    return;
                }

                const carousel = response.data;
                $('#carousel_id').val(carousel.id);
                $('#title').val(carousel.title || '');
                $('#heading').val(carousel.heading || '');
                $('#subheading').val(carousel.subheading || '');
                $('#shop_now_url').val(carousel.shop_now_url || '');
                $('#carouselModalLabel').text('Edit Carousel');

                if (carousel.image_url) {
                    $('#carousel_image_preview').html(
                        '<img src="' + carousel.image_url + '" alt="' + (carousel.title || '') + '" class="rounded" style="width: 140px; height: 80px; object-fit: cover;">'
                    );
                } else {
                    $('#carousel_image_preview').empty();
                }

                clearErrors();
                modal.show();
            },
            error: function () {
                showError('Unable to load carousel details.');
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

    $('#carousel_form').on('submit', function (e) {
        e.preventDefault();
        clearErrors();

        const formEl = this;
        const carouselId = $('#carousel_id').val();
        const url = carouselId ? '/carousel/update/' + carouselId : '/carousel/store';
        const button = $('#saveCarouselButton');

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
                            carouselsTable.ajax.reload(null, false);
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

    $(document).on('click', '.delete-carousel-btn', function () {
        const carouselId = $(this).data('id');
        const carouselName = $(this).data('name') || 'this carousel';

        Swal.fire({
            title: 'Are you sure?',
            text: 'Are you sure you want to delete "' + carouselName + '"?',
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
                url: '/carousel/delete/' + carouselId,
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
                        carouselsTable.ajax.reload(null, false);
                    }
                },
                error: function (xhr) {
                    showError(xhr.responseJSON?.message || 'Failed to delete carousel.');
                },
            });
        });
    });
});
