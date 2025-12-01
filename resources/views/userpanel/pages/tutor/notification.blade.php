@extends('userpanel.layout.app')

@section('title')
    Tutor's Notification | {{ $appname }}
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
                    <span class="card-label fw-bold fs-3 mb-1">All</span>
                    <span class="text-muted fw-semibold fs-3 mx-5 me-0">Unread (4)</span>
                </h3>
            </div>

            <div
                class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer flex-wrap flex-md-nowrap gap-lg-6 gap-3">
                <div class="d-flex justify-content-between align-items-start gap-4 flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-30px me-5">
                            <img src="/assets/media/avatars/300-11.jpg" class="align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-900 fs-5 fw-semibold me-2">
                            <span>Jhon Doe</span>
                            <span class="fw-lighter text-gray-800 d-block">Lorem Ipsum is simply dummy text of the printing
                                and typesetting industry.</span>
                        </div>
                    </div>
                    <div class="text-gray-600 fs-4 fw-semibold">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                </div>
            </div>
            <div
                class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer flex-wrap flex-md-nowrap gap-lg-6 gap-3">
                <div class="d-flex justify-content-between align-items-start gap-4 flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-30px me-5">
                            <img src="/assets/media/avatars/300-11.jpg" class="align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-900 fs-5 fw-semibold me-2">
                            <span>Nayab</span>
                            <span class="fw-lighter text-gray-800 d-block">Lorem Ipsum is simply dummy text of the printing
                                and typesetting industry.</span>
                        </div>
                    </div>
                    <div class="text-gray-600 fs-4 fw-semibold">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                </div>
            </div>
            <div
                class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer flex-wrap flex-md-nowrap gap-lg-6 gap-3">
                <div class="d-flex justify-content-between align-items-start gap-4 flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-30px me-5">
                            <img src="/assets/media/avatars/300-17.jpg" class="align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-900 fs-5 fw-semibold me-2">
                            <span>Bili</span>
                            <span class="fw-lighter text-gray-800 d-block">Lorem Ipsum is simply dummy text of the printing
                                and typesetting industry.</span>
                        </div>
                    </div>
                    <div class="text-gray-600 fs-4 fw-semibold">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                </div>
            </div>
            <div
                class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer flex-wrap flex-md-nowrap gap-lg-6 gap-3">
                <div class="d-flex justify-content-between align-items-start gap-4 flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-30px me-5">
                            <img src="/assets/media/svg/notify.svg" class="align-self-center" alt="">
                        </div>
                        <div class="text-gray-900 fs-5 fw-semibold me-2">
                            <span>Jame</span>
                            <span class="fw-lighter text-gray-800 d-block">Lesson( IELTS Speaking Part 1) will be starting
                                at 12:30 AM - 1:00 AM </span>
                        </div>
                    </div>
                    <div class="text-gray-600 fs-4 fw-semibold">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                </div>
            </div>
            <div
                class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer flex-wrap flex-md-nowrap gap-lg-6 gap-3">
                <div class="d-flex justify-content-between align-items-start gap-4 flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/svg/Urgent-mail.svg" class="h-25px align-self-center" alt="">
                        </div>
                        <div class="text-gray-900 fs-5 fw-semibold me-2">
                            <span>You have a new Message</span>
                            <span class="fw-lighter text-gray-800 d-block">Hi, Sir i wanted to asked you something about ...
                            </span>
                        </div>
                    </div>
                    <div class="text-gray-600 fs-4 fw-semibold">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                </div>
            </div>
            <div
                class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer flex-wrap flex-md-nowrap gap-lg-6 gap-3">
                <div class="d-flex justify-content-between align-items-start gap-4 flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-30px me-5">
                            <img src="/assets/media/svg/bell.svg" class="align-self-center" alt="">
                        </div>
                        <div class="text-gray-900 fs-5 fw-semibold me-2">
                            <span>Cancel IELTS Speaking Part 1 lesson </span>
                            <span class="fw-lighter text-gray-800 d-block">Students cancel this lesson</span>
                        </div>
                    </div>
                    <div class="text-gray-600 fs-4 fw-semibold">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                </div>
            </div>
            <div
                class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer flex-wrap flex-md-nowrap gap-lg-6 gap-3">
                <div class="d-flex justify-content-between align-items-start gap-4 flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-30px me-5">
                            <img src="/assets/media/svg/payment-notify.svg" class="align-self-center" alt="">
                        </div>
                        <div class="text-gray-900 fs-5 fw-semibold me-2">
                            <span>Payment Received </span>
                            <span class="fw-lighter text-gray-800 d-block">10% of the payment for IELTS Speaking Part 1
                                lesson </span>
                        </div>
                    </div>
                    <div class="text-gray-600 fs-4 fw-semibold">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                </div>
            </div>
            <div
                class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer flex-wrap flex-md-nowrap gap-lg-6 gap-3">
                <div class="d-flex justify-content-between align-items-start gap-4 flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-30px me-5">
                            <img src="/assets/media/svg/payment-notify.svg" class="align-self-center" alt="">
                        </div>
                        <div class="text-gray-900 fs-5 fw-semibold me-2">
                            <span>Payment Received</span>
                            <span class="fw-lighter text-gray-800 d-block">IELTS Speaking Part 1 lesson </span>
                        </div>
                    </div>
                    <div class="text-gray-600 fs-4 fw-semibold">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                </div>
            </div>
            <div
                class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer flex-wrap flex-md-nowrap gap-lg-6 gap-3">
                <div class="d-flex justify-content-between align-items-start gap-4 flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-30px me-5">
                            <img src="/assets/media/svg/connection-lost.svg" class="align-self-center" alt="">
                        </div>
                        <div class="text-gray-900 fs-5 fw-semibold me-2">
                            <span>Connection Lost</span>
                            <span class="fw-lighter text-gray-800 d-block">Please Wait 10 mint</span>
                        </div>
                    </div>
                    <div class="text-gray-600 fs-4 fw-semibold">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                </div>
            </div>

        </div>

    </div>
@endsection


@section('customjs')
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>
@endsection
