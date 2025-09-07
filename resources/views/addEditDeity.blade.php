@extends('include.app')


@section('content')
<div class="card">
    <div class="card-header">
        <h2 class="mb-4">
            {{ isset($deity) ? 'Edit Deity' : 'Add Deity' }}
        </h2>
    </div>
    <div class="card-body">
        <form action="{{ isset($deity) 
                ? route('deities.update', $deity->id) 
                : route('deities.store', $temple->id) }}"
            method="POST" enctype="multipart/form-data">

            @csrf
            @if(isset($deity))
            @method('PUT')
            @endif
            {{-- Image --}}
            <div class="form-group mb-3">
                <label for="image">Image</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*">

                {{-- Preview Image --}}
                <div class="mt-2">
                    <img id="imagePreview"
                        src="{{ isset($deity) && $deity->image ? asset('storage/' . $deity->image) : '#' }}"
                        class="img-fluid rounded shadow {{ isset($deity) && $deity->image ? '' : 'd-none' }}"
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
           

            {{-- Deity Name --}}
            <div class="form-group mb-3">
                <label for="deity_name">Deity Name</label>
                <input type="text" name="deity_name" id="deity_name"
                    class="form-control"
                    value="{{ old('deity_name', $deity->deity_name ?? '') }}" required>
                @error('deity_name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Deity Info --}}
            <div class="form-group mb-3">
                <label for="deity_info">Deity Info</label>
                <input type="text" name="deity_info" id="deity_info"
                    class="form-control"
                    value="{{ old('deity_info', $deity->deity_info ?? '') }}" required>
                @error('deity_info') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- About --}}
            <div class="form-group mb-3">
                <label for="about">About</label>
                <textarea name="about" id="about" class="form-control" rows="4">{{ old('about', $deity->about ?? '') }}</textarea>
                @error('about') <small class="text-danger">{{ $message }}</small> @enderror
            </div>



            <button type="submit" class="btn btn-primary">
                {{ isset($deity) ? 'Update Deity' : 'Add Deity' }}
            </button>
        </form>
    </div>
</div>
@endsection