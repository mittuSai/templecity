@extends('include.app')

@section('content')
<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Location List</h4>
        <a href="{{ route('pujarilocations.create',['profile_id' => $profile_id]) }}" class="btn btn-primary">Add New Location</a>
    </div>

    <div class="card-body">
        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>State</th>
                        <th>District</th>
                        <th>City</th>
                        <th>Village</th>
                        <th>Pincode</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($locations as $index => $location)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $location->state }}</td>
                            <td>{{ $location->district }}</td>
                            <td>{{ $location->city }}</td>
                            <td>{{ $location->village }}</td>
                            <td>{{ $location->pincode }}</td>
                            <td>{{ $location->full_address }}</td>
                            <td>
                                <a href="{{ route('pujarilocations.edit', $location->id) }}" class="btn btn-sm btn-info">Edit</a>

                                <form action="{{ route('pujarilocations.destroy', $location->id) }}" method="POST"
                                      style="display:inline-block;" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">No locations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
