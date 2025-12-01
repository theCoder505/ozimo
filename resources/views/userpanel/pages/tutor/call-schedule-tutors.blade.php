@extends('userpanel.layout.app')

@section('title')
    Tutor's Call Schedule | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
@endsection


@section('content')
    <div class="main-container">
        <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">

        <div class="container py-10">
            <div class="row">
                <div class="col-lg-10 offset-lg-1">
                    <div class="card p-md-10 p-8">
                        <h3 class="m-0 fs-2 text-black fw-bolder">Connect with a skilled tutor for only 5$</h3>
                        <p class="text-gray-500 fs-5 mt-2">Experience {{ $appname }} with a complimentary 30-minute trial lesson.</p>

                        <h4 class="m-0 fs-4 text-black fw-bolder mt-3">Date</h4>
                        <div class="mb-10 fv-row mt-4" data-kt-buttons="true">
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2 active">
                                <input type="radio" class="btn-check" name="learn_goal" value="Tue, Nov 7th" />
                                <span>Tue, Nov 7th</span>
                            </label>
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                <input type="radio" class="btn-check" name="learn_goal" value="Thu, Nov 9th" />
                                <span>Thu, Nov 9th</span>
                            </label>
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                <input type="radio" class="btn-check" name="learn_goal" value="Fri, Nov 10th" />
                                <span>Fri, Nov 10th</span>
                            </label>
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                <input type="radio" class="btn-check" name="learn_goal" value="Sat, Nov 11th" />
                                <span>Sat, Nov 11th</span>
                            </label>
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                <input type="radio" class="btn-check" name="learn_goal" value="Sun, Nov 12th" />
                                <span>Sun, Nov 12th</span>
                            </label>
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                <input type="radio" class="btn-check" name="learn_goal" value="Mon, Nov 13th" />
                                <span>Mon, Nov 13th</span>
                            </label>
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                <input type="radio" class="btn-check" name="learn_goal" value="Tue, Nov 14th" />
                                <span>Tue, Nov 14th</span>
                            </label>
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                <input type="radio" class="btn-check" name="learn_goal" value="Tue, Nov 15th" />
                                <span>Tue, Nov 15th</span>
                            </label>
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                <input type="radio" class="btn-check" name="learn_goal" value="Tue, Nov 16th" />
                                <span>Tue, Nov 16th</span>
                            </label>
                        </div>



                        <h4 class="m-0 fs-4 text-black fw-bolder mt-3">Time of day</h4>
                        <div class="mb-10 fv-row mt-4" data-kt-buttons="true">
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2 active">
                                <input type="radio" class="btn-check" name="learn_goal" value="Evening" />
                                <span>Evening</span>
                            </label>
                        </div>


                        <h4 class="m-0 fs-4 text-black fw-bolder mt-3">Available times</h4>
                        <div class="mb-10 fv-row mt-4" data-kt-buttons="true">
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2 active">
                                <input type="radio" class="btn-check" name="learn_goal" value="1:00 pm" />
                                <span>1:00 pm</span>
                            </label>
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                <input type="radio" class="btn-check" name="learn_goal" value="3:30 pm" />
                                <span>3:30 pm</span>
                            </label>
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                <input type="radio" class="btn-check" name="learn_goal" value="4:30 pm" />
                                <span>4:30 pm</span>
                            </label>
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                <input type="radio" class="btn-check" name="learn_goal" value="9:30 pm" />
                                <span>9:30 pm</span>
                            </label>
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                <input type="radio" class="btn-check" name="learn_goal" value="10:00 pm" />
                                <span>10:00 pm</span>
                            </label>
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                <input type="radio" class="btn-check" name="learn_goal" value="10:30 pm" />
                                <span>10:30 pm</span>
                            </label>
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                <input type="radio" class="btn-check" name="learn_goal" value="11:00 pm" />
                                <span>11:00 pm</span>
                            </label>
                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                <input type="radio" class="btn-check" name="learn_goal" value="11:30 pm" />
                                <span>11:30 pm</span>
                            </label>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="/direct-call-payment" class="btn btn-primary">Schedule</a>
                        </div>

                    </div>
                </div>
            </div>


        </div>

    </div>
@endsection


@section('customjs')
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>
@endsection
