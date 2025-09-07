@extends('include.app')
@section('header')
<script src="{{ asset('asset/script/viewDoctorProfile.js') }}"></script>
<link rel="stylesheet" href="{{ asset('asset/style/viewDoctorProfile.css') }}">
@endsection

@section('content')
<input type="hidden" value="{{ $doctor->id }}" id="doctorId">

<div class="card">
    <div class="card-header">
        <img class="rounded-circle img-border mr-2" width="40" height="40"
            src="{{ env('FILES_BASE_URL') }}{{ $doctor->image }}" alt="">
        <h4>
            {{ $doctor->name }} / {{ $doctor->doctor_number }}
        </h4>


        {{-- Doctor Status --}}
        @if ($doctor->status == $doctorStatus['statusDoctorPending'])
        <span class="badge bg-warning text-white ">{{ __('Pending Review') }} </span>
        @elseif($doctor->status == $doctorStatus['statusDoctorApproved'])
        <span class="badge bg-success text-white ">{{ __('Active') }} </span>
        @elseif($doctor->status == $doctorStatus['statusDoctorBanned'])
        <span class="badge bg-danger text-white ">{{ __('Banned') }} </span>
        @elseif($doctor->status == 3)
        <span class="badge bg-danger text-white ">{{ __('Rejected') }} </span>
        @endif



        {{-- Action Buttons --}}
        @if ($doctor->status == $doctorStatus['statusDoctorPending'] || $doctor->status == 3)
        <a href="" id="approveDoctor" class="ml-auto btn btn-success activateDoctor">{{ __('Approve Doctor') }}</a>
        @elseif($doctor->status == $doctorStatus['statusDoctorApproved'])
        <a href="" id="banDoctor" class="ml-auto btn btn-danger text-white">{{ __('Ban Doctor') }}</a>
        @elseif($doctor->status == $doctorStatus['statusDoctorBanned'])
        <a href="" id="activateDoctor" class="ml-auto btn btn-success activateDoctor">{{ __('Activate Doctor') }}</a>
        @endif
        @if ($doctor->status == $doctorStatus['statusDoctorPending'])

        <a href="#" id="rejectDoctor" class="ml-auto btn btn-warning text-white">
            {{ __('Reject Pujari') }}
        </a>
        @endif

    </div>
    <div class="card-body">

        <div class="form-row">

            <div class="col-md-2">
                <label class="mb-0 text-grey" for="">{{ __('Mobile Number') }}</label>
                <p class="mt-0 p-data">{{ $doctor->visible_mobile_number }}</p>
            </div>
            <div class="col-md-2">
                <label class="mb-0 text-grey d-block" for="">{{ __('Gender') }}</label>
                @if ($doctor->gender == 1)
                <span class="badge bg-primary text-white ">{{ __('Male') }}</span>
                @else
                <span class="badge bg-info text-white ">{{ __('Female') }}</span>
                @endif
            </div>
            {{--
                <div class="col-md-2">
                    <label class="mb-0 text-grey d-block" for="">{{ __('Category') }}</label>
            <span class="badge bg-primary text-white mr-2">{{ $doctor->category->title }}</span>
        </div> --}}

        {{-- Online consultation --}}
        <div class="col-md-2">
            <label class="mb-0 text-grey" for="">{{ __('Online Consultation') }}</label>
            @if ($doctor->online_consultation == 0)
            <p class="mt-0 p-data">{{ __('No') }}</p>
            @else
            <p class="mt-0 p-data">{{ __('Yes') }}</p>
            @endif
        </div>
        {{-- Clinic consultation --}}
        <div class="col-md-2">
            <label class="mb-0 text-grey" for="">{{ __('Clinic Consultation') }}</label>
            @if ($doctor->clinic_consultation == 0)
            <p class="mt-0 p-data">{{ __('No') }}</p>
            @else
            <p class="mt-0 p-data">{{ __('Yes') }}</p>
            @endif
        </div>

    </div>

    <div class="form-row mt-3">
        <div class="col-md-2">
            <label class="mb-0 text-grey" for="">{{ __('Wallet') }}</label>
            <p class="mt-0 p-data">{{ $settings->currency }}{{ $doctor->wallet }}</p>
        </div>
        <div class="col-md-2">
            <label class="mb-0 text-grey" for="">{{ __('Lifetime Earnings') }}</label>
            <p class="mt-0 p-data">{{ $settings->currency }}{{ $doctor->lifetime_earnings }}</p>
        </div>
        <div class="col-md-2">
            <label class="mb-0 text-grey" for="">{{ __('Total Patients Cured') }}</label>
            <p class="mt-0 p-data">{{ $doctor->total_patients_cured }}</p>
        </div>

        <div class="col-md-2">
            <label class="mb-0 text-grey" for="">{{ __('Overall Rating') }}</label>
            <p class="mt-0 p-data">{{ $doctor->rating }}</p>
        </div>

        {{-- On Vacation Status --}}
        <div class="col-md-2">
            <label class="mb-0 text-grey" for="">{{ __('On Vacation') }}</label>
            @if ($doctor->on_vacation == 0)
            <p class="mt-0 p-data">{{ __('No') }}</p>
            @else
            <p class="mt-0 p-data">{{ __('Yes') }}</p>
            @endif
        </div>
    </div>
    <div class="form-row mt-2">
        <div class="col-md-2">
            <div class="bank-details">
                <span>{{ __('Bank Details :') }}</span>
                @if ($doctor->bankAccount != null)
                <span class="text-dark font-14">{{ __('Holder : ') }}{{ $doctor->bankAccount->holder }}</span>
                <span class="text-dark font-14">{{ __('Bank : ') }}{{ $doctor->bankAccount->bank_name }}</span>
                <span
                    class="text-dark font-14">{{ __('Account : ') }}{{ $doctor->bankAccount->account_number }}</span>
                <span
                    class="text-dark font-14">{{ __('Swift Code : ') }}{{ $doctor->bankAccount->swift_code }}</span>
                <a id="chequePhoto" data-cheque="{{ env('FILES_BASE_URL') . $doctor->bankAccount->cheque_photo }}"
                    target="_blank" class="badge bg-primary text-white mt-1" href="">{{ __('Cheque Photo') }}</a>
                @endif
            </div>
        </div>
        <div class="col-md-2">
            {{-- <div class="bank-details">
                        <span>{{ __('Clinic Details :') }}</span>

            <span class="text-dark font-14">{{ __('Clinic Name : ') }}{{ $doctor->clinic_name }}</span>
            <span class="text-dark font-14">{{ __('Clinic Address : ') }}{{ $doctor->clinic_address }}</span>

            <a target="_blank" class="badge bg-primary text-white mt-1"
                href="https://www.google.com/maps/?q={{ $doctor->clinic_lat }},{{ $doctor->clinic_long }}">{{
                            __('Click To Locate') }}</a>

        </div> --}}
    </div>
