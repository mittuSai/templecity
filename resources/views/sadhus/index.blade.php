@extends('include.app')

@section('header')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<meta name="csrf-token" content="{{ csrf_token() }}">


@endsection

@section('content')
<div class="container mt-4">
    <div class="card mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Sadhus</h4>
            <a href="{{ route('sadhus.create') }}" class="btn btn-primary btn-sm">
                + Add Sadhu
            </a>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped" id="sadhusTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Location</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Image</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sadhus as $sadhu)
                    <tr>
                        <td>{{ $sadhu->name }}</td>
                        <td>{{ $sadhu->phone }}</td>
                        <td>{{ $sadhu->location }}</td>
                        <td>{{ $sadhu->latitude }}</td>
                        <td>{{ $sadhu->longitude }}</td>
                        <td>
    @if($sadhu->image)
        <img src="{{ asset($sadhu->image) }}" width="50" alt="Sadhu Image">
    @endif
</td>
                        <td>{{ $sadhu->created_at->format('d-m-Y') }}</td>
                        <td>
                            <a href="{{ route('sadhus.edit', $sadhu->id) }}" class="btn btn-sm btn-info">
                                Edit
                            </a>
                          
                            <button class="btn btn-sm btn-danger" onclick="deleteSadhu({{ $sadhu->id }})">
    Delete
</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function deleteSadhu(id) {
    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            // Create a form dynamically and submit it
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/sadhus/${id}`;
            form.style.display = 'none';

            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';

            form.appendChild(csrfToken);
            form.appendChild(methodInput);
            document.body.appendChild(form);
            form.submit();
        }
    });
}
</script>
@endsection