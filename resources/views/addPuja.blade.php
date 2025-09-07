@extends('include.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>{{ isset($puja) ? 'Edit Puja' : 'Add Puja' }}</h4>
    </div>

    <div class="card-body">
        <form action="{{ isset($puja) ? route('puja.update', $puja->id) : route('puja.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($puja))
            @method('PUT')
            @endif

            <!-- Temple Name -->
            <div class="form-group mb-3">
                <label for="temple_id">Temple Name</label>
                <select name="temple_id" id="temple_id" class="form-control">
                    <option value="">Select Temple</option>
                    @foreach($temples as $temple)
                    <option value="{{ $temple->id }}" {{ isset($puja) && $puja->temple_id == $temple->id ? 'selected' : '' }}>
                        {{ $temple->temple_name }}
                    </option>
                    @endforeach
                </select>
                @error('temple_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Puja Name -->
            <div class="form-group mb-3">
                <label for="name">Puja Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ $puja->name ?? '' }}">
                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Puja Type -->
            <div class="form-group mb-3">
                <label for="type">Puja Type</label>
                <input type="text" name="type" id="type" class="form-control" value="{{ $puja->type ?? '' }}">
                @error('type') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- First Date -->
            <div class="form-group mb-3">
                <label for="first_date">First Date</label>
                <input type="date" name="first_date" id="first_date" class="form-control" value="{{ $puja->first_date ?? '' }}">
                @error('first_date') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Last Date -->
            <div class="form-group mb-3">
                <label for="last_date">Last Date</label>
                <input type="date" name="last_date" id="last_date" class="form-control" value="{{ $puja->last_date ?? '' }}">
                @error('last_date') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Puja Duration -->
            <div class="form-group mb-3">
                <label for="duration">Puja Duration</label>
                <input type="text" name="duration" id="duration" class="form-control" value="{{ $puja->duration ?? '' }}">
                @error('duration') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Frequency -->
            <div class="form-group mb-3">
                <label for="frequency">Frequency</label>
                <select name="frequency" id="frequency" class="form-control">
                    <option value="">Select Frequency</option>
                    <option value="daily" {{ isset($puja) && $puja->frequency == 'daily' ? 'selected' : '' }}>Daily</option>
                    <option value="weekly" {{ isset($puja) && $puja->frequency == 'weekly' ? 'selected' : '' }}>Weekly</option>
                    <option value="monthly" {{ isset($puja) && $puja->frequency == 'monthly' ? 'selected' : '' }}>Monthly</option>
                </select>
                @error('frequency') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Amount -->
            <div class="form-group mb-3">
                <label for="amount">Amount</label>
                <input type="number" name="amount" id="amount" class="form-control" value="{{ $puja->amount ?? '' }}">
                @error('amount') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- About -->
            <div class="form-group mb-3">
                <label for="about">About</label>
                <input type="hidden" name="about" id="about_input" value="{{ $puja->about ?? '' }}">
                <div id="about_editor">{!! $puja->about ?? '' !!}</div>
                @error('about_input') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Procedure -->
            <div class="form-group mb-3">
                <label for="procedure">Procedure</label>
                <input type="hidden" name="procedure" id="procedure_input" value="{{ $puja->procedure ?? '' }}">
                <div id="procedure_editor">{!! $puja->procedure ?? '' !!}</div>
                @error('procedure_input') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Slokam -->
            <div class="form-group mb-3">
                <label for="slokam">Slokam</label>
                <input type="hidden" name="slokam" id="slokam_input" value="{{ $puja->slokam ?? '' }}">
                <div id="slokam_editor">{!! $puja->slokam ?? '' !!}</div>
                @error('slokam_input') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Benefits -->
            <div class="form-group mb-3">
                <label for="benefits">Benefits</label>
                <input type="hidden" name="benefits" id="benefits_input" value="{{ $puja->benefits ?? '' }}">
                <div id="benefits_editor">{!! $puja->benefits ?? '' !!}</div>
                @error('benefits_input') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <!-- Image -->
            <div class="form-group mb-3">
                <label for="image">Image</label>
                <input type="file" name="image" id="image" class="form-control" onchange="previewImage(event)">
                @error('image') <small class="text-danger">{{ $message }}</small> @enderror
                @if(isset($puja) && $puja->image)
                <div style="margin-top:10px;">
                    <p>Current Image:</p>
                    <img id="image_preview" src="{{ asset($puja->image) }}" alt="Image Preview" style="max-width: 200px;">
                </div>
                @else
                <img id="image_preview" src="" alt="Image Preview" style="max-width: 200px; margin-top: 10px; display:none;">
                @endif
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary">{{ isset($puja) ? 'Update' : 'Save' }}</button>
        </form>
    </div>
</div>
<!-- Quill Editor -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>

<script>
    // Initialize Quill editors
    var aboutEditor = new Quill('#about_editor', {
        theme: 'snow'
    });
    var procedureEditor = new Quill('#procedure_editor', {
        theme: 'snow'
    });
    var slokamEditor = new Quill('#slokam_editor', {
        theme: 'snow'
    });
    var benefitsEditor = new Quill('#benefits_editor', {
        theme: 'snow'
    });

    // Set initial content
    aboutEditor.root.innerHTML = document.getElementById('about_input').value;
    procedureEditor.root.innerHTML = document.getElementById('procedure_input').value;
    slokamEditor.root.innerHTML = document.getElementById('slokam_input').value;
    benefitsEditor.root.innerHTML = document.getElementById('benefits_input').value;

    // On form submit, update hidden inputs
    document.querySelector('form').addEventListener('submit', function() {
        document.getElementById('about_input').value = aboutEditor.root.innerHTML;
        document.getElementById('procedure_input').value = procedureEditor.root.innerHTML;
        document.getElementById('slokam_input').value = slokamEditor.root.innerHTML;
        document.getElementById('benefits_input').value = benefitsEditor.root.innerHTML;
    });

    // Image preview

    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function() {
            var output = document.getElementById('image_preview');
            output.src = reader.result;
            output.style.display = 'block';
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>

@endsection