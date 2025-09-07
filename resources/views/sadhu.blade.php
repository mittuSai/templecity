@extends('include.app')

@section('header')
    <style>
        .sadhusTable table.dataTable th,
        .sadhusTable table.dataTable td {
            white-space: unset !important;
        }
        .w-30 {
            width: 30% !important;
        }
    </style>
@endsection

@section('content')
<div class="card mt-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>{{ __('Sadhus') }}</h4>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#sadhuModal" onclick="openCreateModal()">+ Add Sadhu</button>
    </div>
    <div class="card-body">
        <div class="table-responsive col-12">
            <table class="table table-striped w-100 word-wrap sadhusTable" id="sadhusTable">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Phone') }}</th>
                        <th>{{ __('Location') }}</th>
                        <th>{{ __('Image') }}</th>
                        <th>{{ __('Created At') }}</th>
                        <th>{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Sadhu Modal -->
<div class="modal fade" id="sadhuModal" tabindex="-1" aria-labelledby="sadhuModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="sadhuForm">
            @csrf
            <input type="hidden" name="id" id="sadhuId">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="sadhuModalLabel">Manage Sadhu</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" id="phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Location</label>
                        <input type="text" name="location" id="location" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label>Image URL</label>
                        <input type="text" name="image" id="image" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Save</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function () {
        let table = $('#sadhusTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: '/sadhus',
            columns: [
                { data: 'name' },
                { data: 'phone' },
                { data: 'location' },
                {
                    data: 'image',
                    render: function (img) {
                        return img ? `<img src="${img}" width="50">` : '';
                    }
                },
                { data: 'created_at' },
                {
                    data: 'id',
                    render: function (id, type, row) {
                        return `
                            <button class="btn btn-sm btn-info" onclick="editSadhu(${id})">Edit</button>
                            <button class="btn btn-sm btn-danger" onclick="deleteSadhu(${id})">Delete</button>
                        `;
                    }
                }
            ]
        });

        $('#sadhuForm').submit(function (e) {
            e.preventDefault();
            let formData = $(this).serialize();
            let id = $('#sadhuId').val();
            let url = id ? `/sadhus/${id}` : '/sadhus';
            let method = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                method: method,
                data: formData,
                success: function () {
                    $('#sadhuModal').modal('hide');
                    table.ajax.reload();
                },
                error: function (xhr) {
                    alert('Error: ' + xhr.responseText);
                }
            });
        });
    });

    function openCreateModal() {
        $('#sadhuForm')[0].reset();
        $('#sadhuId').val('');
        $('#sadhuModalLabel').text('Add Sadhu');
    }

    function editSadhu(id) {
        $.get(`/sadhus/${id}`, function (data) {
            $('#sadhuId').val(data.id);
            $('#name').val(data.ae_name);
            $('#phone').val(data.phone);
            $('#location').val(data.location);
            $('#image').val(data.image);
            $('#sadhuModalLabel').text('Edit Sadhu');
            $('#sadhuModal').modal('show');
        });
    }

    function deleteSadhu(id) {
        if (confirm('Are you sure you want to delete this sadhu?')) {
            $.ajax({
                url: `/sadhus/${id}`,
                method: 'DELETE',
                data: { _token: $('input[name="_token"]').val() },
                success: function () {
                    $('#sadhusTable').DataTable().ajax.reload();
                }
            });
        }
    }
</script>
@endsection
