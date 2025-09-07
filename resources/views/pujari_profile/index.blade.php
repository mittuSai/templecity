@extends('include.app')

@section('content')
    <div class="card mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4>Profile</h4>
            <a href="{{ route('profileupdate.create', ['profile_id' => $profile_id]) }}" class="btn btn-success text-white">
                + Add New Profile
            </a>
        </div>
            @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif
        <div class="card-body">
            <div class="table-responsive">
                @if($pujaris->count())
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Profile Photo</th>
                                <th>Spiritual Title</th>
                                <th>Prefix</th>
                                <th>Full Name</th>
                                <th>Gender</th>
                                <th>DOB</th>
                                <th>Contact</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pujaris as $doctor)
                                <tr>
                                    <td>
                                        @if($doctor->profile_photo)
                                            <img src="{{ asset('storage/' . $doctor->profile_photo) }}" alt="Photo" width="60" height="60" class="rounded-circle">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td>{{ $doctor->spiritual_title }}</td>
                                    <td>{{ $doctor->prefix }}</td>
                                    <td>{{ $doctor->full_name }}</td>
                                    <td>{{ $doctor->gender }}</td>
                                    <td>{{ $doctor->dob }}</td>
                                    <td>{{ $doctor->contact_number }}</td>
                                    <td>{{ $doctor->email }}</td>
                                    <td>
                                        <a href="{{ route('profileupdate.edit', $doctor->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('profileupdate.destroy', $doctor->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure to delete this profile?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-center">No profiles found.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
