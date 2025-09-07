@extends('include.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>{{ isset($donation) ? 'Edit Donation' : 'Add Donation' }}</h4>
    </div>

    <div class="card-body">
        <form action="{{ isset($donation) ? route('donations.update', $donation->id) : route('donations.store') }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($donation))
            @method('PUT')
            @endif

            {{-- Donation Name --}}
            <div class="mb-3">
                <label for="name">Donation Name</label>
                <input type="text" id="name" name="name" class="form-control"
                    value="{{ old('name', $donation->name ?? '') }}" required>
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Category --}}
            <div class="mb-3">
                <label for="category">Category</label>
                <select id="category" name="category" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    <option value="Gold" {{ old('category', $donation->category ?? '') == 'Gold' ? 'selected' : '' }}>Gold</option>
                    <option value="Silver" {{ old('category', $donation->category ?? '') == 'Silver' ? 'selected' : '' }}>Silver</option>
                    <option value="Other" {{ old('category', $donation->category ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
                @error('category') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Item Price --}}
            <div class="mb-3">
                <label for="item_price">Item Price</label>
                <input type="number" id="item_price" name="price" step="0.01" class="form-control"
                    value="{{ old('price', $donation->price ?? '') }}" required>
                @error('item_price') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Image Upload --}}
            <div class="mb-3">
                <label for="image"> Image</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                @error('image') <small class="text-danger">{{ $message }}</small> @enderror
                {{-- Preview Image (live JS preview) --}}
                <div class="mt-2">
                    <img id="imagePreview"
                        src="{{ isset($donation) && $donation->image ? asset('storage/' . $donation->image) : '' }}"
                        class="img-fluid rounded shadow {{ isset($donation) && $donation->image ? '' : 'd-none' }}"
                        width="150">
                </div>
            </div>

            {{-- Script for live preview --}}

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
                    } else {
                        preview.src = "";
                        preview.classList.add('d-none');
                    }
                });
            </script>



            {{-- Temple Dropdown --}}
            <div class="mb-3">
                <label for="temple_id">Temple</label>
                <select id="temple_id" name="temple_id" class="form-control" required>
                    <option value="">-- Select Temple --</option>
                    @foreach($temples as $temple)
                    <option value="{{ $temple->id }}"
                        {{ old('temple_id', $donation->temple_id ?? '') == $temple->id ? 'selected' : '' }}>
                        {{ $temple->temple_name }}
                    </option>
                    @endforeach
                </select>
                @error('temple_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Submit --}}
            <button type="submit" class="btn btn-success">
                {{ isset($donation) ? 'Update' : 'Create' }} Donation
            </button>
        </form>
    </div>
</div>
@endsection