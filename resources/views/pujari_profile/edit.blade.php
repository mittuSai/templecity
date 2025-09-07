@extends('include.app')

@section('content')
<div class="card mt-3">
    <div class="card-header">
        <h4>Edit Profile Update</h4>
    </div>

    <div class="card-body">
        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        {{-- Edit Form --}}
        <form action="{{ route('profileupdate.update', $pujari->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Profile Photo</label>
                <input type="file" name="profile_photo" class="form-control" accept="image/*">
                @if($pujari->profile_photo)
                    <small>Current: <img src="{{ asset('uploads/' . $pujari->profile_photo) }}" height="40"></small>
                @endif
            </div>

            @php
                $titles = [
                    'Sri', 'Shri', 'Pujari', 'Veda Pandit', 'Agama Pandit', 'Smarta Pandit',
                    'Karmakand Pandit', 'Purohit', 'Muhurth Siddanti', 'Archaka Pujari',
                    'Guruji', 'Sadguru', 'Paramahamsa', 'Bhagavatottama',
                    'Astro Expert (Jyotishulu)', 'Vastu Pandit', 'Yantra Siddhanti',
                    'Siddhamtulu', 'Temple Pujari', 'Acharya', 'Pravachana Kartha',
                    'Avadhani', 'Shastri', 'Brahmasri', 'Upadhyaya', 'Dikshitulu',
                    'Vedamurti', 'Jagadguru', 'Mahamandaleshwar'
                ];
            @endphp

            <div class="form-group">
                <label>Spiritual Title</label>
                <select name="spiritual_title" class="form-control" required>
                    <option value="">-- Select Spiritual Title --</option>
                    @foreach($titles as $title)
                        <option value="{{ $title }}" {{ old('spiritual_title', $pujari->spiritual_title) == $title ? 'selected' : '' }}>
                            {{ $title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Prefix</label>
                <select name="prefix" class="form-control">
                    <option value="">-- Select Prefix --</option>
                    <option value="Sri" {{ old('prefix', $pujari->prefix) == 'Sri' ? 'selected' : '' }}>Sri</option>
                    <option value="Shri" {{ old('prefix', $pujari->prefix) == 'Shri' ? 'selected' : '' }}>Shri</option>
                </select>
            </div>

            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="full_name" class="form-control" required
                       value="{{ old('full_name', $pujari->full_name) }}"
                       placeholder="e.g. Sri Ramachandra Shastri">
            </div>

            <div class="form-group">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="">-- Select Gender --</option>
                    <option value="Male" {{ old('gender', $pujari->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender', $pujari->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ old('gender', $pujari->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div class="form-group">
                <label>Age / Date of Birth</label>
                <input type="date" name="dob" class="form-control"
                       value="{{ old('dob', $pujari->dob) }}">
            </div>

            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" name="contact_number" class="form-control" required
                       value="{{ old('contact_number', $pujari->contact_number) }}">
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" required
                       value="{{ old('email', $pujari->email) }}">
            </div>

            <div class="form-group">
                <button class="btn btn-success" type="submit">Update</button>
                <a href="{{ route('profileupdate.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
