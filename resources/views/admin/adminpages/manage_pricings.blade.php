@extends('admin.layouts.app')

@section('title')
    Manage Pricings
@endsection

@section('content')
    <style>
        .package_div {
            background: #fff;
            padding: 25px;
            border-radius: 15px;
            font-family: arial;
            box-shadow: 0px 0px 10px 0px #c4c4c4;
            transition: all 0.5s;
            margin-bottom: 50px;
        }
    </style>

    <div class="main-content">
        <div class="section__content section__content--p30">
            <div class="container-fluid">


                <div class="col-12 allAlerts">
                    @if (session()->has('alertMsg'))
                        <div class="alert text-center {{ session()->get('type') }} alert-dismissible fade show"
                            role="alert">
                            {{ session()->get('alertMsg') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                </div>





                <div class="showAddNewPost mb-5">

                    <h1 class="mb-2 mb-md-4 text-center title">
                        Manage Packages
                    </h1>

                    <div class="pricing_tabs">
                        <div class="pricing_tab_line activated_tab" onclick="showPackage(this)" data-id="package1">30 Minutes</div>
                        <div class="pricing_tab_line" onclick="showPackage(this)" data-id="package2">1 Hours</div>
                        <div class="pricing_tab_line" onclick="showPackage(this)" data-id="package3">1.5 Hours</div>
                        <div class="pricing_tab_line" onclick="showPackage(this)" data-id="package4">2 Hours</div>
                        <div class="pricing_tab_line" onclick="showPackage(this)" data-id="package5">5 Hours</div>
                    </div>


                    @include('admin.adminpages.pricings.30mints_pricing')
                    @include('admin.adminpages.pricings.onehour_pricing')
                    @include('admin.adminpages.pricings.oneAndHalfHour_pricing')
                    @include('admin.adminpages.pricings.twohours_pricing')
                    @include('admin.adminpages.pricings.fivehours_pricing')
                </div>


            </div>
        </div>
    </div>


    <script>
        $(".managepricings").addClass("active");

        function addservice(passedThis) {
            let content = '   <div class="service_line">' +
                '<div class="row">' +
                '<div class="form-group col-md-4">' +
                ' <input type="hidden" name="service_id[]" value="0"> <input type="text" class="form-control" required' +
                ' placeholder="Service Text" name="service_text[]">' +
                '</div>' +
                '<div class="form-group col-md-4">' +
                '<select name="service_option[]" id="" class="form-control">' +
                '<option value="1">Available</option>' +
                '<option value="0">Not Available</option>' +
                '</select>' +
                '</div>' +
                '<div class="col-md-4">' +
                '<div class="btn btn-sm btn-warning" onclick="removeservice(this)">' +
                'Remove Service' +
                '</div>' +
                '</div>' +
                '</div>' +
                '</div>';
            $(passedThis).parent().children(".all_services").append(content);
        }



        function removeservice(passedThis) {
            $(passedThis).parent().parent().remove();
        }
    </script>
@endsection
