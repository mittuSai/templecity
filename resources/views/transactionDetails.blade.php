@extends('include.app')

@section('content')
<div class="card mt-3">
    <div class="card-header">
        <h4>Transaction Details</h4>
    </div>
    <div class="card-body">
        <div class="table-responsive col-12">
            <table class="table table-striped w-100" id="transactionsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User Name</th>
                        <th>Transaction ID</th>
                        <th>Subscription ID</th>
                        <th>Subscription Name</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($result as $row)
                    <tr>
                        <td>{{ $row->id }}</td>
                        <td>{{ $row->user_name }}</td>
                        <td>{{ $row->transaction_id }}</td>
                        <td>{{ $row->subscriptions_id }}</td>
                        <td>{{ $row->subscription_name }}</td>
                        <td>{{ $row->price }}</td>
                        <td>
                           <button type="button"
        class="btn btn-info btn-sm view-btn"
        data-user-id="{{ $row->user_id }}"
        data-transaction-id="{{ $row->transaction_id }}"
        data-subscription-id="{{ $row->subscriptions_id }}"
        data-toggle="modal"
        data-target="#subscriptionModal">
    View
</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@php
    $subscriptions = \App\Models\Subscription::all();
@endphp

<!-- Subscription Modal -->
<div class="modal fade" id="subscriptionModal" tabindex="-1" role="dialog" aria-labelledby="subscriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="subscriptionForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="subscriptionModalLabel">Select Subscription Plan</h5>
                    <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label for="subscriptionPlan">Subscription Plan</label>
                        <select class="form-control" id="subscriptionPlan" name="subscription_id">
                            @foreach($subscriptions as $subscription)
                                <option value="{{ $subscription->id }}">
                                    {{ $subscription->name }} (₹{{ $subscription->price }})
                                </option>
                            @endforeach
                        </select>
                    </div>
    <input type="hidden" id="userId" name="user_id">
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Activate Plan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('footer')
<!-- jQuery and Bootstrap (for modal functionality) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$('#subscriptionForm').on('submit', function (e) {
    e.preventDefault();

    // const doctorId = $('#userId').val();
    const subscriptionId = $('#subscriptionPlan').val();
    const token = $('input[name="_token"]').val();

    $.ajax({
        url: `${domainUrl}activate-subscription`,
        type: 'POST',
        data: {
            doctor_id: doctorId,
            subscription_id: subscriptionId,
            _token: token
        },
        success: function (res) {
            if (res.status) {
                $('#subscriptionModal').modal('hide');
                alert(res.message);
                setTimeout(() => location.reload(), 1000);
            } else {
                alert(res.message || 'Something went wrong');
            }
        },
        error: function (err) {
            console.error(err);
            alert('Server error. Please try again.');
        }
    });
});

</script>
@endsection
