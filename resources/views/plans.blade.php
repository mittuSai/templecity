@extends('include.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Plans</h4>
        <a href="{{ route('add-plan') }}" class="btn btn-primary">+ Add Plan</a>
    </div>

    <div class="card-body">
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered  align-middle">
                <thead class="">
                    <tr>
                        <th>S. No</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price (₹)</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($plans as $key => $plan)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $plan->name }}</td>
                        <td>{!! $plan->description !!}</td> <!-- Quill stores HTML -->
                        <td>{{ number_format($plan->price, 2) }}</td>
                        <td>
                            <a href="{{ route('plans.edit', $plan->id) }}" class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('plans.destroy', $plan->id) }}" method="POST"
                                style="display:inline-block;"
                                onsubmit="return confirm('Are you sure you want to delete this plan?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">No plans found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection