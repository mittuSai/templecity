@extends('include.app')

@section('header')
<script src="{{ asset('asset/script/editTempleProfile.js') }}"></script>
<link rel="stylesheet" href="{{ asset('asset/style/editTempleProfile.css') }}">
@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <h4>Edit Temple - {{ $temple->temple_name }}</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('temples.update', $temple->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Temple Name & Tagline --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Temple Name <span class="text-danger">*</span></label>
                    <input type="text" name="temple_name"
                        value="{{ old('temple_name', $temple->temple_name) }}"
                        class="form-control @error('temple_name') is-invalid @enderror">
                    @error('temple_name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6">
                    <label>Tagline</label>
                    <input type="text" name="tagline"
                        value="{{ old('tagline', $temple->tagline) }}"
                        class="form-control @error('tagline') is-invalid @enderror">
                    @error('tagline') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            {{-- Location & Landmark --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Location</label>
                    <input type="text" name="location"
                        value="{{ old('location', $temple->location) }}"
                        class="form-control @error('location') is-invalid @enderror">
                    @error('location') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6">
                    <label>Landmark</label>
                    <input type="text" name="landmark"
                        value="{{ old('landmark', $temple->landmark) }}"
                        class="form-control @error('landmark') is-invalid @enderror">
                    @error('landmark') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            {{-- Opening & Closing Time --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Opening Time</label>
                    <input type="time" name="opening_time"
                        value="{{ old('opening_time', $temple->opening_time) }}"
                        class="form-control @error('opening_time') is-invalid @enderror">
                    @error('opening_time') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6">
                    <label>Closing Time</label>
                    <input type="time" name="closing_time"
                        value="{{ old('closing_time', $temple->closing_time) }}"
                        class="form-control @error('closing_time') is-invalid @enderror">
                    @error('closing_time') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            {{-- Trust Info & Guidelines --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>Trust Info</label>
                    <input type="text" name="trust_info"
                        value="{{ old('trust_info', $temple->trust_info) }}"
                        class="form-control @error('trust_info') is-invalid @enderror">
                    @error('trust_info') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6">
                    <label>Facilities & Guidelines</label>
                    <textarea name="facilities_guidelines"
                        class="form-control @error('facilities_guidelines') is-invalid @enderror">{{ old('facilities_guidelines', $temple->facilities_guidelines) }}</textarea>
                    @error('facilities_guidelines') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            {{-- How to Reach & History --}}
            <div class="row mb-3">
                <div class="col-md-6">
                    <label>How to Reach</label>
                    <textarea name="how_to_reach"
                        class="form-control @error('how_to_reach') is-invalid @enderror">{{ old('how_to_reach', $temple->how_to_reach) }}</textarea>
                    @error('how_to_reach') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6">
                    <label>History & Significance</label>
                    <textarea name="history_significance"
                        class="form-control @error('history_significance') is-invalid @enderror">{{ old('history_significance', $temple->history_significance) }}</textarea>
                    @error('history_significance') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            {{-- Rituals --}}
            <div class="row mb-3">
                <div class="col-md-12">
                    <label>Rituals</label>
                    <textarea name="rituals"
                        class="form-control @error('rituals') is-invalid @enderror">{{ old('rituals', $temple->rituals) }}</textarea>
                    @error('rituals') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
            </div>

            <input type="hidden" name="status" value="{{ $temple->status ?? 'pending' }}">

            {{-- Temple Images --}}
            @for ($i = 0; $i < 4; $i++)
                <div class="form-group mb-3">
                <label>Temple Image {{ $i+1 }}</label>
                <input type="file" name="temple_images[{{ $i }}]" id="templeImage{{ $i+1 }}"
                    class="form-control @error(" temple_images.$i") is-invalid @enderror" accept="image/*">
                @error("temple_images.$i") <small class="text-danger">{{ $message }}</small> @enderror

                <div class="row mt-3" id="previewTemple{{ $i+1 }}">
                    @if(isset($temple->images[$i]))
                    <div class="col-md-2 mb-3">
                        <img src="{{ asset('storage/'.$temple->images[$i]->image_path) }}"
                            class="img-fluid rounded border" style="height:120px; object-fit:cover;">
                    </div>
                    @endif
                </div>
    </div>
    @endfor

    <div class="text-end">
        <button type="submit" class="btn btn-success">Update Temple</button>
        <a href="{{ route('temples.show', $temple->id) }}" class="btn btn-secondary">Cancel</a>
    </div>
    </form>
</div>
</div>

<script>
    function previewSingleImage(inputId, previewId) {
        let input = document.getElementById(inputId);
        let previewContainer = document.getElementById(previewId);

        input.addEventListener('change', function(event) {
            previewContainer.innerHTML = "";
            let file = event.target.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    previewContainer.innerHTML = `
                    <div class="col-md-2 mb-3">
                        <img src="${e.target.result}" class="img-fluid rounded border" style="height:120px; object-fit:cover;">
                    </div>
                `;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    previewSingleImage("templeImage1", "previewTemple1");
    previewSingleImage("templeImage2", "previewTemple2");
    previewSingleImage("templeImage3", "previewTemple3");
    previewSingleImage("templeImage4", "previewTemple4");
</script>

@endsection