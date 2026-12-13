$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });

    const childCategoriesTable = $('#ChildCategories_table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '/child_categories/data',
            type: 'GET',
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'category_name', name: 'category_name', orderable: false, searchable: false },
            { data: 'sub_category_name', name: 'sub_category_name', orderable: false, searchable: false },
            { data: 'name_en', name: 'name_en' },
            { data: 'name_ar', name: 'name_ar' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false },
        ],
    });

    const modalEl = document.getElementById('childCategoryModal');
    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

    function clearErrors() {
        $('.error-text').text('');
        $('.form-control, .form-select').removeClass('is-invalid');
    }

    function resetSubCategories() {
        $('#sub_category_id')
            .html('<option value="">Select Sub Category</option>')
            .val('')
            .prop('disabled', true)
            .trigger('change.select2');
    }

    function loadSubCategories(categoryId, selectedSubCategoryId = null) {
        if (!categoryId) {
            resetSubCategories();
            return;
        }

        $('#sub_category_id')
            .html('<option value="">Loading...</option>')
            .prop('disabled', true);

        $.ajax({
            url: '/sub_categories/by-category/' + categoryId,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                let options = '<option value="">Select Sub Category</option>';
                if (response.success && Array.isArray(response.data)) {
                    response.data.forEach(function (subCategory) {
                        const selected = String(selectedSubCategoryId) === String(subCategory.id) ? ' selected' : '';
                        const optionLabel = $('<div>').text(subCategory.name_en || '').html();
                        options += '<option value="' + subCategory.id + '"' + selected + '>' + optionLabel + '</option>';
                    });
                }

                $('#sub_category_id').html(options).prop('disabled', false).trigger('change.select2');
            },
            error: function () {
                resetSubCategories();
                showError('Unable to load sub categories.');
            },
        });
    }

    function resetForm() {
        $('#child_category_form')[0].reset();
        $('#child_category_id').val('');
        $('#category_id').val('').trigger('change.select2');
        resetSubCategories();
        $('#childCategoryModalLabel').text('Add Child Category');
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

    $('button[data-bs-target="#childCategoryModal"]').on('click', resetForm);

    $('#childCategoryModal').on('hidden.bs.modal', resetForm);

    $('#category_id').on('change', function () {
        loadSubCategories($(this).val());
    });

    $(document).on('click', '.edit-childcategory-btn', function () {
        const childCategoryId = $(this).data('id');

        $.ajax({
            url: '/child_categories/edit/' + childCategoryId,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                if (!response.success || !response.data) {
                    return;
                }

                const childCategory = response.data;
                $('#child_category_id').val(childCategory.id);
                $('#category_id').val(childCategory.category_id).trigger('change.select2');
                loadSubCategories(childCategory.category_id, childCategory.sub_category_id);
                $('#name_en').val(childCategory.name_en || '');
                $('#name_ar').val(childCategory.name_ar || '');
                $('#childCategoryModalLabel').text('Edit Child Category');

                clearErrors();
                modal.show();
            },
            error: function () {
                showError('Unable to load child category details.');
            },
        });
    });

    $('#child_category_form').on('submit', function (e) {
        e.preventDefault();
        clearErrors();

        const childCategoryId = $('#child_category_id').val();
        const url = childCategoryId ? '/child_categories/update/' + childCategoryId : '/child_categories/store';
        const button = $('#saveChildCategoryButton');
        const formData = new FormData(this);

        button.prop('disabled', true);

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
                        childCategoriesTable.ajax.reload(null, false);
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

    $(document).on('click', '.delete-childcategory-btn', function () {
        const childCategoryId = $(this).data('id');
        const childCategoryName = $(this).data('name') || 'this child category';

        Swal.fire({
            title: 'Are you sure?',
            text: 'Are you sure you want to delete "' + childCategoryName + '"?',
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
                url: '/child_categories/delete/' + childCategoryId,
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
                        childCategoriesTable.ajax.reload(null, false);
                    }
                },
                error: function (xhr) {
                    showError(xhr.responseJSON?.message || 'Failed to delete child category.');
                },
            });
        });
    });
});
