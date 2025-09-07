@extends('include.app')

@section('content')
    <div class="card mt-4">
        <div class="card-header">
            <h4>Add Profile</h4>
        </div>
        <div class="card-body">
            @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

     <form action="{{ route('profileupdate.store') }}" method="POST" enctype="multipart/form-data" id="addSpiritualProfileForm" autocomplete="off">
    @csrf
  {{-- <input type="hidden" name="pujari_id" value="{{ $profile_id }}"> --}}
    <div class="form-group">
        <label>Profile Photo</label>
        <input type="file" name="profile_photo" class="form-control" accept="image/*" required>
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
                <option value="{{ $title }}" {{ old('spiritual_title', $doctor->spiritual_title ?? '') == $title ? 'selected' : '' }}>
                    {{ $title }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Prefix</label>
        <select name="prefix" class="form-control">
            <option value="">-- Select Prefix --</option>
            <option value="Sri" {{ old('prefix', $doctor->prefix ?? '') == 'Sri' ? 'selected' : '' }}>Sri</option>
            <option value="Shri" {{ old('prefix', $doctor->prefix ?? '') == 'Shri' ? 'selected' : '' }}>Shri</option>
        </select>
    </div>

    <div class="form-group">
        <label>Full Name</label>
        <input type="text" name="full_name" class="form-control" required
               value="{{ old('full_name', $doctor->full_name ?? '') }}"
               placeholder="e.g. Sri Ramachandra Shastri">
    </div>

    <div class="form-group">
        <label>Gender</label>
        <select name="gender" class="form-control" required>
            <option value="">-- Select Gender --</option>
            <option value="Male" {{ old('gender', $doctor->gender ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ old('gender', $doctor->gender ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
            <option value="Other" {{ old('gender', $doctor->gender ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
        </select>
    </div>

    <div class="form-group">
        <label>Age / Date of Birth</label>
        <input type="date" name="dob" class="form-control"
               value="{{ old('dob', $doctor->dob ?? '') }}">
    </div>

    <div class="form-group">
        <label>Contact Number</label>
        <input type="text" name="contact_number" class="form-control" required
               value="{{ old('contact_number', $doctor->contact_number ?? '') }}">
    </div>

    <div class="form-group">
        <label>Email Address</label>
        <input type="email" name="email" class="form-control" required
               value="{{ old('email', $doctor->email ?? '') }}">
    </div>

    <div class="form-group">
        <button class="btn btn-primary" type="submit">Submit</button>
        <a href="{{ route('profileupdate.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>

        </div>
    </div>
@endsection
