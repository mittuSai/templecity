@extends('include.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Add New Temple</h2>

    <form action="{{route('temple.store')}}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Temple Name --}}
        <div class="form-group mb-3">
            <label>Temple Name</label>
            <input type="text" name="temple_name" class="form-control" value="{{ old('temple_name') }}" required>
            @error('temple_name')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Tagline --}}
        <div class="form-group mb-3">
            <label>Tagline</label>
            <input type="text" name="tagline" class="form-control" value="{{ old('tagline') }}">
            @error('tagline')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Location --}}
        <div class="form-group mb-3">
            <label>Location</label>
            <input type="text" name="location" class="form-control" value="{{ old('location') }}" required>
            @error('location')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Landmark --}}
        <div class="form-group mb-3">
            <label>Landmark</label>
            <input type="text" name="landmark" class="form-control" value="{{ old('landmark') }}">
            @error('landmark')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- History & Significance --}}
        <div class="form-group mb-3">
            <label>History & Significance</label>
            <textarea name="history" rows="4" class="form-control">{{ old('history') }}</textarea>
            @error('history')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Rituals --}}
        <div class="form-group mb-3">
            <label>Rituals</label>
            <textarea name="rituals" rows="3" class="form-control">{{ old('rituals') }}</textarea>
            @error('rituals')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Opening Time --}}
        <div class="form-group mb-3">
            <label>Opening Time</label>
            <input type="time" name="opening_time" class="form-control" value="{{ old('opening_time') }}">
            @error('opening_time')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Closing Time --}}
        <div class="form-group mb-3">
            <label>Closing Time</label>
            <input type="time" name="closing_time" class="form-control" value="{{ old('closing_time') }}">
            @error('closing_time')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Trust Info --}}
        <div class="form-group mb-3">
            <label>Trust Info</label>
            <textarea name="trust_info" rows="3" class="form-control">{{ old('trust_info') }}</textarea>
            @error('trust_info')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Facilities & Guidelines --}}
        <div class="form-group mb-3">
            <label>Facilities & Guidelines</label>
            <textarea name="facilities" rows="3" class="form-control">{{ old('facilities') }}</textarea>
            @error('facilities')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- How to Reach --}}
        <div class="form-group mb-3">
            <label>How to Reach</label>
            <textarea name="how_to_reach" rows="3" class="form-control">{{ old('how_to_reach') }}</textarea>
            @error('how_to_reach')
            <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>


        <div class="form-group">
            <label>Temple Image 1</label>
            <input type="file" name="temple_images[]" id="templeImage1" class="form-control" accept="image/*">
            <div class="row mt-3" id="previewTemple1"></div>
        </div>

        <div class="form-group">
            <label>Temple Image 2</label>
            <input type="file" name="temple_images[]" id="templeImage2" class="form-control" accept="image/*">
            <div class="row mt-3" id="previewTemple2"></div>
        </div>

        <div class="form-group">
            <label>Temple Image 3</label>
            <input type="file" name="temple_images[]" id="templeImage3" class="form-control" accept="image/*">
            <div class="row mt-3" id="previewTemple3"></div>
        </div>

        <div class="form-group">
            <label>Temple Image 4</label>
            <input type="file" name="temple_images[]" id="templeImage4" class="form-control" accept="image/*">
            <div class="row mt-3" id="previewTemple4"></div>
        </div>





        {{-- Submit --}}
        <div class="form-group mt-4 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary">Save Temple</button>

        </div>
        <script>
            function previewSingleImage(inputId, previewId) {
                let input = document.getElementById(inputId);
                let previewContainer = document.getElementById(previewId);

                input.addEventListener('change', function(event) {
                    previewContainer.innerHTML = ""; // clear old preview
                    let file = event.target.files[0];

                    if (file) {
                        let reader = new FileReader();
                        reader.onload = function(e) {
                            let col = document.createElement('div');
                            col.className = "col-md-2 mb-3"; // 6 per row
                            col.innerHTML = `
                    <div class="card shadow-sm border-0">
                        <img src="${e.target.result}" class="img-fluid rounded" style="height:120px; object-fit:cover;">
                    </div>
                `;
                            previewContainer.appendChild(col);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            // Attach preview for 4 inputs
            previewSingleImage("templeImage1", "previewTemple1");
            previewSingleImage("templeImage2", "previewTemple2");
            previewSingleImage("templeImage3", "previewTemple3");
            previewSingleImage("templeImage4", "previewTemple4");
        </script>

    </form>
</div>
@endsection