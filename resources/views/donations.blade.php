@extends('include.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Donations</h4>
        <a href="{{ route('add-donation') }}" class="btn btn-primary">Add Donation</a>
    </div>

    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Temple</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($donations as $index => $donation)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if($donation->image)
                        <img src="{{ asset('storage/' . $donation->image) }}" class="img-fluid rounded shadow" width="80" height="80">
                        @else
                        <span class="text-muted">No Image</span>
                        @endif
                    </td>
                    <td>{{ $donation->name }}</td>
                    <td>{{ $donation->category }}</td>
                    <td>₹{{ number_format($donation->price, 2) }}</td>
                    <td>{{ $donation->temple->temple_name ?? '—' }}</td>
                    <td>
                        <a href="{{ route('donations.edit', $donation->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        {{--
                        <form action="{{ route('donations.destroy', $donation->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Are you sure you want to delete this donation?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>--}}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">No donations found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection