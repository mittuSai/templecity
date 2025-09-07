@extends('include.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>{{ isset($templeService) ? 'Edit' : 'Add' }} Temple Service</h4>
    </div>

    <div class="card-body">
        <form action="{{ isset($templeService) ? route('temple-service.update', $templeService->id) : route('temple-service.store') }}"
            method="POST"
            enctype="multipart/form-data">
            @csrf
            @if(isset($templeService))
            @method('PUT')
            @endif

            {{-- Service Name --}}
            <div class="mb-3">
                <label for="name">Service Name</label>
                <input type="text" id="name" name="name" class="form-control"
                    value="{{ old('name', $templeService->name ?? '') }}" required>
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Temple Name (Pre-selected, from controller) --}}
            <div class="form-group mb-3">
                <label for="temple_id">Temple Name</label>
                <select name="temple_id" id="temple_id" class="form-control" readonly>
                    <option value="{{ $temple->id }}" selected>
                        {{ $temple->temple_name }}
                    </option>
                </select>
                @error('temple_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Date --}}
            <div class="mb-3">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" class="form-control"
                    value="{{ old('date', $templeService->date ?? '') }}" required>
                @error('date') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Price --}}
            <div class="mb-3">
                <label for="price">Price</label>
                <input type="number" step="0.01" id="price" name="price" class="form-control"
                    value="{{ old('price', $templeService->price ?? '') }}" required>
                @error('price') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Image --}}
            <div class="mb-3">
                <label for="image">Upload Image</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*"
                    {{ isset($templeService) ? '' : 'required' }}>
                @error('image') <small class="text-danger">{{ $message }}</small> @enderror

                {{-- Preview --}}
                <div class="mt-2">
                    <img id="imagePreview"
                        src="{{ isset($templeService) && $templeService->image ? asset('storage/'.$templeService->image) : '' }}"
                        class="img-fluid rounded shadow {{ isset($templeService) && $templeService->image ? '' : 'd-none' }}"
                        width="150">
                </div>
            </div>

            {{-- Live Image Preview Script --}}
            <script>
                document.getElementById('image').addEventListener('change', function(event) {
                    let preview = document.getElementById('imagePreview');
                    let file = event.target.files[0];

                    if (file) {
                        let reader = new FileReader();
                        reader.onload = function(e) {
                            preview.src = e.target.result;
                            preview.classList.remove('d-none');
                        };
                        reader.readAsDataURL(file);
                    }
                });
            </script>

            {{-- Submit --}}
            <button type="submit" class="btn btn-success">
                {{ isset($templeService) ? 'Update' : 'Add' }} Service
            </button>
        </form>
    </div>
</div>
@endsection