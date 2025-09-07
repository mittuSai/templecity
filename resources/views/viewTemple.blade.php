@extends('include.app')

@section('header')
<script src="{{ asset('asset/script/viewTempleProfile.js') }}"></script>
<link rel="stylesheet" href="{{ asset('asset/style/viewTempleProfile.css') }}">
@endsection

@section('content')

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div>
            {{-- Temple Thumbnail --}}
            @if(!empty($temple->images) && $temple->images->first())
            <img class="rounded-circle img-border mr-2" width="60" height="60"
                src="{{ asset('storage/' . $temple->images->first()->image_path) }}" alt="Temple Image">
            @else
            <img class="rounded-circle img-border mr-2" width="60" height="60"
                src="{{ asset('default-temple.png') }}" alt="Temple">
            @endif

            <h4 class="mb-0">
                {{ $temple->temple_name }}
            </h4>
        </div>
        <div class="d-flex justify-content-end">
            <a href="{{route('add-puja-from-temple',$temple->id)}}" class="ml-auto btn btn-warning btn-sm text-white">{{ __('Add Puja') }}</a>
        </div>
        <div class="d-flex justify-content-end">
            <a href="{{route('deities.add',$temple->id)}}" class="ml-auto btn btn-dark btn-sm text-white">{{ __('Add Deity') }}</a>
        </div>
        <div>
            <a href="{{ route('add-donation') }}" class="btn btn-primary">Add Donation</a>
        </div>
        <div>
            <a href="{{route('temples.teams.add',$temple->id)}}" class="ml-auto btn btn-warning btn-sm text-white">{{ __('Add Admin') }}</a>
        </div>
        <div>
            <a href="{{route('temples.edit',$temple->id)}}" class="ml-auto btn btn-info btn-sm text-white">{{ __('Edit Temple') }}</a>
        </div>



    </div>

    <div class="card-body">

        <div class="row mb-3">
            <div class="col-md-3">
                <label class="mb-0 text-grey">Tagline</label>
                <p class="mt-0 p-data">{{ $temple->tagline }}</p>
            </div>
            <div class="col-md-3">
                <label class="mb-0 text-grey">Location</label>
                <p class="mt-0 p-data">{{ $temple->location }}</p>
            </div>
            <div class="col-md-3">
                <label class="mb-0 text-grey">Landmark</label>
                <p class="mt-0 p-data">{{ $temple->landmark }}</p>
            </div>
            <div class="col-md-3">
                <label class="mb-0 text-grey">Trust Info</label>
                <p class="mt-0 p-data">{{ $temple->trust_info }}</p>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3">
                <label class="mb-0 text-grey">Opening Time</label>
                <p class="mt-0 p-data">{{ $temple->opening_time }}</p>
            </div>
            <div class="col-md-3">
                <label class="mb-0 text-grey">Closing Time</label>
                <p class="mt-0 p-data">{{ $temple->closing_time }}</p>
            </div>
            <div class="col-md-3">
                <label class="mb-0 text-grey">Facilities & Guidelines</label>
                <p class="mt-0 p-data">{{ $temple->facilities_guidelines }}</p>
            </div>
            <div class="col-md-3">
                <label class="mb-0 text-grey">How to Reach</label>
                <p class="mt-0 p-data">{{ $temple->how_to_reach }}</p>
            </div>
        </div>

        <div class="mb-3">
            <label class="mb-0 text-grey">History & Significance</label>
            <p class="mt-0 p-data">{{ $temple->history_significance }}</p>
        </div>

        <div class="mb-3">
            <label class="mb-0 text-grey">Rituals</label>
            <p class="mt-0 p-data">{{ $temple->rituals }}</p>
        </div>
        <div class="card mt-3">
            <div class="card-header">
                <h4 class="mb-0">Temple Status Actions</h4>
            </div>
            <div class="card-body text-center">
                <div class="d-flex justify-content-start gap-3" style="gap: 5px;">
                    <!-- Approve Button -->
                    <button class="btn btn-success btn-status {{$temple->status==='approved' ?'d-none':''}}"
                        data-id="{{ $temple->id }}"
                        data-status="approved">
                        <i class="fas fa-check-circle mt-1 mx-2"></i> Approve
                    </button>

                    <!-- Ban Button -->
                    <button class="btn btn-danger btn-status"
                        data-id="{{ $temple->id }}"
                        data-status="banned">
                        <i class="fas fa-ban mx-2"></i> Ban
                    </button>
                </div>
            </div>
        </div>

        {{-- Temple Images
        <div class="row">
            <div class="col-12">
                <label class="mb-2 text-grey">Temple Images</label>
                <div class="row">
                    @forelse($temple->images as $image)
                    <div class="col-md-3 mb-3">
                        <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank">
        <img src="{{ asset('storage/' . $image->image_path) }}" class="img-fluid rounded shadow">
        </a>
    </div>
    @empty
    <p class="ml-3">No images available.</p>
    @endforelse
</div>
</div>
</div> --}}

