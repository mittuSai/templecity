@extends('include.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Service List</h4>
        <a href="{{route('add-temple-service')}}" class="btn btn-primary">Add New Service</a>
    </div>

    <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Temple</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($templeServices as $templeService)
                <tr>
                    <td>{{ $templeService->id }}</td>
                    <td>
                        @if($templeService->image)
                        <img src="{{ asset($templeService->image) }}" alt="service   Image" style="max-width: 80px;">
                        @else
                        -
                        @endif
                    </td>
                    <td>{{ $templeService->temple->temple_name ?? '-' }}</td>
                    <td>{{ $templeService->name }}</td>
                    <td>{{ $templeService->date }}</td>

                    <td>{{ $templeService->price }}</td>

                    <td>
                        <a href="{{ route('temple-service.edit', $templeService->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('temple-service.destroy', $templeService->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center">No Services Found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection