@extends('userpanel.layout.app')

@section('title')
    Tutor's Direct Call Payment | {{ $appname }}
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
                        <h3 class="m-0 fs-2 text-black fw-bolder">Your Plan</h3>
                        <p class="text-gray-500 fs-5 fw-semibold mt-2 mb-0">30 minutes</p>
                        <p class="text-gray-700 fs-5 fw-semibold">5$</p>

                        <div class="border rounded-4 border-dashed p-5 border-gray-300">
                            <div class="d-flex align-items-center gap-2">
                                <img src="/assets/media/svg/ShieldLockFill.svg" class="w-25px" alt="">
                                <p class="fw-semibold text-blue fs-6 m-0">Enjoy a secure, hassle-free checkout experience
                                    with just one click using Link</p>
                            </div>

                            <div class="row mt-3">
                                <div class="mb-5 col-lg-6 mt-4">
                                    <label class="mb-2 fw-semibold fs-6">Expiration</label>
                                    <div class="position-relative d-flex align-items-center">
                                        <input class="form-control pe-12" placeholder="1234 1234 1234 1234"
                                            name="card" />
                                        <i
                                            class="bi bi-credit-card-2-back-fill position-absolute me-20 end-0 fs-2 text-gray-500"></i>
                                        <i
                                            class="bi bi-credit-card-2-front-fill position-absolute me-12 end-0 fs-2 text-gray-500"></i>
                                        <i
                                            class="bi bi-credit-card-fill position-absolute me-4 end-0 fs-2 text-gray-500"></i>
                                    </div>
                                </div>
                                <div class="mb-5 col-lg-3 mt-4">
                                    <label class="mb-2 fw-semibold fs-6">Expiration</label>
                                    <div class="position-relative d-flex align-items-center">
                                        <input class="form-control pe-12" placeholder="MM/YY" name="expiration" />
                                        <i
                                            class="bi bi-calendar-date-fill position-absolute mx-4 end-0 fs-3 text-gray-500"></i>
                                    </div>
                                </div>
                                <div class="mb-5 col-lg-3 mt-4">
                                    <label class="mb-2 fw-semibold fs-6">CVC</label>
                                    <div class="position-relative d-flex align-items-center">
                                        <input class="form-control pe-12" placeholder="135" name="cvc" />
                                        <i
                                            class="bi bi-credit-card-2-front-fill position-absolute me-4 end-0 fs-2 text-gray-500"></i>
                                    </div>
                                </div>
                                <div class="mb-5 col-lg-12 mt-4">
                                    <label class="mb-2 fw-semibold fs-6">Country</label>
                                    <select name="country" aria-label="Select a duration" data-control="select2"
                                        data-placeholder="--- Select Country ---"
                                        class="form-select form-select-lg fw-semibold">
                                        <option value="">--- Select Country ---</option>
                                        <option value="AF">Pakistan</option>
                                        <option value="AX">US</option>
                                        <option value="AX">UK</option>
                                    </select>
                                </div>
                            </div>

                        </div>
                        <p class="text-gray-500 fs-5 fw-semibold mt-3 mb-0">By providing your card information, you
                            authorize {{ $appname }} Inc. to charge your card for future payments, in compliance with their terms and
                            conditions.</p>


                        <div class="d-flex justify-content-end mt-2">
                            <a href="/student/private-profile" class="btn btn-primary">Purchase</a>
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