</div>
</div>
<div class="card shadow-sm border-0 mb-5">
    <div class="card-header bg-white border-bottom-0">
        <ul class="nav nav-pills card-header-pills" id="templeTabs">
            @php
            $relations = [
            'images' => ['label' => 'Images', 'count' => $image->count()],
            'pujas' => ['label' => 'Pujas', 'count' => $pujas->total()],
            'donations' => ['label' => 'Donations', 'count' => $donations->total()],
            'services' => ['label' => 'Services', 'count' => $services->total()],
            'amenities' => ['label' => 'Amenities', 'count' => $amenities->total()],
            'deity' => ['label' => 'Deity', 'count' => $deity->total()],
            'team' => ['label' => 'Team', 'count' => $team->total()],
            ];
            @endphp

            @foreach($relations as $key => $item)
            <li class="nav-item">
                <a class="nav-link {{ $activeTab === $key ? 'active' : '' }}"
                    data-toggle="tab"
                    href="#tab{{ ucfirst($key) }}"
                    role="tab">
                    {{ __($item['label']) }}
                    <span class="badge badge-secondary">{{ $item['count'] }}</span>
                </a>
            </li>
            @endforeach
        </ul>
    </div>

    <div class="card-body tab-content">
        {{-- Images --}}
        <div role="tabpanel"
            class="tab-pane fade {{ $activeTab === 'images' ? 'show active' : '' }}"
            id="tabImages">
            @if($image->count())
            <div class="row">
                @foreach($image as $img)
                <div class="col-md-3 mb-3">
                    <img src="{{ asset('storage/'.$img->path) }}" class="img-fluid rounded shadow-sm">
                </div>
                @endforeach
            </div>
            @else
            <p class="text-muted">No images available.</p>
            @endif
        </div>

        {{-- Pujas --}}
        <div role="tabpanel"
            class="tab-pane fade {{ $activeTab === 'pujas' ? 'show active' : '' }}"
            id="tabPujas">
            <div class="table-responsive col-12 mt-3">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Temple</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Duration</th>
                            <th>Frequency</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pujas as $puja)
                        <tr>
                            <td>{{ $puja->id }}</td>
                            <td>
                                @if($puja->image)
                                <img src="{{ asset($puja->image) }}" alt="Puja Image" style="max-width: 80px;">
                                @else
                                -
                                @endif
                            </td>
                            <td>{{ $puja->temple->temple_name ?? '-' }}</td>
                            <td>{{ $puja->name }}</td>
                            <td>{{ $puja->type }}</td>
                            <td>{{ $puja->duration ?? '-' }}</td>
                            <td>{{ ucfirst($puja->frequency) }}</td>
                            <td>{{ $puja->amount }}</td>
                            <td>
                                @if($puja->is_active)
                                <span class="badge bg-success">Active</span>
                                @else
                                <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('puja.edit', $puja->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('puja.destroy', $puja->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center">No Pujas Found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $pujas->appends(['tab' => 'pujas'])->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>

        {{-- Donations --}}
        <div role="tabpanel"
            class="tab-pane fade {{ $activeTab === 'donations' ? 'show active' : '' }}"
            id="tabDonations">
            <div class="table-responsive col-12 mt-3">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Temple</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donations as $index => $donation)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($donation->image)
                                <img src="{{ asset('storage/' . $donation->image) }}"
                                    class="img-fluid rounded shadow-sm border"
                                    width="80" height="80"
                                    alt="Donation Image">
                                @else
                                <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            <td>{{ $donation->name }}</td>
                            <td>{{ $donation->category }}</td>
                            <td>₹{{ number_format($donation->price, 2) }}</td>
                            <td>{{ $donation->temple->temple_name ?? '—' }}</td>
                            <td>
                                <a href="{{ route('donations.edit', $donation->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                {{-- Uncomment delete form if needed --}}
                                {{-- <form action="{{ route('donations.destroy', $donation->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this donation?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form> --}}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No donations found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="d-flex justify-content-center">
                    {{ $donations->appends(['tab' => 'donations'])->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>

        {{-- Services --}}
        <div role="tabpanel"
            class="tab-pane fade {{ $activeTab === 'services' ? 'show active' : '' }}"
            id="tabServices">
            <div class="table-responsive col-12 mt-3">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Temple</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($services as $templeService)
                        <tr>
                            <td>{{ $templeService->id }}</td>
                            <td>
                                @if($templeService->image)
                                <img src="{{ asset($templeService->image) }}"
                                    alt="Service Image"
                                    class="img-fluid rounded shadow-sm border"
                                    width="80" height="80">
                                @else
                                <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            <td>{{ $templeService->temple->temple_name ?? '—' }}</td>
                            <td>{{ $templeService->name }}</td>
                            <td>{{ $templeService->price }}</td>
                            <td>{{ $templeService->date }}</td>
                            <td>
                                <a href="{{ route('temple-service.edit', $templeService->id) }}"
                                    class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('temple-service.destroy', $templeService->id) }}"
                                    method="POST" class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this service?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No Services Found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>




                {{-- Pagination --}}
                <div class="d-flex justify-content-center">
                    {{ $services->appends(['tab' => 'services'])->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>

        {{-- Amenities --}}
        <div role="tabpanel"
            class="tab-pane fade {{ $activeTab === 'amenities' ? 'show active' : '' }}"
            id="tabAmenities">
            <div class="col-12 mt-3">

                {{-- Add Amenity Form --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Add Amenity</h5>
                    </div>
                    <div class="card-body">
                        <form id="amenityForm">
                            @csrf
                            <div class="form-row align-items-center">
                                <div class="col-md-8 col-12 mb-2 mb-md-0">
                                    <input type="text" id="amenityName" name="name" class="form-control" placeholder="Enter amenity name" required>
                                </div>
                                <div class="col-md-4 col-12">
                                    <button type="submit" class="btn btn-primary btn-block">Add Amenity</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Amenity List Table --}}
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="amenityTable">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th style="width: 180px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($amenities as $amenity)
                            <tr id="amenityRow-{{ $amenity->id }}">
                                <td class="amenityName">{{ $amenity->name }}</td>
                                <td>
                                    <button class="btn btn-sm btn-warning editAmenityBtn" data-id="{{ $amenity->id }}" data-name="{{ $amenity->name }}">Edit</button>
                                    <button class="btn btn-sm btn-danger deleteAmenityBtn" data-id="{{ $amenity->id }}">Delete</button>
                                </td>
                            </tr>
                            @empty
                            <tr id="noAmenityRow">
                                <td colspan="2" class="text-center">No Amenities Found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    {{-- Pagination if you’re paginating --}}
                    @if(method_exists($amenities, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $amenities->appends(['tab' => 'amenities'])->links('pagination::bootstrap-4') }}
                    </div>
                    @endif
                </div>

            </div>
        </div>

        {{-- Edit Modal --}}
        <div class="modal fade" id="editAmenityModal" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <form id="editAmenityForm">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Amenity</h5>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" id="editAmenityId">
                            <div class="form-group">
                                <label for="editAmenityName">Amenity Name</label>
                                <input type="text" id="editAmenityName" name="name" class="form-control" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Update Amenity</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <script>
            $(document).ready(function() {
                let templeId = "{{ $temple->id }}";

                // Store Amenity
                $("#amenityForm").submit(function(e) {
                    e.preventDefault();
                    let name = $("#amenityName").val();

                    $.ajax({
                        url: `/temples/${templeId}/amenities/store`,
                        method: "POST",
                        data: {
                            _token: "{{ csrf_token() }}",
                            name: name
                        },
                        success: function(res) {
                            $("#amenityName").val('');
                            $("#noAmenityRow").remove();
                            $("#amenityTable tbody").append(`
                    <tr id="amenityRow-${res.id}">
                        <td class="amenityName">${res.name}</td>
                        <td>
                            <button class="btn btn-sm btn-warning editAmenityBtn" data-id="${res.id}" data-name="${res.name}">Edit</button>
                            <button class="btn btn-sm btn-danger deleteAmenityBtn" data-id="${res.id}">Delete</button>
                        </td>
                    </tr>
                `);
                        }
                    });
                });

                // Open Edit Modal
                $(document).on("click", ".editAmenityBtn", function() {
                    let id = $(this).data("id");
                    let name = $(this).data("name");
                    $("#editAmenityId").val(id);
                    $("#editAmenityName").val(name);
                    $("#editAmenityModal").modal("show");
                });

                // Update Amenity
                $("#editAmenityForm").submit(function(e) {
                    e.preventDefault();
                    let id = $("#editAmenityId").val();
                    let name = $("#editAmenityName").val();

                    $.ajax({
                        url: `/amenities/${id}`,
                        method: "PUT",
                        data: {
                            _token: "{{ csrf_token() }}",
                            name: name
                        },
                        success: function(res) {
                            $(`#amenityRow-${id} .amenityName`).text(res.name);
                            $(`#amenityRow-${id} .editAmenityBtn`).data("name", res.name);
                            $("#editAmenityModal").modal("hide");
                        }
                    });
                });

                // Delete Amenity
                $(document).on("click", ".deleteAmenityBtn", function() {
                    let id = $(this).data("id");

                    if (!confirm("Are you sure you want to delete this amenity?")) return;

                    $.ajax({
                        url: `/amenities/${id}`,
                        method: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function() {
                            $(`#amenityRow-${id}`).remove();
                            if ($("#amenityTable tbody tr").length === 0) {
                                $("#amenityTable tbody").append(`<tr id="noAmenityRow"><td colspan="2" class="text-center">No Amenities Found</td></tr>`);
                            }
                        }
                    });
                });
            });
        </script>

        {{-- Deity --}}
        <div role="tabpanel"
            class="tab-pane fade {{ $activeTab === 'deity' ? 'show active' : '' }}"
            id="tabDeity">
            <div class="table-responsive col-12 mt-3">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Temple</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($deity as $index => $d)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($d->image)
                                <img src="{{ asset('storage/' . $d->image) }}"
                                    class="img-fluid rounded shadow-sm border"
                                    width="80" height="80"
                                    alt="Deity Image">
                                @else
                                <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            <td>{{ $d->deity_name }}</td>
                            <td>{{ Str::limit($d->about, 50, '...') }}</td>
                            <td>{{ $d->temple->temple_name ?? '—' }}</td>
                            <td>
                                <a href="{{ route('deities.edit', $d->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                {{-- Uncomment if delete is needed --}}
                                {{-- <form action="{{ route('deities.destroy', $d->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this deity?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form> --}}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No deities found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                {{-- Pagination --}}
                <div class="d-flex justify-content-center">
                    {{ $deity->appends(['tab' => 'deity'])->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
        {{-- Team --}}
        <div role="tabpanel"
            class="tab-pane fade {{ $activeTab === 'team' ? 'show active' : '' }}"
            id="tabTeam">
            <div class="table-responsive col-12 mt-3">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Position</th>
                            <th>About</th>
                            <th>Temple</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($team as $index => $member)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                @if($member->image)
                                <img src="{{ asset('storage/' . $member->image) }}"
                                    class="img-fluid rounded shadow-sm border"
                                    width="80" height="80"
                                    alt="Team Image">
                                @else
                                <span class="text-muted">No Image</span>
                                @endif
                            </td>

                            <td>{{ $member->name }}</td>
                            <td>{{ $member->position }}</td>
                            <td>{{ Str::limit($member->about, 50, '...') }}</td>
                            <td>{{ $temple->temple_name ?? '—' }}</td>

                            <td>
                                <a href="{{ route('temples.teams.edit', $member->id) }}"
                                    class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('temples.teams.delete', $member->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Are you sure you want to delete this team member?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No Administration Team members found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>


                @if ($team instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="d-flex justify-content-center">
                    {!! $team->appends(['tab' => 'team'])->links('pagination::bootstrap-4') !!}
                </div>
                @endif
            </div>
        </div>


    </div>
</div>

</div>





<script>
    document.querySelectorAll('.btn-status').forEach(button => {
        button.addEventListener('click', function() {
            let templeId = this.getAttribute('data-id');
            let status = this.getAttribute('data-status');
            fetch(`/temple/${templeId}/status`, {

                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'

                    },

                    body: JSON.stringify({
                        status: status
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status) {
                        alert(`Temple status changed to: ${data.data.status}`);
                    } else {
                        alert('Failed to update status.');
                    }
                })
                .catch(err => console.error(err));
        });
    });
</script>
@endsection