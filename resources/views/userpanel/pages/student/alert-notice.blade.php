@extends('userpanel.layout.app')

@section('title')
    TAlert Notice | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
@endsection


@section('content')
    <div class="main-container">
        <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">
        <img src="/assets/media/shape/sign-2.svg" class="sign-bg-2" alt="">

        <div class="container py-10">
            <div class="d-flex justify-content-between mb-7">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bold fs-3 mb-1">Alert</span>
                </h3>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer">
                        <div class="d-flex align-items-start align-items-md-center">
                            <div class="symbol symbol-30px me-5">
                                <img src="/assets/media/svg/notify.svg" class="align-self-center" alt="">
                            </div>
                            <div class="text-gray-900 fs-5 fw-semibold me-2">
                                <span>Private lesson with Jame, Nayab, Sunil</span>
                                <span class="fw-normal text-gray-500 d-block">Lesson( IELTS Speaking Part 1) will be
                                    starting at 12:30 AM - 1:00 AM </span>
                            </div>
                        </div>
                    </div>
                    <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer bg-light-blue">
                        <div class="d-flex align-items-start align-items-md-center">
                            <div class="symbol symbol-40px me-5">
                                <img src="/assets/media/svg/message-blue.svg" class="h-25px align-self-center"
                                    alt="">
                            </div>
                            <div class="text-blue fs-5 fw-semibold me-2">
                                <span>You have a new Message</span>
                                <span class="fw-normal text-gray-800 d-block">Hi, Sir i wanted to asked you something about
                                    ...</span>
                            </div>
                        </div>
                    </div>
                    <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer bg-light-warning">
                        <div class="d-flex align-items-start align-items-md-center">
                            <div class="symbol symbol-30px me-5">
                                <img src="/assets/media/svg/bell-warning.svg" class="align-self-center" alt="">
                            </div>
                            <div class="text-warning fs-5 fw-semibold me-2">
                                <span>Cancel IELTS Speaking Part 1 lesson </span>
                                <span class="fw-normal text-gray-800 d-block">Students cancel this lesson</span>
                            </div>
                        </div>
                    </div>
                    <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer bg-light-success">
                        <div class="d-flex align-items-start align-items-md-center">
                            <div class="symbol symbol-30px me-5">
                                <img src="/assets/media/svg/payment-success.svg" class="align-self-center"
                                    alt="">
                            </div>
                            <div class="text-success fs-5 fw-semibold me-2">
                                <span>Payment Received </span>
                                <span class="fw-normal text-gray-800 d-block">10% of the payment for IELTS Speaking Part 1
                                    lesson </span>
                            </div>
                        </div>
                    </div>
                    <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer bg-light-success">
                        <div class="d-flex align-items-start align-items-md-center">
                            <div class="symbol symbol-30px me-5">
                                <img src="/assets/media/svg/payment-success.svg" class="align-self-center"
                                    alt="">
                            </div>
                            <div class="text-success fs-5 fw-semibold me-2">
                                <span>Payment Received</span>
                                <span class="fw-normal text-gray-800 d-block">IELTS Speaking Part 1 lesson </span>
                            </div>
                        </div>
                    </div>
                    <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer bg-light-danger">
                        <div class="d-flex align-items-start align-items-md-center">
                            <div class="symbol symbol-30px me-5">
                                <img src="/assets/media/svg/connection-lost-danger.svg" class="align-self-center"
                                    alt="">
                            </div>
                            <div class="text-danger fs-5 fw-semibold me-2">
                                <span>Connection Lost</span>
                                <span class="fw-normal text-gray-800 d-block">Please Wait 10 mint</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer bg-light-danger">
                <div class="d-flex align-items-start align-items-md-center">
                    <div class="symbol symbol-30px me-5">
                        <img src="/assets/media/svg/block.svg" class="align-self-center" alt="">
                    </div>
                    <div class="text-danger fs-5 fw-semibold me-2">
                        <span>Regarding Lesson Cancellations and Punctuality</span>
                        <span class="fw-semibold text-gray-800 d-block fs-7">
                            If you are consistently 5+ minutes late on more than 3 occasions, you may be blocked from
                            students booking your lessons for a period of 3 days.
                            <i class="bi bi-info-circle-fill text-primary fs-5"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer bg-light-danger">
                <div class="d-flex align-items-start align-items-md-center">
                    <div class="symbol symbol-30px me-5">
                        <img src="/assets/media/svg/block.svg" class="align-self-center" alt="">
                    </div>
                    <div class="text-danger fs-5 fw-semibold me-2">
                        <span>Regarding Tutor Shift Cancellations</span>
                        <span class="fw-semibold text-gray-800 d-block fs-7 mx-8 ms-0">
                            If you are cancels their shift with less than 12 hours notice three or more times, they will be
                            temporarily blocked from scheduling themselves for a period of 3 days.
                            <i class="bi bi-info-circle-fill text-primary fs-5"></i>
                        </span>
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
