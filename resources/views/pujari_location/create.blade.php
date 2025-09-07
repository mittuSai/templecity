@extends('include.app')

@section('content')
<div class="card mt-4">
    <div class="card-header">
        <h4>Add Location Details</h4>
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

        <form action="{{ route('pujarilocations.store') }}" method="POST">
            @csrf
  <input type="hidden" name="pujari_id" value="{{ $profile_id }}">

            <div class="form-group">
                <label for="state">State</label>
                <select name="state" id="state" class="form-control" required>
                    <option value="">-- Select State --</option>
                    @foreach(['Andhra Pradesh', 'Telangana', 'Tamil Nadu', 'Maharashtra'] as $state)
                        <option value="{{ $state }}" {{ old('state') == $state ? 'selected' : '' }}>
                            {{ $state }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="district">District</label>
                <input type="text" name="district" id="district" class="form-control"
                       placeholder="e.g., Ranga Reddy" value="{{ old('district') }}" required>
            </div>

            <div class="form-group">
                <label for="city">City / Town</label>
                <select name="city" id="city" class="form-control" required>
                    <option value="">-- Select City / Town --</option>
                    @foreach(['Hyderabad', 'Varanasi', 'Ujjain', 'Chennai'] as $city)
                        <option value="{{ $city }}" {{ old('city') == $city ? 'selected' : '' }}>
                            {{ $city }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="mandal">Mandal / Jilla</label>
                <input type="text" name="mandal" id="mandal" class="form-control"
                       placeholder="e.g., Khammam, Suryapet" value="{{ old('mandal') }}">
            </div>

            <div class="form-group">
                <label for="village">Village</label>
                <input type="text" name="village" id="village" class="form-control"
                       placeholder="Enter village name" value="{{ old('village') }}">
            </div>

            <div class="form-group">
                <label for="pincode">Pincode</label>
                <input type="number" name="pincode" id="pincode" class="form-control"
                       placeholder="e.g., 500001" value="{{ old('pincode') }}" required>
            </div>

            <div class="form-group">
                <label for="full_address">Full Address - H.No / Street</label>
                <input type="text" name="full_address" id="full_address" class="form-control"
                       placeholder="e.g., H.No. 123, Main Street" value="{{ old('full_address') }}">
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-primary">Save Location</button>
                <a href="{{ route('pujarilocations.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
