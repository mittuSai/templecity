@extends('include.app')
@section('header')
<script src="{{ asset('asset/script/temples.js') }}"></script>
@endsection

@section('content')
<div class="card mt-3">
    <div class="card-header d-flex justify-content-between">
        <div>
            <h4>{{ __('Temples') }}</h4>
        </div>
        <div>
      
            <a href="{{route('add-temple')}}" class="ml-auto btn btn-info btn-sm text-white">{{ __('Add Temple') }}</a>
        </div>
    </div>
    <div class="card-body">
        <ul class="nav nav-pills border-b mb-3  ml-0">

            <li role="presentation" class="nav-item"><a class="nav-link pointer active" href="#Section1" aria-controls="home"
                    role="tab" data-toggle="tab">{{ __('All Templess') }}<span
                        class="badge badge-transparent "></span></a>
            </li>

            <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#Section2" aria-controls="home"
                    role="tab" data-toggle="tab">{{ __('Approved') }}<span
                        class="badge badge-transparent "></span></a>
            </li>

            <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#Section3" aria-controls="home"
                    role="tab" data-toggle="tab">{{ __('Pending') }}<span
                        class="badge badge-transparent "></span></a>
            </li>
            <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#Section4" aria-controls="home"
                    role="tab" data-toggle="tab">{{ __('Banned') }}<span
                        class="badge badge-transparent "></span></a>
            </li>

        </ul>

        <div class="tab-content tabs" id="home">
            {{-- Section 1 --}}
            <div role="tabpanel" class="row tab-pane active" id="Section1">
                <div class="table-responsive col-12">
                    <table class="table table-striped w-100" id="allTemplessTable">
                        <thead>
                            <tr>
                                <th>{{ __('ID') }}</th>
                                <th>{{ __('Image') }}</th>
                                <th>{{ __('Temple Name') }}</th>
                                <th>{{ __('Tagline') }}</th>
                                <th>{{ __('Location') }}</th>
                                <th>{{ __('Landmark') }}</th>
                                <th>{{ __('History & Significance') }}</th>
                                <th>{{ __('Rituals') }}</th>
                                <th>{{ __('Opening Time') }}</th>
                                <th>{{ __('Closing Time') }}</th>
                                <th>{{ __('Trust Info') }}</th>
                                <th>{{ __('Facilities & Guidelines') }}</th>
                                <th>{{ __('How to Reach') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($allTemples as $temple)
                            <tr>
                                <td>{{ $temple->id }}</td>
                                <td>
                                    @if($temple->images->count() > 0)
                                    <img src="{{ asset('storage/' . $temple->images->first()->image_path) }}" width="50">
                                    @else
                                    No Image
                                    @endif
                                </td>
                                <td>{{ $temple->temple_name }}</td>
                                <td>{{ $temple->tagline }}</td>
                                <td>{{ $temple->location }}</td>
                                <td>{{ $temple->landmark }}</td>
                                <td>{{ $temple->history_significance }}</td>
                                <td>{{ $temple->rituals }}</td>
                                <td>{{ $temple->opening_time }}</td>
                                <td>{{ $temple->closing_time }}</td>
                                <td>{{ $temple->trust_info }}</td>
                                <td>{{ $temple->facilities_guidelines }}</td>
                                <td>{{ $temple->how_to_reach }}</td>
                                <td>{{ ucfirst($temple->status) }}</td>
                                <td>
                                    <a href="{{ route('temples.show', $temple->id) }}" class="btn btn-info btn-sm">View</a>

                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="15">No temples found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- Section 2 --}}
            <div role="tabpanel" class="row tab-pane" id="Section2">
                <div class="table-responsive col-12">
                    <table class="table table-striped w-100" id="approvedTemplessTable">
                        <thead>
                            <tr>
                                <th>{{ __('ID') }}</th>
                                <th>{{ __('Image') }}</th>
                                <th>{{ __('Temple Name') }}</th>
                                <th>{{ __('Tagline') }}</th>
                                <th>{{ __('Location') }}</th>
                                <th>{{ __('Landmark') }}</th>
                                <th>{{ __('History & Significance') }}</th>
                                <th>{{ __('Rituals') }}</th>
                                <th>{{ __('Opening Time') }}</th>
                                <th>{{ __('Closing Time') }}</th>
                                <th>{{ __('Trust Info') }}</th>
                                <th>{{ __('Facilities & Guidelines') }}</th>
                                <th>{{ __('How to Reach') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($approvedTemples as $temple)
                            <tr>
                                <td>{{ $temple->id }}</td>
                                <td>
                                    @if($temple->images->count() > 0)
                                    <img src="{{ asset('storage/' . $temple->images->first()->image_path) }}" width="50">
                                    @else
                                    No Image
                                    @endif
                                </td>
                                <td>{{ $temple->temple_name }}</td>
                                <td>{{ $temple->tagline }}</td>
                                <td>{{ $temple->location }}</td>
                                <td>{{ $temple->landmark }}</td>
                                <td>{{ $temple->history_significance }}</td>
                                <td>{{ $temple->rituals }}</td>
                                <td>{{ $temple->opening_time }}</td>
                                <td>{{ $temple->closing_time }}</td>
                                <td>{{ $temple->trust_info }}</td>
                                <td>{{ $temple->facilities_guidelines }}</td>
                                <td>{{ $temple->how_to_reach }}</td>
                                <td>{{ ucfirst($temple->status) }}</td>
                                <td>
                                    <a href="{{ route('temples.show', $temple->id) }}" class="btn btn-info btn-sm">View</a>

                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="15">No temples found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- Section 3 --}}
            <div role="tabpanel" class="row tab-pane" id="Section3">
                <div class="table-responsive col-12">
                    <table class="table table-striped w-100" id="pendingTemplessTable">
                        <thead>
                            <tr>
                                <th>{{ __('ID') }}</th>
                                <th>{{ __('Image') }}</th>
                                <th>{{ __('Temple Name') }}</th>
                                <th>{{ __('Tagline') }}</th>
                                <th>{{ __('Location') }}</th>
                                <th>{{ __('Landmark') }}</th>
                                <th>{{ __('History & Significance') }}</th>
                                <th>{{ __('Rituals') }}</th>
                                <th>{{ __('Opening Time') }}</th>
                                <th>{{ __('Closing Time') }}</th>
                                <th>{{ __('Trust Info') }}</th>
                                <th>{{ __('Facilities & Guidelines') }}</th>
                                <th>{{ __('How to Reach') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($pendingTemples as $temple)
                            <tr>
                                <td>{{ $temple->id }}</td>
                                <td>
                                    @if($temple->images->count() > 0)
                                    <img src="{{ asset('storage/' . $temple->images->first()->image_path) }}" width="50">
                                    @else
                                    No Image
                                    @endif
                                </td>
                                <td>{{ $temple->temple_name }}</td>
                                <td>{{ $temple->tagline }}</td>
                                <td>{{ $temple->location }}</td>
                                <td>{{ $temple->landmark }}</td>
                                <td>{{ $temple->history_significance }}</td>
                                <td>{{ $temple->rituals }}</td>
                                <td>{{ $temple->opening_time }}</td>
                                <td>{{ $temple->closing_time }}</td>
                                <td>{{ $temple->trust_info }}</td>
                                <td>{{ $temple->facilities_guidelines }}</td>
                                <td>{{ $temple->how_to_reach }}</td>
                                <td>{{ ucfirst($temple->status) }}</td>
                                <td>
                                    <div class="d-flex justify-content-start gap-2">
                                        <a href="{{ route('temples.show', $temple->id) }}" class="btn btn-info btn-sm">View</a>

                                    </div>
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="15">No temples found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            {{-- Section 4 --}}
            <div role="tabpanel" class="row tab-pane" id="Section4">
                <div class="table-responsive col-12">
                    <table class="table table-striped w-100" id="bannedTemplessTable">
                        <thead>
                            <tr>
                                <th>{{ __('ID') }}</th>
                                <th>{{ __('Image') }}</th>
                                <th>{{ __('Temple Name') }}</th>
                                <th>{{ __('Tagline') }}</th>
                                <th>{{ __('Location') }}</th>
                                <th>{{ __('Landmark') }}</th>
                                <th>{{ __('History & Significance') }}</th>
                                <th>{{ __('Rituals') }}</th>
                                <th>{{ __('Opening Time') }}</th>
                                <th>{{ __('Closing Time') }}</th>
                                <th>{{ __('Trust Info') }}</th>
                                <th>{{ __('Facilities & Guidelines') }}</th>
                                <th>{{ __('How to Reach') }}</th>
                                <th>{{ __('Status') }}</th>
                                <th>{{ __('Action') }}</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($bannedTemples as $temple)
                            <tr>
                                <td>{{ $temple->id }}</td>
                                <td>
                                    @if($temple->images->count() > 0)
                                    <img src="{{ asset('storage/' . $temple->images->first()->image_path) }}" width="50">
                                    @else
                                    No Image
                                    @endif
                                </td>
                                <td>{{ $temple->temple_name }}</td>
                                <td>{{ $temple->tagline }}</td>
                                <td>{{ $temple->location }}</td>
                                <td>{{ $temple->landmark }}</td>
                                <td>{{ $temple->history_significance }}</td>
                                <td>{{ $temple->rituals }}</td>
                                <td>{{ $temple->opening_time }}</td>
                                <td>{{ $temple->closing_time }}</td>
                                <td>{{ $temple->trust_info }}</td>
                                <td>{{ $temple->facilities_guidelines }}</td>
                                <td>{{ $temple->how_to_reach }}</td>
                                <td>{{ ucfirst($temple->status) }}</td>
                                <td>
                                    <div class="d-flex justify-content-start gap-2">
                                        <a href="{{ route('temples.show', $temple->id) }}" class="btn btn-info btn-sm">View</a>

                                    </div>
                                </td>

                            </tr>
                            @empty
                            <tr>
                                <td colspan="15">No temples found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</div>
@endsection