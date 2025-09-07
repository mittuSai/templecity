@extends('include.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>{{ isset($templeService) ? 'Edit Temple Service' : 'Add Temple Service' }}</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('temple-service.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Service Name --}}
            <div class="mb-3">
                <label for="name">Service Name</label>
                <input type="text" id="name" name="name" class="form-control"
                    value="{{ old('name',$templeService->name ?? '') }}" required>
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <!-- Temple Name -->
            <div class="form-group mb-3">
                <label for="temple_id">Temple Name</label>
                <select name="temple_id" id="temple_id" class="form-control">
                    <option value="">Select Temple</option>
                    @foreach($temples as $temple)
                    <option value="{{ $temple->id }}"
                        {{ old('temple_id', $templeService->temple_id ?? '') == $temple->id ? 'selected' : '' }}>
                        {{ $temple->temple_name }}
                    </option>
                    @endforeach
                </select>
                @error('temple_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            {{-- Date --}}
            <div class="mb-3">
                <label for="date">Date</label>
                <input type="date" id="date" name="date" class="form-control"
                    value="{{ old('date',$templeService->date ?? '') }}" required>
                @error('date') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Price --}}
            <div class="mb-3">
                <label for="price">Price</label>
                <input type="number" step="0.01" id="price" name="price" class="form-control"
                    value="{{ old('price',$templeService->price ?? '') }}" required>
                @error('price') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            {{-- Image --}}
            <div class="mb-3">
                <label for="image">Upload Image</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*" required value="">
                @error('image') <small class="text-danger">{{ $message }}</small> @enderror

                {{-- Preview --}}
                <div class="mt-2">
                    <img src="{{ isset($templeService) && $templeService->image ? Storage::url($templeService->image) : '' }}"
                        id="imagePreview"
                        class="img-fluid rounded shadow {{ isset($templeService) && $templeService->image ? '' : 'd-none' }}"
                        width="150">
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
                        } else {
                            preview.src = "";
                            preview.classList.add('d-none');
                        }
                    });
                </script>

                {{-- Submit --}}
                <button type="submit" class="btn btn-success">Add Service</button>
        </form>
    </div>
</div>
@endsection