@extends('include.app')


@section('content')
    <style>
        #Section2 table.dataTable td {
            white-space: normal !important;
        }

        .w-30 {
            width: 30% !important;
        }
    </style>
    <div class="card mt-3">
        <div class="card-header">
            <h4>{{ __('Subscriptions') }}</h4>

            <a data-toggle="modal" data-target="#addCatModal" href=""
                class="ml-auto btn btn-primary text-white">{{ __('Add_Subscriptions') }}</a>
        </div>
        <div class="card-body">
            <ul class="nav nav-pills border-b mb-3  ml-0">

                <li role="presentation" class="nav-item"><a class="nav-link pointer active" href="#Section1"
                        aria-controls="home" role="tab" data-toggle="tab">{{ __('Subscriptions') }}<span
                            class="badge badge-transparent "></span></a>
                </li>
                <!-- 
                            <li role="presentation" class="nav-item"><a class="nav-link pointer" href="#Section2" role="tab"
                                    data-toggle="tab">{{ __('Suggestions') }}
                                    <span class="badge badge-transparent "></span></a>
                            </li> -->
            </ul>

            <div class="tab-content tabs" id="home">
                {{-- Section 1 --}}
                <div role="tabpanel" class="row tab-pane active" id="Section1">
                    <div class="table-responsive col-12">
                        <table class="table table-striped w-100" id="categoriesTable">
                            <thead>
                                <tr>
                                    <th>{{ __('Plan Name') }}</th>
                                    <th>{{ __('Price') }}</th>
                                    <th> {{ __('Validate Days') }} </th>
                                    <th> {{ __('Status') }} </th>
                                    <th>{{ __('Benefits') }}</th>
                                    <th>{{ __('Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- Section 2 --}}
                <!-- <div role="tabpanel" class="row tab-pane" id="Section2">
                                <div class="table-responsive col-12">
                                    <table class="table table-striped w-100" id="suggestionsTable">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Plan Name') }}</th>
                                                <th class="w-30">{{ __('Price') }}</th>
                                                <th class="w-30">{{ __('Validate Days') }}</th>
                                                <th class="w-30">{{ __('Status') }}</th>
                                                <th>{{ __('Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div> -->

            </div>
        </div>

        {{-- Edit Category Modal --}}
        <div class="modal fade" id="editCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>{{ __('Edit Subscription') }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form id="editCatForm" method="POST" action="">
                            @csrf
                            <input type="hidden" id="editCatId" name="id">

                            <div class="form-group">
                                <label>{{ __('Plan Name') }}</label>
                                <input type="text" id="editCatName" name="name" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>{{ __('Price') }}</label>
                                <input type="number" id="editCatPrice" name="price" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>{{ __('Validate Days') }}</label>
                                <input type="number" id="editCatDays" name="days" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>{{ __('Status') }}</label>
                                <select id="editCatStatus" name="is_active" class="form-control">
                                    <option value="0">{{ __('Active') }}</option>
                                    <option value="1">{{ __('Inactive') }}</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>{{ __('Subscription Benefits') }}</label>
                                <textarea id="editCatBenefits" name="benefits" class="form-control" rows="3"
                                    placeholder="Enter benefits, separated by commas"></textarea>
                            </div>

                            <!-- <div class="form-group">
                                <label>{{ __('QR Code Image') }}</label>
                                <input type="file" name="qr_image" id="editImage" class="form-control" accept="image/*">
                            </div> -->

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Add Category Modal --}}
        <div class="modal fade" id="addCatModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>{{ __('Add Subscription') }}</h5>

                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">

                        <form action="" method="post" enctype="multipart/form-data" id="addCatForm" autocomplete="off">
                            @csrf

                            <div class="form-group">
                                <label>{{ __('Plan Name') }}</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>{{ __('Price') }}</label>
                                <input type="number" name="price" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>{{ __('Validate Days') }}</label>
                                <input type="number" name="days" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>{{ __('Status') }}</label>
                                <select name="is_active" class="form-control">
                                    <option value="0">{{ __('Active') }}</option>
                                    <option value="1">{{ __('In Active') }}</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>{{ __('Subscription Benefits') }}</label>
                                <textarea name="benefits" class="form-control" rows="4"
                                    placeholder="{{ __('Add different benefits separated by commas') }}"
                                    required></textarea>
                            </div>

                            <!-- <div class="form-group">
                                <label>{{ __('QR Code Image') }}</label>
                                <input type="file" name="qr_image" class="form-control" accept="image/*">
                            </div> -->

                            <div class="form-group">
                                <input class="btn btn-primary mr-1" type="submit" value="{{ __('Submit') }}">
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>


        <script>
            $(document).ready(function () {
                $(".sideBarli").removeClass("activeLi");
                $(".SubscriptionsSideA").addClass("activeLi");

                // Fetch Sound Categories
                var url = `${domainUrl}getFaqCats`;
                var faqCategories;
                $.getJSON(url).done(function (data) {
                    faqCategories = data.data;
                });

                $("#categoriesTable").dataTable({
                    dom: "Bfrtip",
                    buttons: ["copy", "csv", "excel", "pdf", "print"],
                    processing: true,
                    serverSide: true,
                    serverMethod: "post",
                    aaSorting: [[0, "desc"]],
                    columnDefs: [
                        {
                            targets: [0, 1, 2, 3],
                            orderable: false,
                        },
                    ],
                    ajax: {
                        url: `${domainUrl}fetchSubscriptionsList`,
                        data: function (data) { },
                        error: (error) => {
                            console.log(error);
                        },
                    },
                });
                $("#suggestionsTable").dataTable({
                    dom: "Bfrtip",
                    buttons: ["copy", "csv", "excel", "pdf", "print"],
                    processing: true,
                    serverSide: true,
                    serverMethod: "post",
                    aaSorting: [[0, "desc"]],
                    columnDefs: [
                        {
                            targets: [0, 1, 2],
                            orderable: false,
                        },
                    ],
                    ajax: {
                        url: `${domainUrl}fetchSubscriptionSuggestionsList`,
                        data: function (data) { },
                        error: (error) => {
                            console.log(error);
                        },
                    },
                });
                $("#suggestionsTable").on("click", ".delete", function (event) {
                    event.preventDefault();
                    swal({
                        title: strings.doYouReallyWantToContinue,
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    }).then((isConfirm) => {
                        if (isConfirm) {
                            if (user_type == "1") {
                                var id = $(this).attr("rel");
                                var url =
                                    `${domainUrl}deleteSubscriptionSuggestion` + "/" + id;

                                $.getJSON(url).done(function (data) {
                                    console.log(data);
                                    $("#suggestionsTable")
                                        .DataTable()
                                        .ajax.reload(null, false);
                                    iziToast.success({
                                        title: strings.success,
                                        message: strings.operationSuccessful,
                                        position: "topRight",
                                    });
                                });
                            } else {
                                iziToast.error({
                                    title: strings.error,
                                    message: strings.youAreTester,
                                    position: "topRight",
                                });
                            }
                        }
                    });
                });
                $("#categoriesTable").on("click", ".delete", function (event) {
                    event.preventDefault();
                    swal({
                        title: strings.doYouReallyWantToContinue,
                        icon: "warning",
                        buttons: true,
                        dangerMode: true,
                    }).then((isConfirm) => {
                        if (isConfirm) {
                            if (user_type == "1") {
                                var id = $(this).attr("rel");
                                var url = `${domainUrl}deleteSubscription` + "/" + id;

                                $.getJSON(url).done(function (data) {
                                    console.log(data);
                                    $("#categoriesTable")
                                        .DataTable()
                                        .ajax.reload(null, false);
                                    iziToast.success({
                                        title: strings.success,
                                        message: strings.operationSuccessful,
                                        position: "topRight",
                                    });
                                });
                            } else {
                                iziToast.error({
                                    title: strings.error,
                                    message: strings.youAreTester,
                                    position: "topRight",
                                });
                            }
                        }
                    });
                });

                $("#addCatForm").on("submit", function (event) {
                    event.preventDefault();
                    $(".loader").show();
                    if (user_type == "1") {
                        var formdata = new FormData($("#addCatForm")[0]);
                        $.ajax({
                            url: `${domainUrl}addSubscription`,
                            type: "POST",
                            data: formdata,
                            dataType: "json",
                            contentType: false,
                            cache: false,
                            processData: false,
                            success: function (response) {
                                $(".loader").hide();
                                $("#addCatModal").modal("hide");
                                $("#addCatForm").trigger("reset");
                                $("#categoriesTable").DataTable().ajax.reload(null, false);
                                iziToast.success({
                                    title: strings.success,
                                    message: strings.operationSuccessful,
                                    position: "topRight",
                                });
                            },
                            error: (error) => {
                                $(".loader").hide();
                                console.log(JSON.stringify(error));
                            },
                        });
                    } else {
                        $(".loader").hide();
                        iziToast.error({
                            title: strings.error,
                            message: strings.youAreTester,
                            position: "topRight",
                        });
                    }
                });
                $("#editCatForm").on("submit", function (event) {
                    event.preventDefault();
                    $(".loader").show();
                    if (user_type == "1") {
                        var formdata = new FormData($("#editCatForm")[0]);
                        $.ajax({
                            url: `${domainUrl}editSubscription`,
                            type: "POST",
                            data: formdata,
                            dataType: "json",
                            contentType: false,
                            cache: false,
                            processData: false,
                            success: function (response) {
                                $(".loader").hide();
                                $("#editCatModal").modal("hide");
                                $("#editCatForm").trigger("reset");
                                $("#categoriesTable").DataTable().ajax.reload(null, false);
                                iziToast.success({
                                    title: strings.success,
                                    message: strings.operationSuccessful,
                                    position: "topRight",
                                });
                            },
                            error: (error) => {
                                $(".loader").hide();
                                console.log(JSON.stringify(error));
                            },
                        });
                    } else {
                        $(".loader").hide();
                        iziToast.error({
                            title: strings.error,
                            message: strings.youAreTester,
                            position: "topRight",
                        });
                    }
                });

                $("#categoriesTable").on("click", ".edit", function (event) {
                    event.preventDefault();

                    var name = $(this).data("name");
                    var price = $(this).data("price");
                    var days = $(this).data("days");
                    var status = $(this).data("status"); // Assuming status holds 0 or 1
                    var id = $(this).attr("rel");
                    var benefits = $(this).data("benefits");
                    // var image = $(this).data('qr_image')

                    console.log(name, price, days, status, id); // Debugging log

                    // Set the values in the modal form
                    $("#editCatId").val(id);
                    $("#editCatName").val(name);
                    $("#editCatPrice").val(price);
                    $("#editCatDays").val(days);
                    $("#editCatBenefits").val(benefits);
                    // $('#editImage').val(image);

                    // Ensure the dropdown is correctly set
                    $("#editCatStatus").val(status).change();

                    // Show the modal
                    $("#editCatModal").modal("show");
                });


                $("#faqTable").on("click", ".edit", function (event) {
                    event.preventDefault();

                    var question = $(this).data("question");
                    var answer = $(this).data("answer");
                    var catId = $(this).data("cat");
                    var id = $(this).attr("rel");

                    $("#editFaqId").val(id);
                    $("#editFaqQuestion").val(question);
                    $("#editFaqAnswer").val(answer);

                    $("#editFaqCategory").empty();

                    $.each(faqCategories, function (indexInArray, category) {
                        $("#editFaqCategory").append(`
                                <option ${category.id == catId ? "selected" : ""
                            } value="${category.id}">${category.title}</option>
                            `);
                    });

                    $("#editFaqModal").modal("show");
                });
            });

        </script>
@endsection