</div>

</div>
</div>


<div class="card">
    <div class="card-header">
        <ul class="nav nav-pills border-b  ml-0">

            <li role="presentation" class="nav-item"><a class="nav-link pointer active" href="#tabDetails"
                    aria-controls="home" role="tab" data-toggle="tab">{{ __('Details') }}<span
                        class="badge badge-transparent "></span></a>
            </li>

            <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#tabAppointments" role="tab"
                    aria-controls="tabAppointments" data-toggle="tab">{{ __('Appointments') }}
                    <span class="badge badge-transparent "></span></a>
            </li>

            <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#tabReviews" role="tab"
                    aria-controls="tabReviews" data-toggle="tab">{{ __('Reviews') }}
                    <span class="badge badge-transparent "></span></a>
            </li>

            <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#tabWallet" role="tab"
                    data-toggle="tab">{{ __('Wallet') }}
                    <span class="badge badge-transparent "></span></a>
            </li>
            <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#tabPayOuts" role="tab"
                    data-toggle="tab">{{ __('Payouts') }}
                    <span class="badge badge-transparent "></span></a>
            </li>
            <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#tabEarningHistory" role="tab"
                    data-toggle="tab">{{ __('Earnings') }}
                    <span class="badge badge-transparent "></span></a>
            </li>

            <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#tabServices" role="tab"
                    data-toggle="tab">{{ __('Services') }}
                    <span class="badge badge-transparent "></span></a>
            </li>
            <!--  <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#tabExpertise"
                            role="tab" data-toggle="tab">{{ __('Expertise') }}
                            <span class="badge badge-transparent "></span></a>
                    </li> -->
            <!--  <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#tabExperience"
                            role="tab" data-toggle="tab">{{ __('Experience') }}
                            <span class="badge badge-transparent "></span></a>
                    </li> -->
            <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#tabServiceLocations" role="tab"
                    data-toggle="tab">{{ __('Service Locations') }}
                    <span class="badge badge-transparent "></span></a>
            </li>

            <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#tabAwards" role="tab"
                    data-toggle="tab">{{ __('Awards') }}
                    <span class="badge badge-transparent "></span></a>
            </li>
            <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#tabHolidays" role="tab"
                    data-toggle="tab">{{ __('Holidays') }}
                    <span class="badge badge-transparent "></span></a>
            </li>
            <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#tabSlots" role="tabSlots"
                    data-toggle="tab">{{ __('Slots') }}
                    <span class="badge badge-transparent "></span></a>
            </li>



        </ul>
    </div>

    <div class="card-body">
        <div class="tab-content tabs" id="home">

            {{-- Details --}}
            <div role="tabpanel" class="tab-pane active" id="tabDetails">
                <div class="row">
                    <div class="form-group mt-0">
                        <div class="d-flex mb-2">
                            <div class="salon_image">
                                <a class="docProfileImage" data-cheque="{{ env('FILES_BASE_URL') . $doctor->image }}"
                                    target="_blank" href="" data-toggle="modal" data-target="#docProfileImageModal">
                                    <img width="100" class="rounded" height="100"
                                        src="{{ env('FILES_BASE_URL') }}{{ $doctor->image }}" alt=""></a>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-0">
                        <div class="d-flex mb-2">
                            <div class="salon_image">
                                <a class="docProfileImage" data-cheque="{{ env('FILES_BASE_URL') . $doctor->image }}"
                                    target="_blank" href=""> <img width="100" class="rounded" height="100"
                                        src="{{ env('FILES_BASE_URL') }}{{ $doctor->aadhar }}" alt=""></a>
                            </div>
                        </div>
                    </div>

                    <div class="form-group mt-0">
                        <div class="d-flex mb-2">
                            <div class="salon_image">
                                <a class="docProfileImage" data-cheque="{{ env('FILES_BASE_URL') . $doctor->image }}"
                                    target="_blank" href=""> <img width="100" class="rounded" height="100"
                                        src="{{ env('FILES_BASE_URL') }}{{ $doctor->pan }}" alt=""></a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- <a id="chequePhoto" data-cheque="{{ env('FILES_BASE_URL') . $doctor->bankAccount->cheque_photo }}"
                target="_blank" class="badge bg-primary text-white mt-1" href="">{{ __('Cheque Photo') }}</a> --}}


                <form action="" method="post" enctype="multipart/form-data" class="" id="doctorDetailsForm"
                    autocomplete="off">
                    @csrf

                    <input type="hidden" name="id" value="{{ $doctor->id }}">

                    <div class="form-row ">
                        <!--  <div class="form-group col-md-3">
                                    <label for="">{{ __('Designation') }}</label>
                                    <input type="text" class="form-control" name="designation"
                                        value="{{ $doctor->designation }}">
                                </div> -->
                        <div class="form-group col-md-3">
                            <label for="">{{ __('Languages Spoken') }}</label>
                            <input type="text" class="form-control" name="languages_spoken"
                                value="{{ $doctor->languages_spoken }}">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="">{{ __('Experience Years') }}</label>
                            <input type="number" class="form-control" name="experience_year"
                                value="{{ $doctor->experience_year }}">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="">{{ __('Consultation range') }}</label>
                            <input type="text" class="form-control" name="consultation_fee"
                                value="{{ $doctor->basic_amount }}  -  {{ $doctor->higher_amount }}" disabled>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="">{{ __('Consultation Fees') }}</label>
                            <input type="number" class="form-control" name="consultation_fee"
                                value="{{ $doctor->consultation_fee }}">
                        </div>
                    </div>

                    <!--  <div class="form-row ">
                                <div class="form-group col-md-4">
                                    <label for="">{{ __('Degrees') }}</label>
                                    <textarea style="height:100px !important;" type="text" class="form-control" name="degrees">{{ $doctor->degrees }}</textarea>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="">{{ __('About') }}</label>
                                    <textarea style="height:100px !important;" type="text" class="form-control" name="about_youself">{{ $doctor->about_youself }}</textarea>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="">{{ __('Educational Journey') }}</label>
                                    <textarea style="height:100px !important;" type="text" class="form-control" name="educational_journey">{{ $doctor->educational_journey }}</textarea>
                                </div>
                            </div> -->

                    <div class="form-group">
                        <input class="btn btn-primary mr-1" type="submit" value=" {{ __('Submit') }}">
                        <button class="btn btn-primary" type="button" data-toggle="modal"
                            data-target="#subscriptionModal">
                            {{ __('Add Subscription') }}
                        </button>
                        <button class="btn btn-primary" type="button" data-toggle="modal" data-target="#pujariinfo">
                            {{ __('Add Pujari Info') }}
                        </button>
                    </div>


                </form>


            </div>

            <!-- Add Pujari Info Modal -->
            <div class="modal fade" id="pujariinfo" tabindex="-1" role="dialog" aria-labelledby="pujariInfoModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="pujariInfoModalLabel">Pujari List</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <!-- DataTable -->
                            <table id="pujariTable" class="table table-striped w-100">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>

                                        <th>Link</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Sample Static Rows -->
                                    <tr>
                                        <td>1</td>
                                        <td>Profile Add</td>

                                        <td>

                                            {{-- <a href="{{ route('profileupdate.index', ['profile_id' => $doctor->id]) }}" class="btn btn-sm btn-primary">
                                            Link
                                            </a> --}}


                                            {{-- <button class="btn btn-sm btn-primary select-pujari"
                                        data-id="1"
                                        data-name="Pandit Ramesh">
                                         Link
                                </button> --}}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Pujari Location</td>

                                        <td>

                                            {{-- <a href="{{ route('pujarilocations.index', ['profile_id' => $doctor->id]) }}" class="btn btn-sm btn-primary">
                                            Link
                                            </a> --}}


                                            {{-- <button class="btn btn-sm btn-primary select-pujari"
                                        data-id="1"
                                        data-name="Pandit Ramesh">
                                         Link
                                </button> --}}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            @php
            $subscriptions = \App\Models\Subscription::all();
            @endphp

            {{--Add subscription Modal--}}
            <div class="modal fade" id="subscriptionModal" tabindex="-1" role="dialog"
                aria-labelledby="subscriptionModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="subscriptionModalLabel">{{ __('Select Subscription Plan') }}
                            </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form id="subscriptionForm">
                                <div class="form-group">
                                    <label for="subscriptionPlan">{{ __('Subscription Plan') }}</label>
                                    <select class="form-control" id="subscriptionPlan" name="subscription_id">
                                        @foreach($subscriptions as $subscription)
                                        <option value="{{ $subscription->id }}">{{ $subscription->name }}
                                            (₹{{ $subscription->price }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <input type="hidden" id="doctorId" name="doctor_id" value="{{ $doctor->id }}">
                                <button type="submit" class="btn btn-primary">{{ __('Activate Plan') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>


            {{-- Appointments --}}
            <div role="tabpanel" class="tab-pane" id="tabAppointments">
                <div class="table-responsive col-12">
                    <table class="table table-striped w-100 word-wrap" id="appointmentsTable">
                        <thead>
                            <tr>
                                <th>{{ __('Appointments Number') }}</th>
                                <th>{{ __('User') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Date & Time') }}</th>
                                <th>{{ __('Service Amount') }}</th>
                                <th>{{ __('Discount Amount') }}</th>
                                <th>{{ __('Subtotal') }}</th>
                                <th>{{ __('Total Tax Amount') }}</th>
                                <th>{{ __('Payable Amount') }}</th>
                                <th>{{ __('Order Date') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- Reviews --}}
            <div role="tabpanel" class="tab-pane" id="tabReviews">
                <div class="table-responsive col-12">
                    <table class="table table-striped w-100 word-wrap" id="reviewsTable">
                        <thead>
                            <tr>
                                <th>{{ __('Rating') }}</th>
                                <th class="w-30">{{ __('Comment') }}</th>
                                <th>{{ __('Appointment') }}</th>
                                <th>{{ __('Date&Time') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Wallet --}}
            <div role="tabpanel" class="tab-pane" id="tabWallet">
                <div class="table-responsive col-12">
                    <table class="table table-striped w-100 word-wrap" id="walletStatementTable">
                        <thead>
                            <tr>
                                <th>{{ __('Transaction ID') }}</th>
                                <th>{{ __('Summary') }}</th>
                                <th>{{ __('Amount') }}</th>
                                <th>{{ __('Credit/Debit') }}</th>
                                <th>{{ __('Date & Time') }}</th>
                            </tr>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Payouts --}}
            <div role="tabpanel" class="tab-pane" id="tabPayOuts">
                <div class="table-responsive col-12">
                    <table class="table table-striped w-100 word-wrap" id="doctorPayOutsTable">
                        <thead>
                            <tr>
                                <th>{{ __('Request Number') }}</th>
                                <th>{{ __('Bank Details') }}</th>
                                <th>{{ __('Amount & Status') }}</th>
                                <th>{{ __('Placed On') }}</th>
                                <th>{{ __('Summary') }}</th>
                                <th>{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Earnings List --}}
            <div role="tabpanel" class="tab-pane" id="tabEarningHistory">
                <div class="table-responsive col-12">
                    <table class="table table-striped w-100 word-wrap" id="earningsTable">
                        <thead>
                            <tr>
                                <th>{{ __('Earning Number') }}</th>
                                <th>{{ __('Appointment Number') }}</th>
                                <th>{{ __('Amount') }}</th>
                                <th>{{ __('Date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Services --}}
            <div role="tabpanel" class="tab-pane" id="tabServices">
                <!-- Add Button -->

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Services</h5>
                    <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#addServiceModal">
                        + Add Service
                    </button>
                </div>

                <!-- Table -->
                <div class="table-responsive col-12">
                    <table class="table table-striped w-100 word-wrap" id="servicesTable">
                        <thead>
                            <tr>
                                <th>{{ __('Title') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data rows go here -->
                        </tbody>
                    </table>
                </div>

                <!-- Modal -->
                <div class="modal fade" id="addServiceModal" tabindex="-1" role="dialog" aria-labelledby="addServiceModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <form action="{{ route('pujari-service-add') }}" method="POST">
                            @csrf

                            <div class="modal-content">
                                <!-- Hidden doctor_id -->
                                <input type="hidden" name="doctor_id" id="doctor_id" value="{{ $doctor->id ?? '' }}">
                                <!-- Hidden service_id, will be set via JS -->
                                <input type="hidden" name="service_id" id="service_id" value="">

                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="title">Select Location</label>
                                        <select class="form-control" id="title" name="title" required>
                                            <option value="">-- Select Location --</option>
                                            @foreach ($services as $service)
                                            <option value="{{ $service->name }}" data-service-id="{{ $service->id }}">
                                                {{ $service->name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Save Service</button>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            {{-- Experitise --}}
            <div role="tabpanel" class="tab-pane" id="tabExpertise">
                <div class="table-responsive col-12">
                    <table class="table table-striped w-100 word-wrap" id="expertiseTable">
                        <thead>
                            <tr>
                                <th>{{ __('Title') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Service Locations --}}
            <div role="tabpanel" class="tab-pane" id="tabServiceLocations">
                <div class="table-responsive col-12">
                    <table class="table table-striped w-100 word-wrap" id="serviceLocationsTable">
                        <thead>
                            <tr>
                                <th>{{ __('Hospital Name') }}</th>
                                <th>{{ __('Hospital Address') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Experience --}}
            <div role="tabpanel" class="tab-pane" id="tabExperience">
                <div class="table-responsive col-12">
                    <table class="table table-striped w-100 word-wrap" id="experienceTable">
                        <thead>
                            <tr>
                                <th>{{ __('Title') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- Experience --}}
            <div role="tabpanel" class="tab-pane" id="tabAwards">
                <div class="table-responsive col-12">
                    <table class="table table-striped w-100 word-wrap" id="awardsTable">
                        <thead>
                            <tr>
                                <th>{{ __('Title') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- Experience --}}
            <div role="tabpanel" class="tab-pane" id="tabHolidays">
                <div class="table-responsive col-12">
                    <table class="table table-striped w-100 word-wrap" id="holidaysTable">
                        <thead>
                            <tr>
                                <th>{{ __('Date') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- Slots --}}
            <div role="tabpanel" class="tab-pane" id="tabSlots">
                <div class="table-responsive col-12">
                    <div class="mt-2">
                        <label class="mb-0 text-grey" for="">{{ __('Monday') }}</label>
                        @foreach ($slots['mondaySlots'] as $item)
                        <span class="badge bg-info text-white ">{{ $item['time'] }}</span>
                        @endforeach
                    </div>
                    <div class="mt-2">
                        <label class="mb-0 text-grey" for="">{{ __('Tuesday') }}</label>
                        @foreach ($slots['tuesdaySlots'] as $item)
                        <span class="badge bg-info text-white ">{{ $item['time'] }}</span>
                        @endforeach
                    </div>
                    <div class="mt-2">
                        <label class="mb-0 text-grey" for="">{{ __('Wednesday') }}</label>
                        @foreach ($slots['wednesdaySlots'] as $item)
                        <span class="badge bg-info text-white ">{{ $item['time'] }}</span>
                        @endforeach
                    </div>
                    <div class="mt-2">
                        <label class="mb-0 text-grey" for="">{{ __('Thursday') }}</label>
                        @foreach ($slots['thursdaySlots'] as $item)
                        <span class="badge bg-info text-white ">{{ $item['time'] }}</span>
                        @endforeach
                    </div>
                    <div class="mt-2">
                        <label class="mb-0 text-grey" for="">{{ __('Friday') }}</label>
                        @foreach ($slots['thursdaySlots'] as $item)
                        <span class="badge bg-info text-white ">{{ $item['time'] }}</span>
                        @endforeach
                    </div>
                    <div class="mt-2">
                        <label class="mb-0 text-grey" for="">{{ __('Saturday') }}</label>
                        @foreach ($slots['saturdaySlots'] as $item)
                        <span class="badge bg-info text-white ">{{ $item['time'] }}</span>
                        @endforeach
                    </div>
                    <div class="mt-2">
                        <label class="mb-0 text-grey" for="">{{ __('Sunday') }}</label>
                        @foreach ($slots['sundaySlots'] as $item)
                        <span class="badge bg-info text-white ">{{ $item['time'] }}</span>
                        @endforeach
                    </div>
                </div>
            </div>


        </div>
    </div>
</div>
<div class="card mt-4">
    <div class="card-header">
        <ul class="nav nav-pills border-b ml-0" role="tablist">
            <li class="nav-item">
                <a class="nav-link pointer" id="tabBasicBtn"
                    data-doctor-id="{{ $doctor->id }}"
                    href="#tabBasic"
                    data-toggle="tab"
                    role="tab">
                    Personal Information
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link pointer" href="#tabLocation" data-toggle="tab" role="tab">
                    Location
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link pointer" href="#tabCommunity" data-toggle="tab" role="tab">
                    Community
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link pointer" href="#tabWorkExp" data-toggle="tab" role="tab">
                    Work Experience
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link pointer" href="#tabTraining" data-toggle="tab" role="tab">
                    Spiritual Qualification
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link pointer" href="#tabLanguages" data-toggle="tab" role="tab">
                    Languages & Communication
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link pointer" href="#tabAwards" data-toggle="tab" role="tab">
                    Certifications & Awards
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link pointer" href="#tabProof" data-toggle="tab" role="tab">
                    Address Proof
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link pointer" href="#tabBank" data-toggle="tab" role="tab">
                    Bank Details
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link pointer" href="#tabBio" data-toggle="tab" role="tab">
                    About Yourself / Bio
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link pointer" href="#tabGallery" data-toggle="tab" role="tab">
                    Gallery
                </a>
            </li>
        </ul>
    </div>

    <div class="card-body">
        <div class="tab-content">
            <div class="tab-pane fade show active" id="tabBasic" role="tabpanel" aria-labelledby="tabBasic-tab">

                <form action="{{ isset($profile) && $profile->id ? route('profileupdate.update', $profile->id) : route('profileupdate.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="pujari_id" value="{{ $doctor->id ?? '' }}">

                    <div class="form-group">
                        <label>Profile Photo</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                        @if(!empty($profile->image))
                        <small>Current: <img src="{{ asset($profile->image) }}" height="40"></small>
                        @endif
                    </div>

                    {{-- Spiritual Title --}}
                    @php
                    $titles = ['Sri', 'Shri', 'Pujari', 'Veda Pandit', 'Agama Pandit', 'Smarta Pandit', 'Karmakand Pandit', 'Purohit', 'Muhurth Siddanti', 'Archaka Pujari', 'Guruji', 'Sadguru', 'Paramahamsa', 'Bhagavatottama', 'Astro Expert (Jyotishulu)', 'Vastu Pandit', 'Yantra Siddhanti', 'Siddhamtulu', 'Temple Pujari', 'Acharya', 'Pravachana Kartha', 'Avadhani', 'Shastri', 'Brahmasri', 'Upadhyaya', 'Dikshitulu', 'Vedamurti', 'Jagadguru', 'Mahamandaleshwar'];
                    @endphp

                    <div class="form-group">
                        <label>Spiritual Title</label>
                        <select name="spiritual_title" class="form-control" required>
                            <option value="">-- Select Spiritual Title --</option>
                            @foreach($titles as $title)
                            <option value="{{ $title }}" {{ old('spiritual_title', $profile->spiritual_title ?? '') == $title ? 'selected' : '' }}>
                                {{ $title }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Prefix</label>
                        <select name="prefix" class="form-control">
                            <option value="">-- Select Prefix --</option>
                            <option value="Sri" {{ old('prefix', $profile->prefix ?? '') == 'Sri' ? 'selected' : '' }}>Sri</option>
                            <option value="Shri" {{ old('prefix', $profile->prefix ?? '') == 'Shri' ? 'selected' : '' }}>Shri</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control" required value="{{ old('name', $profile->name ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender" class="form-control" required>
                            <option value="">-- Select Gender --</option>
                            <option value="1" {{ old('gender', $profile->gender ?? '') == '1' ? 'selected' : '' }}>Male</option>
                            <option value="2" {{ old('gender', $profile->gender ?? '') == '2' ? 'selected' : '' }}>Female</option>
                            <option value="0" {{ old('gender', $profile->gender ?? '') == '0' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="dob" class="form-control" value="{{ old('dob', $profile->dob ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Contact Number</label>
                        <input type="text" name="mobile_number" class="form-control" required value="{{ old('mobile_number', $profile->mobile_number ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="identity" class="form-control" required value="{{ old('identity', $profile->identity ?? '') }}">
                    </div>

                    <button type="submit" class="btn btn-primary">Save</button>
                </form>


            </div>

            <div class="tab-pane fade show" id="tabLocation" role="tabpanel">
                <form action="{{ isset($location->id) ? route('pujarilocations.update') : route('pujarilocations.store') }}" method="POST">
                    @csrf

                    {{-- Hidden ID if updating --}}
                    @if(isset($location->id))
                    <input type="hidden" name="id" value="{{ $location->id }}">
                    @endif

                    {{-- Hidden Pujari ID --}}
                    <input type="hidden" name="pujari_id" value="{{ $doctor->id ?? '' }}">

                    {{-- State --}}
                    <div class="form-group">
                        <label for="state">State</label>
                        <select name="state" id="state" class="form-control">
                            <option value="">-- Select State --</option>
                            @foreach(['Andhra Pradesh', 'Telangana', 'Tamil Nadu', 'Maharashtra'] as $state)
                            <option value="{{ $state }}"
                                {{ old('state', $location->state ?? '') == $state ? 'selected' : '' }}>
                                {{ $state }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- District --}}
                    <div class="form-group">
                        <label for="district">District</label>
                        <input type="text" name="district" id="district" class="form-control"
                            value="{{ old('district', $location->district ?? '') }}">
                    </div>

                    {{-- City --}}
                    <div class="form-group">
                        <label for="city">City / Town</label>
                        <select name="city" id="city" class="form-control">
                            <option value="">-- Select City / Town --</option>
                            @foreach(['Hyderabad', 'Varanasi', 'Ujjain', 'Chennai'] as $city)
                            <option value="{{ $city }}"
                                {{ old('city', $location->city ?? '') == $city ? 'selected' : '' }}>
                                {{ $city }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Mandal --}}
                    <div class="form-group">
                        <label for="mandal">Mandal / Jilla</label>
                        <input type="text" name="mandal" id="mandal" class="form-control"
                            value="{{ old('mandal', $location->mandal ?? '') }}">
                    </div>

                    {{-- Village --}}
                    <div class="form-group">
                        <label for="village">Village</label>
                        <input type="text" name="village" id="village" class="form-control"
                            value="{{ old('village', $location->village ?? '') }}">
                    </div>

                    {{-- Pincode --}}
                    <div class="form-group">
                        <label for="pincode">Pincode</label>
                        <input type="number" name="pincode" id="pincode" class="form-control"
                            value="{{ old('pincode', $location->pincode ?? '') }}">
                    </div>

                    {{-- Full Address --}}
                    <div class="form-group">
                        <label for="full_address">Full Address - H.No / Street</label>
                        <input type="text" name="full_address" id="full_address" class="form-control"
                            value="{{ old('full_address', $location->full_address ?? '') }}">
                    </div>

                    {{-- Submit --}}
                    <div class="form-group mt-3">
                        <button type="submit" class="btn btn-primary">
                            {{ isset($location->id) ? 'Update Location' : 'Save Location' }}
                        </button>
                    </div>
                </form>
            </div>



            <div class="tab-pane fade" id="tabCommunity" role="tabpanel">

                <form action="{{ isset($community->id) ? route('community.update', $community->id) : route('community.store') }}" method="POST">
                    @csrf

                    @if(isset($community->id))
                    @method('PUT')
                    @endif
                    <input type="hidden" name="pujari_id" value="{{ $doctor->id ?? '' }}">



                    <div class="form-group">
                        <label for="community_type">Caste / Background / Community</label>
                        <input type="text" class="form-control" name="community_type"
                            value="{{ old('community_type', $community->community_type ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label for="sub_caste">Sub - Caste / Sub - Community</label>
                        <input type="text" class="form-control" name="sub_caste"
                            value="{{ old('sub_caste', $community->sub_caste ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label for="gotram">Gotram</label>
                        <input type="text" class="form-control" name="gotram"
                            value="{{ old('gotram', $community->gotram ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label for="sampradayam">Regional Origin</label>
                        <input type="text" class="form-control" name="sampradayam"
                            value="{{ old('sampradayam', $community->sampradayam ?? '') }}">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        {{ isset($community->id) ? 'Update Community Info' : 'Save Community Info' }}
                    </button>
                </form>

            </div>
            {{-- @php
                    $subscriptions = \App\Models\PujariWorkInfo::where('pujari_id',$doctor->)->first();;
                @endphp --}}

            <div class="tab-pane fade" id="tabWorkExp" role="tabpanel">
                <form action="{{ isset($workExp) ? route('pujari.work_experience.update', $workExp->id) : route('pujari.work_experience.store') }}" method="POST">
                    @csrf
                    @if(isset($workExp))
                    @method('PUT')
                    @endif
                    <input type="hidden" name="pujari_id" value="{{ $doctor->id ?? '' }}">

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="Active" {{ old('status', $workExp->status ?? '') == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="Inactive" {{ old('status', $workExp->status ?? '') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Service Location(s)</label>
                        <input type="text" name="service_locations" class="form-control" value="{{ old('service_locations', $workExp->service_locations ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Happy Customers / Pujas Performed</label>
                        <input type="text" name="happy_customers" class="form-control" value="{{ old('happy_customers', $workExp->happy_customers ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Work Type / Engagement</label>
                        <textarea name="work_type" class="form-control">{{ old('work_type', $workExp->work_type ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Can Do Online Puja</label>
                        <select name="can_do_online_puja" class="form-control">
                            <option value="1" {{ old('can_do_online_puja', $workExp->can_do_online_puja ?? '') == 1 ? 'selected' : '' }}>Yes</option>
                            <option value="0" {{ old('can_do_online_puja', $workExp->can_do_online_puja ?? '') == 0 ? 'selected' : '' }}>No</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Years of Experience</label>
                        <input type="number" name="years_of_experience" class="form-control" value="{{ old('years_of_experience', $workExp->years_of_experience ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Working As</label>
                        <textarea name="working_as" class="form-control">{{ old('working_as', $workExp->working_as ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Temple / Organization Name</label>
                        <input type="text" name="temple_name" class="form-control" value="{{ old('temple_name', $workExp->temple_name ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Base Location (Temple)</label>
                        <input type="text" name="base_location" class="form-control" value="{{ old('base_location', $workExp->base_location ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Year</label>
                        <input type="number" name="experience_year" class="form-control" value="{{ old('experience_year', $workExp->experience_year ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Willingness to Travel</label>
                        <select name="willingness_to_travel" class="form-control">
                            <option value="1" {{ old('willingness_to_travel', $workExp->willingness_to_travel ?? '') == 1 ? 'selected' : '' }}>Yes</option>
                            <option value="0" {{ old('willingness_to_travel', $workExp->willingness_to_travel ?? '') == 0 ? 'selected' : '' }}>No</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Willing to Travel</label>
                        <input type="text" name="willing_to_travel" class="form-control" value="{{ old('willing_to_travel', $workExp->willing_to_travel ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Travel Preference</label>
                        <input type="text" name="travel_preference" class="form-control" value="{{ old('travel_preference', $workExp->travel_preference ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Service Type</label>
                        <textarea name="service_types" class="form-control">{{ old('service_types', $workExp->service_types ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Mode of Consultation</label>
                        <input type="text" name="mode_of_consultation" class="form-control" value="{{ old('mode_of_consultation', $workExp->mode_of_consultation ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Total Years of Experience</label>
                        <input type="number" name="total_years_of_experience" class="form-control" value="{{ old('total_years_of_experience', $workExp->total_years_of_experience ?? '') }}">
                    </div>

                    <!-- Add similar fields for exp_temple_service, exp_yagna_homam, etc. -->

                    <button type="submit" class="btn btn-primary">Save Work Experience</button>
                </form>
            </div>

            <div class="tab-pane fade" id="tabTraining" role="tabpanel">
                <form action="{{ isset($training->id) ? route('spiritual-training.update', $training->id) : route('spiritual-training.store') }}" method="POST">
                    @csrf
                    @if(isset($training->id))
                    @method('PUT')
                    @endif

                    <input type="hidden" name="pujari_id" value="{{ $doctor->id ?? '' }}">

                    <div class="form-group">
                        <label>Mode of Study / Veda Study Type</label>
                        <select name="mode_of_study" class="form-control" required>
                            <option value="">-- Select --</option>
                            @foreach(['Oral (Shruti)', 'University - Formal', 'Veda Pathashala', 'Gurukula', 'Guru Parampara', 'Temple-Based Ritual Training', 'Mixed - Pathashala+Guru Parampara', 'Online'] as $mode)
                            <option value="{{ $mode }}" {{ old('mode_of_study', $training->mode_of_study ?? '') == $mode ? 'selected' : '' }}>{{ $mode }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Degree / Patashala / Ashram / Guru Training</label>
                        <input type="text" name="training_place" class="form-control" value="{{ old('training_place', $training->training_place ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Shakha (School)</label>
                        <input type="text" name="shakha" class="form-control" value="{{ old('shakha', $training->shakha ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Institute / Ashram</label>
                        <input type="text" name="institute" class="form-control" value="{{ old('institute', $training->institute ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Guru / Acharya Name</label>
                        <input type="text" name="guru_name" class="form-control" value="{{ old('guru_name', $training->guru_name ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Years of Study</label>
                        <input type="text" name="years_of_study" class="form-control" value="{{ old('years_of_study', $training->years_of_study ?? '') }}">
                    </div>

                    <div class="form-group">
                        <label>Sampradaya</label>
                        <select name="sampradaya" class="form-control">
                            <option value="">-- Select --</option>
                            @foreach(['Smartha', 'Shaiva', 'Shakta', 'Vaishnava'] as $s)
                            <option value="{{ $s }}" {{ old('sampradaya', $training->sampradaya ?? '') == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Regional Traditions</label>
                        <select name="regional_traditions" class="form-control">
                            <option value="">-- Select --</option>
                            @foreach([
                            'Sri Vaishnava', 'Gaudiya Vaishnava', 'Madhva Sampradaya', 'Vallabha Sampradaya',
                            'Nimbarka Sampradaya', 'Veerashaiva / Lingayat', 'Shaiva Siddhanta', 'Kashmiri Shaivism',
                            'Aghora / Kapalika', 'Kaula / Trika Tantra', 'Sakta Tantra', 'Avadhuta Parampara',
                            'Brahma Sampradaya', 'Ramanandi Sampradaya', 'Swaminarayan Sampradaya',
                            'Dadu Panth', 'Satsangi (Radha Soami)'
                            ] as $rt)
                            <option value="{{ $rt }}" {{ old('regional_traditions', $training->regional_traditions ?? '') == $rt ? 'selected' : '' }}>{{ $rt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Veda Adhyayan</label>
                        <select name="veda_adhyayan" class="form-control">
                            <option value="">-- Select --</option>
                            @foreach(['Rigveda', 'Yajurveda', 'Samaveda', 'Atharvaveda'] as $veda)
                            <option value="{{ $veda }}" {{ old('veda_adhyayan', $training->veda_adhyayan ?? '') == $veda ? 'selected' : '' }}>{{ $veda }}</option>
                            @endforeach
                        </select>
                    </div>

                    @php
                    $selectedShastras = is_array(json_decode($training->shastras_studied ?? '', true)) ? json_decode($training->shastras_studied, true) : [];
                    @endphp

                    <div class="form-group">
                        <label>Shastras Studied / Knowledge</label>
                        <select name="shastras_studied[]" class="form-control" multiple>
                            @foreach(['Upanishads', 'Bhagavad Gita', 'Dharma Shastra', 'Nyaya texts', 'Vedanta texts', 'Agama texts'] as $shastra)
                            <option value="{{ $shastra }}" @if(in_array($shastra, $selectedShastras)) selected @endif>{{ $shastra }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Expertise</label>
                        <textarea name="expertise" class="form-control">{{ old('expertise', $training->expertise ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Specializations</label>
                        <textarea name="specializations" class="form-control">{{ old('specializations', $training->specializations ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Remedies For</label>
                        <textarea name="remedies_for" class="form-control">{{ old('remedies_for', $training->remedies_for ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Additional Skills</label>
                        <textarea name="additional_skills" class="form-control">{{ old('additional_skills', $training->additional_skills ?? '') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Modern Education</label>
                        <select name="modern_education" class="form-control">
                            <option value="">-- Select --</option>
                            @foreach(['Schooling (Pre-Graduation)', 'Graduation', 'Post-Graduation', 'Phd'] as $edu)
                            <option value="{{ $edu }}" {{ old('modern_education', $training->modern_education ?? '') == $edu ? 'selected' : '' }}>{{ $edu }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success">Save Spiritual Qualification</button>
                </form>
            </div>


            <div class="tab-pane fade" id="tabLanguages" role="tabpanel">
                <form action="{{ isset($languages->id) ? route('languages.update', $languages->id) : route('languages.store') }}" method="POST">
                    @csrf
                    @if(isset($languages->id))
                    @method('PUT')
                    @endif

                    @php
                    $languageOptions = [
                    'Hindi','Bengali','Marathi','Sanskrit','Telugu','Tamil',
                    'Gujarati','Kannada','Odia','Malayalam','English','Assame',
                    'Konkani','Kashmiri','Maithili'
                    ];
                    @endphp

                    <div class="form-group">
                        <label>Languages Spoken</label>
                        <select name="languages_spoken[]" class="form-control" multiple>
                            @foreach($languageOptions as $lang)
                            <option value="{{ $lang }}"
                                @if(isset($languages) && in_array($lang, explode(',', $languages->languages_spoken))) selected @endif>
                                {{ $lang }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Languages Fluent In</label>
                        <input type="text" name="languages_fluent_in" class="form-control"
                            value="{{ old('languages_fluent_in', $languages->languages_fluent_in ?? '') }}"
                            placeholder="e.g., Sanskrit, Hindi, Tamil">
                    </div>

                    <div class="form-group">
                        <label>Can perform Puja in</label>
                        <input type="text" name="can_perform_puja_in" class="form-control"
                            value="{{ old('can_perform_puja_in', $languages->can_perform_puja_in ?? '') }}"
                            placeholder="e.g., Sanskrit, Tamil, Hindi">
                    </div>

                    <button type="submit" class="btn btn-primary">Save</button>
                </form>
            </div>



            <div class="tab-pane fade" id="tabAwards" role="tabpanel">
                @php
                // dd($awards);
                $awardImages = json_decode($awards->certifications_awards ?? '[]', true);
                // dd($awardImages);
                @endphp

                <form method="POST"
                    action="{{ isset($awards->id) ? route('pujari.awards.update', $awards->id) : route('pujari.awards.store') }}"
                    enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="pujari_id" value="{{ $doctor->id ?? '' }}">

                    <div class="mb-3">
                        <label class="form-label">Upload Certifications & Awards</label>
                        <input type="file" name="certifications_awards[]" class="form-control" multiple>
                        <small class="text-muted">You can upload multiple images. New images will be added without replacing existing ones.</small>
                    </div>

                    <button type="submit" class="btn btn-success">
                        {{ isset($awards->id) ? 'Update Awards' : 'Upload Awards' }}
                    </button>
                </form>

                @if (!empty($awardImages))
                <hr>
                <h6 class="mt-4">Uploaded Awards</h6>
                <div class="row mt-2">
                    @foreach ($awardImages as $image)
                    <div class="col-md-3 mb-3 text-center position-relative">
                        <img src="{{ asset('uploads/pujariawards/' . $image) }}" class="img-thumbnail" style="height: 120px; object-fit: cover;">
                        <button class="btn btn-sm btn-outline-danger mt-2 delete-award"
                            data-id="{{ $awards->id }}"
                            data-filename="{{ $image }}">
                            Delete
                        </button>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <div class="tab-pane fade" id="tabProof" role="tabpanel">
                <form method="POST"
                    action="{{ isset($addressProof->id) ? route('pujari.address.update', $addressProof->id) : route('pujari.address.store') }}"
                    enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="pujari_id" value="{{ $doctor->id ?? '' }}">

                    <div class="mb-3">
                        <label class="form-label">Upload PAN Card</label>
                        <input type="file" name="pan_card" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Upload Aadhar Card</label>
                        <input type="file" name="aadhar_card" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        {{ isset($addressProof->id) ? 'Update Proofs' : 'Upload Proofs' }}
                    </button>
                </form>

                @if (!empty($addressProof))
                <div class="mt-4">
                    @if ($addressProof->pan_card)
                    <p>PAN Card:</p>
                    <img src="{{ asset('uploads/addressproofs/' . $addressProof->pan_card) }}" class="img-thumbnail mb-3" style="height: 120px;">
                    @endif
                    @if ($addressProof->aadhar_card)
                    <p>Aadhar Card:</p>
                    <img src="{{ asset('uploads/addressproofs/' . $addressProof->aadhar_card) }}" class="img-thumbnail" style="height: 120px;">
                    @endif
                </div>
                @endif
            </div>


            <div class="tab-pane fade" id="tabBank" role="tabpanel">
                {{-- @php
                dd($bank);
                @endphp --}}
                <form method="POST"
                    action="{{ isset($bank->id) ? route('pujari.bank.update', $bank->id) : route('pujari.bank.store') }}"
                    enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="pujari_id" value="{{ $doctor->id ?? '' }}">

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bank Account Name</label>
                            <input type="text" class="form-control" name="account_name" value="{{ old('account_name', $bank->account_name ?? '') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bank Account Number</label>
                            <input type="text" class="form-control" name="account_number" value="{{ old('account_number', $bank->account_number ?? '') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Confirm Account Number</label>
                            <input type="text" class="form-control" name="confirm_account_number" value="{{ old('confirm_account_number', $bank->account_number ?? '') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Account Type</label>
                            <select name="account_type" class="form-control">
                                <option value="">-- Select --</option>
                                <option value="Savings" {{ (old('account_type', $bank->account_type ?? '') == 'Savings') ? 'selected' : '' }}>Savings</option>
                                <option value="Current" {{ (old('account_type', $bank->account_type ?? '') == 'Current') ? 'selected' : '' }}>Current</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">IFSC Code</label>
                            <input type="text" class="form-control" name="ifsc_code" value="{{ old('ifsc_code', $bank->ifsc_code ?? '') }}">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">UPI Number</label>
                            <input type="text" class="form-control" name="upi_number" value="{{ old('upi_number', $bank->upi_number ?? '') }}">
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">UPI QR Code (Upload)</label>
                            <input type="file" name="upi_qr_code" class="form-control">
                            @if (!empty($bank->upi_qr_code))
                            <div class="mt-2">
                                <img src="{{ asset('uploads/pujaribank/' . $bank->upi_qr_code) }}"
                                    alt="QR Code"
                                    class="img-thumbnail"
                                    style="max-height: 150px;">
                            </div>
                            @endif
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success">
                        {{ isset($bank->id) ? 'Update Bank Details' : 'Save Bank Details' }}
                    </button>
                </form>
            </div>

            <div class="tab-pane fade" id="tabBio" role="tabpanel">
                <form method="POST"
                    action="{{ isset($bio->id) ? route('pujari.bio.update', $bio->id) : route('pujari.bio.store') }}">
                    @csrf

                    <input type="hidden" name="pujari_id" value="{{ $doctor->id ?? '' }}">

                    <div class="mb-3">
                        <label>Short Biography</label>
                        <textarea name="short_biography" class="form-control">{{ $bio->short_biography ?? '' }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Personal Spiritual Message</label>
                        <textarea name="spiritual_message" class="form-control">{{ $bio->spiritual_message ?? '' }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Why they became a Pandit</label>
                        <textarea name="reason_become_pandit" class="form-control">{{ $bio->reason_become_pandit ?? '' }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Remarks / Notes</label>
                        <textarea name="remarks_notes" class="form-control" placeholder="E.g. Organized 300+ pujas during COVID">{{ $bio->remarks_notes ?? '' }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        {{ isset($bio->id) ? 'Update Bio' : 'Save Bio' }}
                    </button>
                </form>
            </div>

            <div class="tab-pane fade" id="tabGallery" role="tabpanel">
                @php
                $galleryImages = json_decode($gallery->gallery_images ?? '[]', true);
                @endphp

                {{-- Upload Form --}}
                <form method="POST"
                    action="{{ isset($gallery->id) ? route('pujari.gallery.update', $gallery->id) : route('pujari.gallery.store') }}"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="pujari_id" value="{{ $doctor->id ?? '' }}">

                    <div class="mb-3">
                        <label>Upload Gallery Images</label>
                        <input type="file" name="gallery_images[]" class="form-control" multiple required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        {{ isset($gallery->id) ? 'Update Gallery' : 'Upload Gallery' }}
                    </button>
                </form>

                {{-- Display Images --}}
                @if (!empty($galleryImages))
                <hr>
                <h6 class="mt-4">Uploaded Gallery</h6>
                <div class="row">
                    @foreach ($galleryImages as $img)
                    <div class="col-md-3 mb-3 text-center">
                        <div class="border rounded p-2">
                            <img src="{{ asset('uploads/pujarigallery/' . $img) }}"
                                class="img-thumbnail mb-2"
                                style="height: 120px; object-fit: cover;">
                            <button
                                type="button"
                                class="btn btn-sm btn-danger delete-gallery"
                                data-id="{{ $gallery->id }}"
                                data-filename="{{ $img }}">
                                Delete
                            </button>
                        </div>
                    </div>

                    @endforeach
                </div>
                @endif
            </div>

        </div>
    </div>
</div>
{{-- View cheque photo Modal --}}
<div class="modal fade" id="chequePhotoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5>{{ __('Cheque Photo') }}</h5>

                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <img id="chequePhotoImg" width="100%" src="" alt="">
            </div>

        </div>
    </div>


    <div class="modal fade" id="docProfileImageModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>Profile Image</h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <img id="docPhotoImg" width="100%" src="" alt="">
                </div>

            </div>
        </div>
    </div>


    {{-- Preview Gallery Modal --}}
    <div class="modal fade" id="previewGalleryModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>{{ __('Preview Gallery Post') }}</h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p id="descGalleryPreview"></p>
                    <img class="rounded" width="100%" id="imggalleryPreview" src="" alt="">
                </div>

            </div>
        </div>
    </div>


    {{-- Reject Modal --}}
    <div class="modal fade" id="rejectModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>{{ __('Reject Withdrawal') }}</h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <form action="" method="post" enctype="multipart/form-data" id="rejectForm" autocomplete="off">
                        @csrf
                        <input type="hidden" id="rejectId" name="id">
                        <div class="form-group">
                            <label> {{ __('Summary') }}</label>
                            <textarea rows="10" style="height:200px !important;" type="text" name="summary"
                                class="form-control"></textarea>
                        </div>
                        <div class="form-group">
                            <input class="btn btn-primary mr-1" type="submit" value=" {{ __('Submit') }}">
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>

    {{-- Complete Modal --}}
    <div class="modal fade" id="completeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5>{{ __('Complete Withdrawal') }}</h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <form action="" method="post" enctype="multipart/form-data" id="completeForm" autocomplete="off">
                        @csrf
                        <input type="hidden" id="completeId" name="id">
                        <div class="form-group">
                            <label> {{ __('Summary') }}</label>
                            <textarea rows="10" style="height:200px !important;" type="text" name="summary"
                                class="form-control"></textarea>
                        </div>
                        <div class="form-group">
                            <input class="btn btn-primary mr-1" type="submit" value=" {{ __('Submit') }}">
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>





    <script>
        $('#subscriptionForm').on('submit', function(e) {
            e.preventDefault();

            const formData = $(this).serialize();

            $.ajax({
                url: `${domainUrl}activate-subscription`,
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.status) {
                        alert('Subscription activated successfully!');
                        location.reload();
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function(xhr) {
                    alert('Something went wrong!');
                }
            });
        });
    </script>
    <script>
        $(document).on('click', '.delete-award', function() {
            const button = $(this);
            const filename = button.data('filename');
            const id = button.data('id');

            if (!confirm('Are you sure you want to delete this award image?')) return;

            $.ajax({
                url: "{{ route('pujari.awards.deleteFile') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    filename: filename
                },
                success: function(res) {
                    if (res.success) {
                        button.closest('.col-md-3').fadeOut(300, function() {
                            $(this).remove();
                        });
                    } else {
                        alert('Failed to delete image: ' + res.message);
                    }
                },
                error: function() {
                    alert('Something went wrong while trying to delete the image.');
                }
            });
        });
    </script>
    <script>
        $(document).on('click', '.delete-gallery', function() {
            const button = $(this);
            const filename = button.data('filename');
            const id = button.data('id');

            if (!confirm('Are you sure you want to delete this gallery image?')) return;

            $.ajax({
                url: "{{ route('admin.gallery.delete') }}",
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    filename: filename
                },
                success: function(res) {
                    if (res.success) {
                        button.closest('.col-md-3').fadeOut(300, function() {
                            $(this).remove();
                        });
                    } else {
                        alert('Failed to delete image: ' + res.message);
                    }
                },
                error: function() {
                    alert('Something went wrong while trying to delete the image.');
                }
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const titleSelect = document.getElementById('title');
            const serviceIdInput = document.getElementById('service_id');

            titleSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const serviceId = selectedOption.getAttribute('data-service-id');
                serviceIdInput.value = serviceId || '';
            });
        });
    </script>



    @endsection