@extends('include.app')

@section('content')
<div class="card mt-4">
    <div class="card-header">
        <h4>Edit Location Details</h4>
    </div>
    <div class="card-body">

        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('locations.update', $location->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="state">State</label>
                <select name="state" id="state" class="form-control" required>
                    <option value="">-- Select State --</option>
                    @foreach(['Andhra Pradesh', 'Telangana', 'Tamil Nadu', 'Maharashtra'] as $state)
                        <option value="{{ $state }}"
                            {{ old('state', $location->state) == $state ? 'selected' : '' }}>
                            {{ $state }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="district">District</label>
                <input type="text" name="district" id="district" class="form-control"
                       value="{{ old('district', $location->district) }}" required>
            </div>

            <div class="form-group">
                <label for="city">City / Town</label>
                <select name="city" id="city" class="form-control" required>
                    <option value="">-- Select City / Town --</option>
                    @foreach(['Hyderabad', 'Varanasi', 'Ujjain', 'Chennai'] as $city)
                        <option value="{{ $city }}"
                            {{ old('city', $location->city) == $city ? 'selected' : '' }}>
                            {{ $city }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="mandal">Mandal / Jilla</label>
                <input type="text" name="mandal" id="mandal" class="form-control"
                       value="{{ old('mandal', $location->mandal) }}">
            </div>

            <div class="form-group">
                <label for="village">Village</label>
                <input type="text" name="village" id="village" class="form-control"
                       value="{{ old('village', $location->village) }}">
            </div>

            <div class="form-group">
                <label for="pincode">Pincode</label>
                <input type="number" name="pincode" id="pincode" class="form-control"
                       value="{{ old('pincode', $location->pincode) }}" required>
            </div>

            <div class="form-group">
                <label for="full_address">Full Address - H.No / Street</label>
                <input type="text" name="full_address" id="full_address" class="form-control"
                       value="{{ old('full_address', $location->full_address) }}">
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Update Location</button>
                <a href="{{ route('locations.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
