@extends('include.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Puja List</h4>
        <a href="{{ route('add-puja') }}" class="btn btn-primary">Add New Puja</a>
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
                    <th>Type</th>
                    <th>Duration</th>
                    <th>Frequency</th>
                    <th>Amount</th>
                
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pujas as $puja)
                <tr>
                    <td>{{ $puja->id }}</td>
                    <td>
                        @if($puja->image)
                        <img src="{{ asset($puja->image) }}" alt="Puja Image" style="max-width: 80px;">
                        @else
                        -
                        @endif
                    </td>
                    <td>{{ $puja->temple->temple_name ?? '-' }}</td>
                    <td>{{ $puja->name }}</td>
                    <td>{{ $puja->type }}</td>
                    <td>{{ $puja->duration ?? '-' }}</td>
                    <td>{{ ucfirst($puja->frequency) }}</td>
                    <td>{{ $puja->amount }}</td>

                    <td>
                        @if($puja->is_active)
                        <span class="badge bg-success">Active</span>
                        @else
                        <span class="badge bg-danger">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('puja.edit', $puja->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('puja.destroy', $puja->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center">No Pujas Found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection