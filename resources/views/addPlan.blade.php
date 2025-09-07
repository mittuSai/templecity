@extends('include.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>{{ isset($plan) ? 'Edit Plan' : 'Add Plan' }}</h4>
    </div>

    <div class="card-body">
        <form action="{{ isset($plan) ? route('plans.update', $plan->id) : route('plans.store') }}" method="POST">
            @csrf
            @if(isset($plan))
            @method('PUT')
            @endif

            <!-- Plan Name -->
            <div class="mb-3">
                <label>Plan Name</label>
                <input type="text" name="name" class="form-control"
                    value="{{ old('name', $plan->name ?? '') }}" required>
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Description (Quill) -->
            <div class="mb-3">
                <label>Description</label>
                <div id="quill-editor" style="height: 200px; border: 1px solid #ccc; border-radius: 5px;">
                </div>
                <input type="hidden" name="description" id="description">
                @error('description') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Price -->
            <div class="mb-3">
                <label>Price For Month</label>
                <input type="number" step="0.01" name="monthly_price" class="form-control"
                    value="{{ old('monthly_price', $plan->price ?? '') }}" required>
                @error('monthly_price') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="mb-3">
                <label>Price For year</label>
                <input type="number" step="0.01" name="yearly_price" class="form-control"
                    value="{{ old('yearly_price', $plan->price ?? '') }}" required>
                @error('yearly_price') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-success">
                {{ isset($plan) ? 'Update' : 'Create' }} Plan
            </button>
        </form>
    </div>
</div>

<!-- Quill CSS -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">

<!-- Quill JS -->
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<script>
    // Init Quill
    var quill = new Quill('#quill-editor', {
        theme: 'snow',
        placeholder: 'Write plan description...',
        modules: {
            toolbar: [
                ['bold', 'italic', 'underline'],
                [{
                    'list': 'ordered'
                }, {
                    'list': 'bullet'
                }],
                ['link'],
                ['clean']
            ]
        }
    });

    // Set existing content (if editing)
    let existingContent = `{!! old('description', $plan->description ?? '') !!}`;
    if (existingContent) {
        quill.root.innerHTML = existingContent;
    }

    // Save to hidden input before submit
    document.querySelector('form').addEventListener('submit', function() {
        document.getElementById('description').value = quill.root.innerHTML;
    });
</script>
@endsection