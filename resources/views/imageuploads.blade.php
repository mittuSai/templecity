@extends('include.app')
@section('header')
@endsection

@section('content')
    <style>
        #Section2 table.dataTable td {
            white-space: normal !important;
        }

        .w-30 {
            width: 30% !important;
        }
    </style>
    <div class="card mt-3">
        <div class="card-header">
            <h4>{{ __('Image_upload') }}</h4>
            <a data-toggle="modal" data-target="#addCatModal" href=""
                class="ml-auto btn btn-primary text-white">{{ __('Add Image') }}</a>
        </div>
        <div class="card-body">
            <ul class="nav nav-pills border-b mb-3  ml-0">
                <li role="presentation" class="nav-item"><a class="nav-link pointer active" href="#Section1"
                        aria-controls="home" role="tab" data-toggle="tab">{{ __('Images') }}<span
                            class="badge badge-transparent "></span></a>
                </li>
            </ul>

            <div class="tab-content tabs" id="home">
                <div role="tabpanel" class="row tab-pane active" id="Section1">
                    <div class="table-responsive col-12">
                        <table class="table table-striped w-100" id="imagelist">
                            <thead>
                                <tr>
                                    <th>{{ __('Image') }}</th>
                                    <th>{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Edit Image Modal --}}
    <div class="modal fade" id="editCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>{{ __('Edit Image') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('editImage') }}" method="post" enctype="multipart/form-data" id="editCatForm" autocomplete="off">
                        @csrf
                        <input type="hidden" name="id" id="editCatId">
                        <div class="form-group">
                            <label>{{ __('Image') }}</label>
                            <input accept="image/png, image/jpeg" type="file" name="image" class="form-control">
                        </div>
                        <div class="form-group">
                            <input class="btn btn-primary mr-1" type="submit" value=" {{ __('Submit') }}">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Add Image Modal --}}
    <div class="modal fade" id="addCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>{{ __('Add Image') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('addImage') }}" method="post" enctype="multipart/form-data" id="addCatForm" autocomplete="off">
                        @csrf
                        <div class="form-group">
                            <label>{{ __('Image') }}</label>
                            <input accept="image/png, image/jpeg" type="file" name="image" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <input class="btn btn-primary mr-1" type="submit" value=" {{ __('Submit') }}">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $(document).ready(function () {
            $(".sideBarli").removeClass("activeLi");
            $(".ImageUpload").addClass("activeLi");

            // Initialize DataTables
            $("#imagelist").DataTable({
                dom: "Bfrtip",
                buttons: ["copy", "csv", "excel", "pdf", "print"],
                processing: true,
                serverSide: true,
                serverMethod: "post",
                aaSorting: [[0, "desc"]],
                columnDefs: [
                    { targets: [0, 1], orderable: false },
                ],
                ajax: {
                    url: "{{ route('fetchImagesList') }}", // The route that fetches data from the server
                    type: "POST",
                    data: function (data) {},
                    error: function (error) {
                        console.log('AJAX error:', error.responseText);
                    }
                }
            });

            // Handling edit action
            $("#imagelist").on("click", ".edit", function (event) {
                event.preventDefault();
                var id = $(this).attr("rel");

                // Fetch image data and open modal (this needs to be implemented properly)
                // Assume fetch data using AJAX here and populate the modal fields
                $("#editCatId").val(id);

                $("#editCatModal").modal("show");
            });
        });

         $(document).ready(function () {
        // Check if a session success message exists
        @if(session('success'))
            iziToast.success({
                title: 'Success',
                message: '{{ session('success') }}',
                position: "topRight",
            });
        @endif

        // Check if an error message exists
        @if(session('error'))
            iziToast.error({
                title: 'Error',
                message: '{{ session('error') }}',
                position: "topRight",
            });
        @endif
    });
         $("#imagelist").on("click", ".delete", function (event) {
        event.preventDefault();
        var id = $(this).attr("rel"); // Get the image ID

        // Optionally confirm the delete action
        if (confirm("Are you sure you want to delete this image?")) {
            $.ajax({
                url: "{{ route('deleteImage') }}", // The route to delete the image
                type: "DELETE",
                data: {
                    _token: "{{ csrf_token() }}", // CSRF token for security
                    id: id
                },
                success: function (response) {
                    if (response.success) {
                        // Show success message using iziToast
                        iziToast.success({
                            title: 'Success',
                            message: 'Image deleted successfully!',
                            position: "topRight",
                        });

                        // Reload the DataTable to reflect changes
                        $("#imagelist").DataTable().ajax.reload();
                    } else {
                        iziToast.error({
                            title: 'Error',
                            message: 'Failed to delete the image.',
                            position: "topRight",
                        });
                    }
                },
                error: function () {
                    iziToast.error({
                        title: 'Error',
                        message: 'Failed to delete the image.',
                        position: "topRight",
                    });
                }
            });
        }
    });
    </script>
@endsection
