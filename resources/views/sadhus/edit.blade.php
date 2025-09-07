@extends('include.app')

@section('header')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBkrsDyM5XzvbiOjgzrQ2grE7q1MhE1XZQ&libraries=places&loading=async&callback=initAutocomplete" defer></script>

<script>
    function initAutocomplete() {
        const input = document.getElementById('autocomplete');
        const autocomplete = new google.maps.places.Autocomplete(input, {
            fields: ['formatted_address', 'geometry']
        });
        autocomplete.addListener('place_changed', () => {
            const place = autocomplete.getPlace();
            if (place.geometry && place.formatted_address) {
                document.getElementById('location').value = place.formatted_address;
                document.getElementById('latitude').value = place.geometry.location.lat();
                document.getElementById('longitude').value = place.geometry.location.lng();
            } else {
                document.getElementById('location').value = '';
                document.getElementById('latitude').value = '';
                document.getElementById('longitude').value = '';
            }
        });
    }

    $(document).ready(function() {
        $('#image').change(function() {
            const [file] = this.files;
            if (file) {
                $('#preview').attr('src', URL.createObjectURL(file)).show();
            } else {
                $('#preview').hide();
            }
        });
    });
</script>
@endsection

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h4>Edit Sadhu</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('sadhus.update', $sadhu->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ $sadhu->name }}" required>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="{{ $sadhu->phone }}">
                </div>
                <div class="mb-3">
                    <label for="autocomplete" class="form-label">Location (search and select)</label>
                    <input type="text" id="autocomplete" class="form-control" placeholder="Start typing a location..." value="{{ $sadhu->location }}">
                    <input type="hidden" name="location" id="location" value="{{ $sadhu->location }}">
                    <input type="hidden" name="latitude" id="latitude" value="{{ $sadhu->latitude }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ $sadhu->longitude }}">
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" name="image" id="image" class="form-control">
                   @if($sadhu->image)
    <img id="preview" src="{{ asset($sadhu->image) }}" style="width: 70px; margin-top: 5px;" alt="Image Preview">
@else
    <img id="preview" src="" style="width: 70px; margin-top: 5px; display: none;" alt="Image Preview">
@endif
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-success me-2">Save</button>
                    <a href="{{ route('sadhus.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection