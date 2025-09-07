@extends('include.app')

@section('header')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('contact-form');
            const successMessage = document.getElementById('success-message');

            if (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    // You would normally use AJAX or let the backend process this
                    form.style.display = 'none';
                    successMessage.style.display = 'block';
                });
            }
        });
    </script>
@endsection

@section('content')
    <div class="card mt-3">
        <div class="card-header">
            <h4>{{ __('Contact Us') }}</h4>
            <div class="border-bottom-0 border-dark border"></div>
        </div>
        <div class="card-body">

            <div id="success-message" style="display:none;">
                <div class="alert alert-success">
                    {{ __('Your message has been submitted successfully.') }}
                </div>
            </div>

            <form autocomplete="off" class="form-group form-border" action="" method="post" id="contact-form">
                @csrf

                <div class="form-group">
                    <label>{{ __('Name') }}</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>{{ __('Email') }}</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>{{ __('Message') }}</label>
                    <textarea name="message" class="form-control" rows="4" required></textarea>
                </div>

                <div class="form-group">
                    <input class="btn btn-primary mr-1" type="submit" value="{{ __('Submit') }}">
                </div>
            </form>
        </div>
    </div>
@endsection
