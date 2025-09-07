@extends('include.app')


@section('content')
<div class="container">
    <h3>{{ isset($team) ? 'Edit Administration Team Member' : 'Add Administration Team Member' }}</h3>

    <form action="{{ isset($team) 
                        ? route('temples.teams.update', $team->id) 
                        : route('temples.teams.store', $temple->id) }}"
        method="POST" enctype="multipart/form-data">

        @csrf
        @if(isset($team))
        @method('PUT')
        @endif

        <div class="mb-3">
            <label for="name" class="form-label">Member Name</label>
            <input type="text" class="form-control" id="name" name="name"
                value="{{ old('name', $team->name ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label for="position" class="form-label">Position</label>
            <input type="text" class="form-control" id="position" name="position"
                value="{{ old('position', $team->position ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label for="about" class="form-label">About</label>
            <textarea class="form-control" id="about" name="about" rows="3">{{ old('about', $team->about ?? '') }}</textarea>
        </div>
        {{-- Image --}}
        <div class="form-group mb-3">
            <label for="image">Image</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">

            {{-- Preview Image --}}
            <div class="mt-2">
                <img id="imagePreview"
                    src="{{ isset($team) && $team->image ? asset('storage/' . $team->image) : '#' }}"
                    class="img-fluid rounded shadow {{ isset($team) && $team->image ? '' : 'd-none' }}"
                    width="150">
            </div>

            @error('image') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Script --}}

        <script>
            document.getElementById('image').addEventListener('change', function(e) {
                const preview = document.getElementById('imagePreview');
                const file = e.target.files[0];

                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.classList.remove('d-none');
                    }
                    reader.readAsDataURL(file);
                } else {
                    preview.src = "#";
                    preview.classList.add('d-none');
                }
            });
        </script>


        <button type="submit" class="btn {{ isset($team) ? 'btn-primary' : 'btn-success' }}">
            {{ isset($team) ? 'Update Member' : 'Add Member' }}
        </button>


    </form>
</div>
@endsection