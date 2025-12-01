@extends('userpanel.layout.app')

@section('title')
    Video Calling | {{ $appname }}
@endsection

@section('customcss')
    <link rel="canonical" href="https://preview.keenthemes.com/metronic8" />
    <link rel="shortcut icon" href="/assets/media/logos/favicon.ico" />
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />

    <style>
        #kt_app_header,
        .tutor_links,
        .footer {
            display: none !important;
        }
    </style>
@endsection


@section('content')
    <div class="bg-white">

        <div class="call-body bg-gray-800">
            <!-- /* ********************** calling ********************** */ -->
            <div class="calling">
                <div class="d-flex flex-column align-items-center justify-content-center">
                    <div class="position-relative h-200px w-100">
                        <img src="/assets/media/avatars/300-3.jpg" class="tutor" alt="">
                        <img src="/assets/media/avatars/300-24.jpg" class="student" alt="">
                    </div>
                    <h1 class="text-white">Checking network Connection... </h1>
                </div>
            </div>

            <!-- ======================== -->
            <!-- for seening this feature remove d-none class and add d-none class in above features   -->
            <!-- ======================== -->
            <!-- /* ********************** call Start ********************** */ -->
            <div class="call-start d-none">
                <img src="/assets/media/videocall/student.jpg" class="student" alt="">
                <div class="name-tag">Anna</div>
                <div class="tutor">
                    <div class="name-tag">You</div>
                    <img src="/assets/media/videocall/tutor.jpg" class="student" alt="">
                </div>
                <div class="d-flex user-call-feature">
                    <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                            class="bi bi-person-badge-fill fs-2"></i></button>
                    <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                            class="bi bi-slash-circle-fill fs-2"></i></button>
                    <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><img
                            src="/assets/media/videocall/call-list.svg" alt=""></button>
                </div>
            </div>






            <!-- ======================== -->
            <!-- if you want to see an other features so replace class d-none to d-flex
                                    note: at a time you can see single features   -->
            <!-- ======================== -->

            <!-- /* ********************** Connection Lost ********************** */ -->
            <div class="call-start connection-lost-wrapper d-none justify-content-center align-items-center">
                <div class="connection-lost">
                    <div class="h-100 w-100 d-flex flex-column justify-content-center align-items-center">
                        <div class="w-150px h-150px rounded-pill shadow position-relative overflow-hidden">
                            <img src="/assets/media/videocall/student.jpg" class="student" alt="">
                        </div>
                        <div class="fw-bold fs-3 text-white mt-2">You</div>
                    </div>
                    <div class="overlay">
                        <img src="/assets/media/videocall/connection-lost.svg" class="" alt="">
                        <h5 class="text-white">
                            <b>Connection Lost</b>
                            there was a problem
                            with network
                        </h5>
                    </div>
                </div>
                <div class="tutor">
                    <div class="name-tag">You</div>
                    <img src="/assets/media/videocall/tutor.jpg" class="student" alt="">
                </div>
            </div>
            <!-- /* ********************** Connection Lost Again Call ********************** */ -->
            <div class="call-start connection-lost-wrapper d-none justify-content-center align-items-center">
                <div
                    class="end-0 fs-6 position-absolute px-3 py-2 text-gray-800 top-0 w-100 w-lg-500px z-index-3 bg-white m-4 rounded-1">
                    Please wait for 10 minutes. if student does not arrive, your payment will be paid for this amount of
                    time.
                </div>
                <div class="connection-lost">
                    <div class="h-100 w-100 d-flex flex-column justify-content-center align-items-center">
                        <div class="w-150px h-150px rounded-pill shadow position-relative overflow-hidden">
                            <img src="/assets/media/videocall/student.jpg" class="student" alt="">
                        </div>
                        <div class="fw-bold fs-3 text-white mt-2">Calling Anna...</div>
                    </div>
                </div>
                <div class="tutor">
                    <div class="name-tag">You</div>
                    <img src="/assets/media/videocall/tutor.jpg" class="student" alt="">
                </div>
            </div>
            <!-- /* ********************** Multiple Caller ********************** */ -->
            <div
                class="multiple-caller position-relative w-100 overflow-hidden container-fluid d-none h-100 justify-content-centera align-items-center">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-sm-6 my-3 ">
                        <div class="h-md-300px h-200px w-100 rounded-4 position-relative overflow-hidden">
                            <div class="name-tag">Anna</div>
                            <img src="/assets/media/videocall/student.jpg" class="image-fit" alt="">
                            <div class="d-flex user-call-feature z-index-1">
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-person-badge-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-slash-circle-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><img
                                        src="/assets/media/videocall/call-list.svg" alt=""></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 my-3 ">
                        <div class="h-md-300px h-200px w-100 rounded-4 position-relative overflow-hidden">
                            <div class="name-tag">Nayab</div>
                            <img src="/assets/media/avatars/300-1.jpg" class="image-fit" alt="">
                            <div class="d-flex user-call-feature z-index-1">
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-person-badge-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-slash-circle-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><img
                                        src="/assets/media/videocall/call-list.svg" alt=""></button>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6 my-3 ">
                        <div class="h-md-300px h-200px w-100 rounded-4 position-relative overflow-hidden">
                            <div class="name-tag">You</div>
                            <img src="/assets/media/videocall/tutor.jpg" class="image-fit" alt="">

                        </div>
                    </div>
                </div>
                <div class="calling-parti">
                    <div class="bg-gray-200 py-2 px-3 rounded-2 mb-2">
                        <div class="d-flex align-items-center gap-3">
                            <img src="/assets/media/avatars/300-13.jpg"
                                class="h-40px w-40px rounded-pill border border-primary" alt="">
                            <p class="text-gray-900 fs-4 m-0 fw-semibold">Jack unavailable</p>
                        </div>
                    </div>
                    <div class="bg-gray-200 py-2 px-3 rounded-2">
                        <div class="d-flex align-items-center gap-3">
                            <img src="/assets/media/avatars/300-24.jpg"
                                class="h-40px w-40px rounded-pill border border-primary" alt="">
                            <p class="text-gray-900 fs-4 m-0 fw-semibold">Calling Sophia...</p>
                        </div>
                    </div>

                </div>
            </div>
            <!-- /* ********************** Sharing Screen ********************** */ -->
            <div class="multiple-caller position-relative w-100 overflow-hidden d-none h-100 flex-column flex-md-row">
                <div class="position-absolute gap-2 d-flex top-0 left-0 z-index-3 align-items-center mt-3 ms-10">
                    <img src="/assets/media/videocall/RecordCircle-start.svg" alt="">
                    <p class="text-gray-700 fs-5 m-0">00:01:54</p>

                </div>
                <div class="flex-grow-1 bg-white h-100 scroll-y">
                    <img src="/assets/media/videocall/screen.jpg" class="img-fluid" alt="">
                </div>
                <div
                    class="d-flex flex-md-column flex-wrap gap-3 h-auto px-5 py-5 w-lg-200px w-md-350px justify-content-center justify-content-md-start">
                    <div
                        class="h-125px w-md-100 w-sm-200px w-125px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                        <div class="name-tag">Anna</div>
                        <img src="/assets/media/videocall/student.jpg" class="image-fit" alt="">
                        <div class="d-flex user-call-feature z-index-1 bottom-0 mb-2">
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                    class="bi bi-person-badge-fill fs-2"></i></button>
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                    class="bi bi-slash-circle-fill fs-2"></i></button>
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><img
                                    src="/assets/media/videocall/call-list.svg" alt=""></button>
                        </div>
                    </div>
                    <div
                        class="h-125px w-md-100 w-sm-200px w-125px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                        <div class="name-tag">Nayab</div>
                        <img src="/assets/media/avatars/300-1.jpg" class="image-fit" alt="">
                        <div class="d-flex user-call-feature z-index-1 bottom-0 mb-2">
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                    class="bi bi-person-badge-fill fs-2"></i></button>
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                    class="bi bi-slash-circle-fill fs-2"></i></button>
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><img
                                    src="/assets/media/videocall/call-list.svg" alt=""></button>
                        </div>
                    </div>
                    <div
                        class="h-125px w-md-100 w-sm-200px w-125px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                        <div class="name-tag">You</div>
                        <img src="/assets/media/videocall/tutor.jpg" class="image-fit" alt="">

                    </div>
                </div>
            </div>
            <!-- /* ********************** Chat ********************** */ -->
            <div class="multiple-caller position-relative w-100 overflow-hidden d-none h-100 ">
                <div class="flex-grow-1" style="width: calc(100% - 350px); ">
                    <div class="h-sm-150px h-auto w-100 d-flex gap-3 py-5 px-md-10 px-4 flex-wrap flex-sm-nowrap">
                        <div
                            class="h-sm-100 h-125px w-sm-150px w-125px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                            <div class="name-tag">Anna</div>
                            <img src="/assets/media/videocall/student.jpg" class="image-fit" alt="">
                            <div class="d-flex user-call-feature z-index-1 bottom-0 mb-2">
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-person-badge-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-slash-circle-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><img
                                        src="/assets/media/videocall/call-list.svg" alt=""></button>
                            </div>
                        </div>
                        <div
                            class="h-sm-100 h-125px w-sm-150px w-125px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                            <div class="name-tag">Nayab</div>
                            <img src="/assets/media/avatars/300-1.jpg" class="image-fit" alt="">
                            <div class="d-flex user-call-feature z-index-1 bottom-0 mb-2">
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-person-badge-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-slash-circle-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><img
                                        src="/assets/media/videocall/call-list.svg" alt=""></button>
                            </div>
                        </div>
                        <div
                            class="h-sm-100 h-125px w-sm-150px w-125px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                            <div class="name-tag">You</div>
                            <img src="/assets/media/videocall/tutor.jpg" class="image-fit" alt="">

                        </div>
                    </div>
                    <div class="position-relative">
                        <div class="position-absolute gap-2 d-flex top-0 left-0 z-index-3 align-items-center mt-3 ms-10">
                            <img src="/assets/media/videocall/RecordCircle-start.svg" alt="">
                            <p class="text-gray-700 fs-5 m-0">00:01:54</p>
                        </div>
                        <div class="bg-white scroll-y" style="height: calc(100vh - 237px);">
                            <img src="/assets/media/videocall/screen.jpg" class="img-fluid" alt="">
                        </div>
                    </div>
                </div>
                <div class="w-350px bg-gray-700 h-100 px-5 d-md-block d-none">
                    <div class="scroll-y py-5 me-n5 pe-5 h-100" data-kt-element="messages" data-kt-scroll="true"
                        data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                        data-kt-scroll-dependencies="#kt_header, #kt_toolbar, #kt_footer, #kt_chat_messenger_header, #kt_chat_messenger_footer"
                        data-kt-scroll-wrappers="#kt_content, #kt_chat_messenger_body" data-kt-scroll-offset="5px">
                        <!--begin::Message(in)-->
                        <div class="d-flex justify-content-start mb-10">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-start">
                                <!--begin::User-->
                                <div class="d-flex align-items-center mb-2">
                                    <!--begin::Avatar-->
                                    <div class="symbol symbol-35px symbol-circle">
                                        <img alt="Pic" src="/assets/media/avatars/300-25.jpg" />
                                    </div>
                                    <!--end::Avatar-->
                                    <!--begin::Details-->
                                    <div class="ms-3">
                                        <a href="#" class="fs-5 fw-bold text-white text-hover-primary me-1">Brian
                                            Cox</a>
                                        <span class="text-gray-300 fs-7 mb-1">2 mins</span>
                                    </div>
                                    <!--end::Details-->
                                </div>
                                <!--end::User-->
                                <!--begin::Text-->
                                <div class="p-5 rounded bg-white position-relative text-dark fw-semibold mw-lg-300px text-start"
                                    data-kt-element="message-text">How likely are you to recommend our company to your
                                    friends and family ?</div>
                                <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(in)-->
                        <!--begin::Message(out)-->
                        <div class="d-flex justify-content-end mb-10">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-end">
                                <!--begin::User-->
                                <div class="d-flex align-items-center mb-2">
                                    <!--begin::Details-->
                                    <div class="me-3">
                                        <span class="text-gray-300 fs-7 mb-1">5 mins</span>
                                        <a href="#" class="fs-5 fw-bold text-white text-hover-primary ms-1">You</a>
                                    </div>
                                    <!--end::Details-->
                                    <!--begin::Avatar-->
                                    <div class="symbol symbol-35px symbol-circle">
                                        <img alt="Pic" src="/assets/media/avatars/300-1.jpg" />
                                    </div>
                                    <!--end::Avatar-->
                                </div>
                                <!--end::User-->
                                <!--begin::Text-->
                                <div class="p-5 rounded bg-gray-800 position-relative text-white fw-semibold mw-lg-300px text-end"
                                    data-kt-element="message-text">Hey there, we’re just writing to let you know that
                                    you’ve been subscribed to a repository on GitHub.</div>
                                <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(out)-->
                        <!--begin::Message(in)-->
                        <div class="d-flex justify-content-start mb-10">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-start">
                                <!--begin::User-->
                                <div class="d-flex align-items-center mb-2">
                                    <!--begin::Avatar-->
                                    <div class="symbol symbol-35px symbol-circle">
                                        <img alt="Pic" src="/assets/media/avatars/300-25.jpg" />
                                    </div>
                                    <!--end::Avatar-->
                                </div>
                                <!--end::User-->
                                <!--begin::Text-->
                                <div class="p-5 rounded bg-white position-relative text-dark fw-semibold mw-lg-300px text-start"
                                    data-kt-element="message-text">Ok, Understood!</div>
                                <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(in)-->
                        <!--begin::Message(out)-->
                        <div class="d-flex justify-content-end mb-10">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-end">
                                <!--begin::User-->
                                <div class="d-flex align-items-center mb-2">
                                    <!--begin::Details-->
                                    <div class="me-3">
                                        <span class="text-gray-300 fs-7 mb-1">2 Hours</span>
                                        <a href="#" class="fs-5 fw-bold text-white text-hover-primary ms-1">You</a>
                                    </div>
                                    <!--end::Details-->
                                    <!--begin::Avatar-->
                                    <div class="symbol symbol-35px symbol-circle">
                                        <img alt="Pic" src="/assets/media/avatars/300-1.jpg" />
                                    </div>
                                    <!--end::Avatar-->
                                </div>
                                <!--end::User-->
                                <!--begin::Text-->
                                <div class="p-5 rounded bg-gray-800 position-relative text-white fw-semibold mw-lg-300px text-end"
                                    data-kt-element="message-text">You’ll receive notifications for all issues, pull
                                    requests!</div>
                                <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(out)-->
                        <!--begin::Message(in)-->
                        <div class="d-flex justify-content-start mb-10">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-start">
                                <!--begin::User-->
                                <div class="d-flex align-items-center mb-2">
                                    <!--begin::Avatar-->
                                    <div class="symbol symbol-35px symbol-circle">
                                        <img alt="Pic" src="/assets/media/avatars/300-25.jpg" />
                                    </div>
                                    <!--end::Avatar-->
                                    <!--begin::Details-->
                                    <div class="ms-3">
                                        <a href="#" class="fs-5 fw-bold text-white text-hover-primary me-1">Brian
                                            Cox</a>
                                        <span class="text-gray-300 fs-7 mb-1">3 Hours</span>
                                    </div>
                                    <!--end::Details-->
                                </div>
                                <!--end::User-->
                                <!--begin::Text-->
                                <div class="p-5 rounded bg-white position-relative text-dark fw-semibold mw-lg-300px text-start"
                                    data-kt-element="message-text">You can unwatch this repository immediately by
                                    clicking
                                    here:
                                    <a href="https://keenthemes.com">Keenthemes.com</a>
                                </div>
                                <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(in)-->
                        <!--begin::Message(out)-->
                        <div class="d-flex justify-content-end mb-10">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-end">
                                <!--begin::User-->
                                <div class="d-flex align-items-center mb-2">
                                    <!--begin::Details-->
                                    <div class="me-3">
                                        <span class="text-gray-300 fs-7 mb-1">4 Hours</span>
                                        <a href="#" class="fs-5 fw-bold text-white text-hover-primary ms-1">You</a>
                                    </div>
                                    <!--end::Details-->
                                    <!--begin::Avatar-->
                                    <div class="symbol symbol-35px symbol-circle">
                                        <img alt="Pic" src="/assets/media/avatars/300-1.jpg" />
                                    </div>
                                    <!--end::Avatar-->
                                </div>
                                <!--end::User-->
                                <!--begin::Text-->
                                <div class="p-5 rounded bg-gray-800 position-relative text-white fw-semibold mw-lg-300px text-end"
                                    data-kt-element="message-text">Most purchased Business courses during this sale!
                                </div>
                                <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(out)-->
                        <!--begin::Message(in)-->
                        <div class="d-flex justify-content-start mb-10">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-start">
                                <!--begin::User-->
                                <div class="d-flex align-items-center mb-2">
                                    <!--begin::Avatar-->
                                    <div class="symbol symbol-35px symbol-circle">
                                        <img alt="Pic" src="/assets/media/avatars/300-25.jpg" />
                                    </div>
                                    <!--end::Avatar-->
                                    <!--begin::Details-->
                                    <div class="ms-3">
                                        <a href="#" class="fs-5 fw-bold text-white text-hover-primary me-1">Brian
                                            Cox</a>
                                        <span class="text-gray-300 fs-7 mb-1">5 Hours</span>
                                    </div>
                                    <!--end::Details-->
                                </div>
                                <!--end::User-->
                                <!--begin::Text-->
                                <div class="p-5 rounded bg-white position-relative text-dark fw-semibold mw-lg-300px text-start"
                                    data-kt-element="message-text">Company BBQ to celebrate the last quater
                                    achievements
                                    and goals. Food and drinks provided</div>
                                <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(in)-->
                        <!--begin::Message(template for out)-->
                        <div class="d-flex justify-content-end mb-10 d-none" data-kt-element="template-out">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-end">
                                <!--begin::User-->
                                <div class="d-flex align-items-center mb-2">
                                    <!--begin::Details-->
                                    <div class="me-3">
                                        <span class="text-gray-300 fs-7 mb-1">Just now</span>
                                        <a href="#" class="fs-5 fw-bold text-white text-hover-primary ms-1">You</a>
                                    </div>
                                    <!--end::Details-->
                                    <!--begin::Avatar-->
                                    <div class="symbol symbol-35px symbol-circle">
                                        <img alt="Pic" src="/assets/media/avatars/300-1.jpg" />
                                    </div>
                                    <!--end::Avatar-->
                                </div>
                                <!--end::User-->
                                <!--begin::Text-->
                                <div class="p-5 rounded bg-gray-800 position-relative text-white fw-semibold mw-lg-300px text-end"
                                    data-kt-element="message-text"></div>
                                <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(template for out)-->
                        <!--begin::Message(template for in)-->
                        <div class="d-flex justify-content-start mb-10 d-none" data-kt-element="template-in">
                            <!--begin::Wrapper-->
                            <div class="d-flex flex-column align-items-start">
                                <!--begin::User-->
                                <div class="d-flex align-items-center mb-2">
                                    <!--begin::Avatar-->
                                    <div class="symbol symbol-35px symbol-circle">
                                        <img alt="Pic" src="/assets/media/avatars/300-25.jpg" />
                                    </div>
                                    <!--end::Avatar-->
                                    <!--begin::Details-->
                                    <div class="ms-3">
                                        <a href="#" class="fs-5 fw-bold text-white text-hover-primary me-1">Brian
                                            Cox</a>
                                        <span class="text-gray-300 fs-7 mb-1">Just now</span>
                                    </div>
                                    <!--end::Details-->
                                </div>
                                <!--end::User-->
                                <!--begin::Text-->
                                <div class="p-5 rounded bg-white position-relative text-dark fw-semibold mw-lg-300px text-start"
                                    data-kt-element="message-text">Right before vacation season we have the next Big
                                    Deal
                                    for you.</div>
                                <!--end::Text-->
                            </div>
                            <!--end::Wrapper-->
                        </div>
                        <!--end::Message(template for in)-->
                    </div>
                </div>
            </div>
            <!-- /* ********************** Voice automated messaging service ********************** */ -->
            <div class="multiple-caller position-relative w-100 overflow-hidden d-none h-100 ">
                <div class="flex-grow-1" style="width: calc(100% - 350px);">
                    <div class="h-sm-150px h-auto w-100 d-flex gap-3 py-5 px-md-10 px-4 flex-wrap flex-sm-nowrap">
                        <div
                            class="h-sm-100 h-125px w-sm-150px w-125px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                            <div class="name-tag">Anna</div>
                            <img src="/assets/media/videocall/student.jpg" class="image-fit" alt="">
                            <div class="d-flex user-call-feature z-index-1 bottom-0 mb-2">
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-person-badge-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-slash-circle-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><img
                                        src="/assets/media/videocall/call-list.svg" alt=""></button>
                            </div>
                        </div>
                        <div
                            class="h-sm-100 h-125px w-sm-150px w-125px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                            <div class="name-tag">Nayab</div>
                            <img src="/assets/media/avatars/300-1.jpg" class="image-fit" alt="">
                            <div class="d-flex user-call-feature z-index-1 bottom-0 mb-2">
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-person-badge-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-slash-circle-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><img
                                        src="/assets/media/videocall/call-list.svg" alt=""></button>
                            </div>
                        </div>
                        <div
                            class="h-sm-100 h-125px w-sm-150px w-125px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                            <div class="name-tag">You</div>
                            <img src="/assets/media/videocall/tutor.jpg" class="image-fit" alt="">

                        </div>
                    </div>
                    <div class="position-relative">
                        <div class="position-absolute gap-2 d-flex top-0 left-0 z-index-3 align-items-center mt-3 ms-10">
                            <img src="/assets/media/videocall/RecordCircle-start.svg" alt="">
                            <p class="text-gray-700 fs-5 m-0">00:01:54</p>
                        </div>
                        <div class="bg-white scroll-y" style="height: calc(100vh - 237px);">
                            <img src="/assets/media/videocall/screen.jpg" class="img-fluid" alt="">
                        </div>
                    </div>
                </div>
                <div class="w-350px bg-gray-700 h-100 d-none d-md-block">
                    <div class="px-5" style="height: calc(100% - 50px);" id="kt_chat_messenger_body">
                        <div class="scroll-y py-5 me-n5 pe-5 h-100" data-kt-element="messages" data-kt-scroll="true"
                            data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                            data-kt-scroll-dependencies="#kt_header, #kt_toolbar, #kt_footer, #kt_chat_messenger_header, #kt_chat_messenger_footer"
                            data-kt-scroll-wrappers="#kt_content, #kt_chat_messenger_body" data-kt-scroll-offset="5px">
                            <div class="d-flex justify-content-start mb-3">
                                <div class="d-flex gap-2 align-items-start">
                                    <!--begin::User-->
                                    <div class="d-flex align-items-center mb-2">
                                        <!--begin::Avatar-->
                                        <div class="symbol symbol-35px symbol-circle">
                                            <img alt="Pic" src="/assets/media/avatars/300-25.jpg" />
                                        </div>
                                        <!--end::Avatar-->
                                    </div>
                                    <!--end::User-->
                                    <!--begin::Text-->
                                    <div class="p-3 rounded bg-white position-relative text-dark fw-semibold mw-lg-275px text-start"
                                        data-kt-element="message-text">
                                        Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                                    </div>
                                    <!--end::Text-->
                                </div>
                            </div>
                            <div class="d-flex justify-content-end mb-3">
                                <div class="d-flex gap-2 align-items-start">
                                    <!--begin::Text-->
                                    <div class="p-3 rounded bg-gray-800 position-relative text-white fw-semibold mw-lg-275px text-end"
                                        data-kt-element="message-text">
                                        Thank You
                                    </div>
                                    <!--end::Text-->
                                    <!--begin::User-->
                                    <div class="d-flex align-items-center mb-2">
                                        <!--begin::Avatar-->
                                        <div class="symbol symbol-35px symbol-circle">
                                            <img alt="Pic" src="/assets/media/avatars/300-1.jpg" />
                                        </div>
                                        <!--end::Avatar-->
                                    </div>
                                    <!--end::User-->

                                </div>
                            </div>
                            <div class="d-flex justify-content-end mb-3">
                                <div class="d-flex gap-2 align-items-start">
                                    <!--begin::Text-->
                                    <div class="p-3 rounded bg-gray-800 position-relative text-white fw-semibold mw-lg-275px text-end"
                                        data-kt-element="message-text">
                                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                                        Ipsum has been
                                    </div>
                                    <!--end::Text-->
                                    <!--begin::User-->
                                    <div class="d-flex align-items-center mb-2">
                                        <!--begin::Avatar-->
                                        <div class="symbol symbol-35px symbol-circle">
                                            <img alt="Pic" src="/assets/media/avatars/300-1.jpg" />
                                        </div>
                                        <!--end::Avatar-->
                                    </div>
                                    <!--end::User-->

                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <!-- /* **********************  Translate ********************** */ -->
            <div class="multiple-caller position-relative w-100 overflow-hidden d-none h-100 ">
                <div class="flex-grow-1 d-none d-md-block" style="width: calc(100% - 350px);">
                    <div class="h-150px w-100 d-flex gap-3 py-5 px-10">
                        <div class="h-100 w-150px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                            <div class="name-tag">Anna</div>
                            <img src="/assets/media/videocall/student.jpg" class="image-fit" alt="">
                            <div class="d-flex user-call-feature z-index-1 bottom-0 mb-2">
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-person-badge-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-slash-circle-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><img
                                        src="/assets/media/videocall/call-list.svg" alt=""></button>
                            </div>
                        </div>
                        <div class="h-100 w-150px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                            <div class="name-tag">Nayab</div>
                            <img src="/assets/media/avatars/300-1.jpg" class="image-fit" alt="">
                            <div class="d-flex user-call-feature z-index-1 bottom-0 mb-2">
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-person-badge-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                        class="bi bi-slash-circle-fill fs-2"></i></button>
                                <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><img
                                        src="/assets/media/videocall/call-list.svg" alt=""></button>
                            </div>
                        </div>
                        <div class="h-100 w-150px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                            <div class="name-tag">You</div>
                            <img src="/assets/media/videocall/tutor.jpg" class="image-fit" alt="">

                        </div>
                    </div>
                    <div class="position-relative">
                        <div class="position-absolute gap-2 d-flex top-0 left-0 z-index-3 align-items-center mt-3 ms-10">
                            <img src="/assets/media/videocall/RecordCircle-start.svg" alt="">
                            <p class="text-gray-700 fs-5 m-0">00:01:54</p>
                        </div>
                        <div class="bg-white scroll-y" style="height: calc(100vh - 237px);">
                            <img src="/assets/media/videocall/screen.jpg" alt="">
                        </div>
                    </div>
                </div>
                <div class="w-md-350px w-100 bg-gray-700 h-100">
                    <div class="px-5" style="height: calc(100% - 50px);" id="kt_chat_messenger_body">
                        <div class="scroll-y py-5 me-n5 pe-5 h-100" data-kt-element="messages" data-kt-scroll="true"
                            data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                            data-kt-scroll-dependencies="#kt_header, #kt_toolbar, #kt_footer, #kt_chat_messenger_header, #kt_chat_messenger_footer"
                            data-kt-scroll-wrappers="#kt_content, #kt_chat_messenger_body" data-kt-scroll-offset="5px">
                            <div class="d-flex justify-content-start mb-3">
                                <div class="d-flex gap-2 align-items-start">
                                    <!--begin::User-->
                                    <div class="d-flex align-items-center mb-2">
                                        <!--begin::Avatar-->
                                        <div class="symbol symbol-35px symbol-circle">
                                            <img alt="Pic" src="/assets/media/avatars/300-25.jpg" />
                                        </div>
                                        <!--end::Avatar-->
                                    </div>
                                    <!--end::User-->
                                    <!--begin::Text-->
                                    <div class="p-3 rounded bg-white position-relative text-dark fw-semibold mw-lg-275px text-start"
                                        data-kt-element="message-text">
                                        Lorem Ipsum is simply dummy text of the <mark>printing</mark> and typesetting
                                        industry.
                                    </div>
                                    <!--end::Text-->
                                </div>
                            </div>
                            <div class="d-flex justify-content-end mb-3">
                                <div class="d-flex gap-2 align-items-start">
                                    <!--begin::Text-->
                                    <div class="p-3 rounded bg-gray-800 position-relative text-white fw-semibold mw-lg-275px text-end"
                                        data-kt-element="message-text">
                                        Thank You
                                    </div>
                                    <!--end::Text-->
                                    <!--begin::User-->
                                    <div class="d-flex align-items-center mb-2">
                                        <!--begin::Avatar-->
                                        <div class="symbol symbol-35px symbol-circle">
                                            <img alt="Pic" src="/assets/media/avatars/300-1.jpg" />
                                        </div>
                                        <!--end::Avatar-->
                                    </div>
                                    <!--end::User-->

                                </div>
                            </div>
                            <div class="d-flex justify-content-end mb-3">
                                <div class="d-flex gap-2 align-items-start">
                                    <!--begin::Text-->
                                    <div class="p-3 rounded bg-gray-800 position-relative text-white fw-semibold mw-lg-275px text-end"
                                        data-kt-element="message-text">
                                        Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem
                                        Ipsum has been
                                    </div>
                                    <!--end::Text-->
                                    <!--begin::User-->
                                    <div class="d-flex align-items-center mb-2">
                                        <!--begin::Avatar-->
                                        <div class="symbol symbol-35px symbol-circle">
                                            <img alt="Pic" src="/assets/media/avatars/300-1.jpg" />
                                        </div>
                                        <!--end::Avatar-->
                                    </div>
                                    <!--end::User-->

                                </div>
                            </div>

                        </div>
                    </div>
                    <!--begin::Footer-->
                    <div class="m-0 d-flex justify-content-center">
                        <!--begin::Toggle-->
                        <button class="btn btn-flex btn-link rotate" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-start" data-kt-menu-offset="0px, 0px">
                            <img data-kt-element="current-lang-flag" class="w-25px h-25px rounded-circle me-3"
                                src="/assets/media/flags/united-states.svg" alt="" />
                            <span data-kt-element="current-lang-name" class="me-2 text-white">English</span>
                            <!--begin::Svg Icon | path: icons/duotune/arrows/arr072.svg-->
                            <span class="svg-icon svg-icon-3 svg-icon-muted rotate-180 m-0">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z"
                                        fill="currentColor" />
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                        </button>
                        <!--end::Toggle-->
                        <!--begin::Menu-->
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px py-4"
                            data-kt-menu="true" id="kt_auth_lang_menu">
                            <!--begin::Menu item-->
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link d-flex px-5" data-kt-lang="English">
                                    <span class="symbol symbol-20px me-4">
                                        <img data-kt-element="lang-flag" class="rounded-1"
                                            src="/assets/media/flags/united-states.svg" alt="" />
                                    </span>
                                    <span data-kt-element="lang-name">English</span>
                                </a>
                            </div>
                            <!--end::Menu item-->
                            <!--begin::Menu item-->
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link d-flex px-5" data-kt-lang="Spanish">
                                    <span class="symbol symbol-20px me-4">
                                        <img data-kt-element="lang-flag" class="rounded-1"
                                            src="/assets/media/flags/spain.svg" alt="" />
                                    </span>
                                    <span data-kt-element="lang-name">Spanish</span>
                                </a>
                            </div>
                            <!--end::Menu item-->
                            <!--begin::Menu item-->
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link d-flex px-5" data-kt-lang="German">
                                    <span class="symbol symbol-20px me-4">
                                        <img data-kt-element="lang-flag" class="rounded-1"
                                            src="/assets/media/flags/germany.svg" alt="" />
                                    </span>
                                    <span data-kt-element="lang-name">German</span>
                                </a>
                            </div>
                            <!--end::Menu item-->
                            <!--begin::Menu item-->
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link d-flex px-5" data-kt-lang="Japanese">
                                    <span class="symbol symbol-20px me-4">
                                        <img data-kt-element="lang-flag" class="rounded-1"
                                            src="/assets/media/flags/japan.svg" alt="" />
                                    </span>
                                    <span data-kt-element="lang-name">Japanese</span>
                                </a>
                            </div>
                            <!--end::Menu item-->
                            <!--begin::Menu item-->
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link d-flex px-5" data-kt-lang="French">
                                    <span class="symbol symbol-20px me-4">
                                        <img data-kt-element="lang-flag" class="rounded-1"
                                            src="/assets/media/flags/france.svg" alt="" />
                                    </span>
                                    <span data-kt-element="lang-name">French</span>
                                </a>
                            </div>
                            <!--end::Menu item-->
                        </div>
                        <!--end::Menu-->
                    </div>
                    <!--end::Footer-->
                </div>
            </div>
            <!-- /* ********************** Sharing Screen ********************** */ -->
            <div class="multiple-caller position-relative w-100 overflow-hidden d-none h-100 flex-column flex-md-row">
                <div class="position-absolute gap-2 d-flex top-0 left-0 z-index-3 align-items-center mt-3 ms-10">
                    <img src="/assets/media/videocall/RecordCircle-start.svg" alt="">
                    <p class="text-gray-200 fs-5 m-0">00:01:54</p>

                </div>
                <div class="flex-grow-1 bg-gray-700 h-100 py-3">
                    <img src="/assets/media/videocall/board.jpg" class="w-75 m-lg-10 rounded-2" alt="">
                </div>
                <div
                    class="d-flex flex-md-column flex-wrap gap-3 h-auto px-5 py-5 w-lg-200px w-md-350px justify-content-center justify-content-md-start">
                    <div
                        class="h-125px w-md-100 w-sm-200px w-125px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                        <div class="name-tag">Anna</div>
                        <img src="/assets/media/videocall/student.jpg" class="image-fit" alt="">
                        <div class="d-flex user-call-feature z-index-1 bottom-0 mb-2">
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                    class="bi bi-person-badge-fill fs-2"></i></button>
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                    class="bi bi-slash-circle-fill fs-2"></i></button>
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><img
                                    src="/assets/media/videocall/call-list.svg" alt=""></button>
                        </div>
                    </div>
                    <div
                        class="h-125px w-md-100 w-sm-200px w-125px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                        <div class="name-tag">Nayab</div>
                        <img src="/assets/media/avatars/300-1.jpg" class="image-fit" alt="">
                        <div class="d-flex user-call-feature z-index-1 bottom-0 mb-2">
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                    class="bi bi-person-badge-fill fs-2"></i></button>
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                    class="bi bi-slash-circle-fill fs-2"></i></button>
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><img
                                    src="/assets/media/videocall/call-list.svg" alt=""></button>
                        </div>
                    </div>
                    <div
                        class="h-125px w-md-100 w-sm-200px w-125px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                        <div class="name-tag">You</div>
                        <img src="/assets/media/videocall/tutor.jpg" class="image-fit" alt="">

                    </div>
                </div>
            </div>
            <!-- /* ********************** Scheduled Lesson ********************** */ -->
            <div class="multiple-caller position-relative w-100 overflow-hidden d-none h-100 ">
                <div class="position-absolute gap-2 d-flex top-0 left-0 z-index-3 align-items-center mt-3 ms-10">
                    <img src="/assets/media/videocall/RecordCircle-start.svg" alt="">
                    <p class="text-gray-200 fs-5 m-0">00:01:54</p>

                </div>
                <div class="flex-grow-1 bg-gray-700 container-fluid h-100 scroll-y py-10 pt-15">
                    <div class="row">
                        <div class="col-lg-10 offset-lg-1">
                            <div class="card p-md-10 p-6">
                                <h3 class="m-0 fs-2 text-black fw-bolder">Connect with a skilled tutor</h3>

                                <h4 class="m-0 fs-4 text-black fw-bolder mt-7">Date</h4>
                                <div class="row mt-3">
                                    <div class="mb-5 col-lg-6">
                                        <label class="mb-2 fw-semibold fs-6">Date</label>
                                        <div class="position-relative d-flex align-items-center">
                                            <input class="form-control pe-12" placeholder="MM/DD/YYYY"
                                                name="details_activation_date" />
                                            <i
                                                class="bi bi-calendar-date-fill position-absolute mx-4 end-0 fs-3 text-gray-500"></i>
                                        </div>
                                    </div>
                                    <div class="mb-5 col-lg-6">
                                        <label class="mb-2 fw-semibold fs-6">Duration</label>
                                        <select name="country" aria-label="Select a duration" data-control="select2"
                                            data-placeholder="--- Select Minutes ---"
                                            class="form-select form-select-lg fw-semibold">
                                            <option value="">--- Select Minutes ---</option>
                                            <option value="AF">30 minutes</option>
                                            <option value="AX">1 hour</option>
                                        </select>
                                    </div>
                                </div>


                                <h4 class="m-0 fs-4 text-black fw-bolder mt-6">Select lesson <span
                                        class="text-gray-500 fw-semibold">(optional)</span></h4>
                                <div class="row mt-3">
                                    <div class="mb-5 col-lg-6">
                                        <select name="country" aria-label="Select a time" data-control="select2"
                                            data-placeholder="--- Select lesson ---"
                                            class="form-select form-select-lg fw-semibold">
                                            <option value="">--- Select lesson ---</option>
                                            <option value="AF">Healthy Mind, Healthy Body</option>
                                            <option value="AX">IELTS Speaking Part 1</option>
                                            <option value="AL">Basic Conversation Topics</option>
                                            <option value="DZ">Healthy Mind, Healthy Body</option>
                                        </select>
                                    </div>
                                </div>

                                <h4 class="m-0 fs-4 text-black fw-bolder mt-6">Time of day</h4>
                                <div class="mb-10 fv-row mt-4" data-kt-buttons="true">
                                    <!--begin::Row-->
                                    <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2 active">
                                        <input type="radio" class="btn-check" name="learn_goal" value="Evening" />
                                        <span>Evening</span>
                                    </label>
                                    <!--end::Row-->
                                </div>


                                <h4 class="m-0 fs-4 text-black fw-bolder mt-3">Available times</h4>
                                <div class="mb-10 fv-row mt-4" data-kt-buttons="true">
                                    <!--begin::Row-->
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
                                    <!--end::Row-->
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button class="btn btn-primary">Schedule</button>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-xl-200px w-md-350px d-none d-md-block px-5 py-5">
                    <div class="h-125px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                        <div class="name-tag">Anna</div>
                        <img src="/assets/media/videocall/student.jpg" class="image-fit" alt="">
                        <div class="d-flex user-call-feature z-index-1 bottom-0 mb-2">
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                    class="bi bi-person-badge-fill fs-2"></i></button>
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                    class="bi bi-slash-circle-fill fs-2"></i></button>
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><img
                                    src="/assets/media/videocall/call-list.svg" alt=""></button>
                        </div>
                    </div>
                    <div class="h-125px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                        <div class="name-tag">Nayab</div>
                        <img src="/assets/media/avatars/300-1.jpg" class="image-fit" alt="">
                        <div class="d-flex user-call-feature z-index-1 bottom-0 mb-2">
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                    class="bi bi-person-badge-fill fs-2"></i></button>
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><i
                                    class="bi bi-slash-circle-fill fs-2"></i></button>
                            <button class="btn btn-icon rounded-pill h-35px w-35px btn-dark"><img
                                    src="/assets/media/videocall/call-list.svg" alt=""></button>
                        </div>
                    </div>
                    <div class="h-125px mb-3 w-100 rounded-4 position-relative overflow-hidden">
                        <div class="name-tag">You</div>
                        <img src="/assets/media/videocall/tutor.jpg" class="image-fit" alt="">

                    </div>
                </div>
            </div>

        </div>



        <!-- /* ********************** footer ********************** */ -->
        <div class="call-footer bg-dark position-relative overflow-hidden flex-wrap">
            <div class="d-flex justify-content-lg-between justify-content-end w-100">
                <div class="d-none d-lg-flex gap-5 align-items-center justify-content-center z-index-2 ">
                    <div class="d-flex flex-column align-items-center">
                        <img src="/assets/media/videocall/RecordCircle.svg" alt="">
                        <p class="text-gray-100 v-text m-0">Record</p>
                    </div>
                    <div class="d-flex flex-column align-items-center" data-bs-toggle="modal"
                        data-bs-target="#kt_add-to-call">
                        <i class="bi bi-person-plus-fill v-icon text-gray-100"></i>
                        <p class="text-gray-100 v-text m-0">Add Participant</p>
                    </div>
                </div>
                <div
                    class="position-absolute d-flex w-100 align-items-center justify-content-center z-index-1 start-0 end-0">
                    <div class="d-flex gap-3 align-items-center justify-content-center">
                        <div class="call-btn h-50px bg-light rounded-pill d-flex align-items-center pe-4">
                            <button class="btn btn-icon rounded-pill h-50px w-50px btn-blue"><i
                                    class="bi bi-mic-fill fs-1"></i></button>
                            <div class="px-2 d-flex align-items-center gap-4">
                                <i class="bi bi-chevron-up fs-3 text-gray-800"></i>
                                <i class="bi bi-camera-video-fill fs-1 text-gray-800"></i>
                                <i class="bi bi-chevron-up fs-3 text-gray-800"></i>

                            </div>
                        </div>
                        <a class="btn btn-icon rounded-pill h-50px w-50px btn-danger" href="/end-meeting/{{$schedule_token}}"><img
                                src="/assets/media/videocall/TelephoneFill.svg" alt=""></a>
                    </div>

                </div>

                <div class="d-flex gap-5 align-items-center justify-content-center z-index-2">
                    <div class="d-lg-flex d-none flex-column align-items-center" data-bs-toggle="modal"
                        data-bs-target="#kt_share-screen">
                        <img src="/assets/media/videocall/screen-share.svg" alt="">
                        <p class="text-gray-100 v-text m-0">Share Screen</p>
                    </div>
                    <div class="d-lg-flex d-none flex-column align-items-center">
                        <img src="/assets/media/videocall/art-board.svg" alt="">
                        <p class="text-gray-100 v-text m-0">Art Board</p>
                    </div>
                    <div class="my-0 d-lg-block d-none">
                        <div class="d-flex flex-column align-items-center" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="bi bi-translate v-icon text-gray-100"></i>
                            <p class="text-gray-100 v-text m-0">Translate</p>
                        </div>
                        <div class="menu menu-sub w-225px menu-sub-dropdown py-2 menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold"
                            data-kt-menu="true">
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3">
                                    <i class="bi bi-translate text-gray-700 fs-2 me-3"></i>
                                    Auto Translate
                                </a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3">
                                    <i class="bi bi-hand-index-fill text-gray-700 fs-1 me-3"></i>
                                    Translate by Highlight
                                </a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3">
                                    <!-- <i class="bi bi-volume-down-fill text-gray-700 fs-1 me-2"></i> -->
                                    <img src="/assets/media/videocall/VolumeMuteFill.svg" class="me-2" alt="">
                                    Translate by Voice
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="my-0">
                        <div class="d-flex flex-column align-items-center" data-kt-menu-trigger="click"
                            data-kt-menu-placement="bottom-end">
                            <i class="bi bi-three-dots v-icon text-gray-100"></i>
                            <p class="text-gray-100 v-text m-0">More</p>
                        </div>
                        <div class="menu menu-sub w-225px menu-sub-dropdown py-2 menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold"
                            data-kt-menu="true">
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3">
                                    <i class="bi bi-calendar-date-fill text-gray-700 fs-2 me-3"></i>
                                    Seclude new lesson
                                </a>
                            </div>
                            <div class="menu-item px-3">
                                <a href="#" class="menu-link px-3">
                                    <i class="bi bi-chat-dots-fill text-gray-700 fs-2 me-3"></i>
                                    Chat
                                </a>
                            </div>


                            <div class="d-lg-none d-block">
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3">
                                        <img src="/assets/media/videocall/RecordCircle-gray.svg" style="height: 18px;"
                                            class="me-2" alt="">
                                        Record
                                    </a>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" data-bs-toggle="modal"
                                        data-bs-target="#kt_add-to-call">
                                        <i class="bi bi-person-plus-fill text-gray-700 fs-1 me-2"></i>
                                        Add Participant
                                    </a>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" data-bs-toggle="modal"
                                        data-bs-target="#kt_share-screen">
                                        <img src="/assets/media/videocall/screen-share-gray.svg" style="width: 22px;"
                                            class="me-2" alt="">
                                        Share Screen
                                    </a>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" data-bs-toggle="modal"
                                        data-bs-target="#kt_share-screen">
                                        <img src="/assets/media/videocall/art-board-gray.svg" class="me-2"
                                            alt="">
                                        Art Board
                                    </a>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3">
                                        <i class="bi bi-translate text-gray-700 fs-2 me-3"></i>
                                        Auto Translate
                                    </a>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3">
                                        <i class="bi bi-hand-index-fill text-gray-700 fs-1 me-3"></i>
                                        Translate by Highlight
                                    </a>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3">
                                        <!-- <i class="bi bi-volume-down-fill text-gray-700 fs-1 me-2"></i> -->
                                        <img src="/assets/media/videocall/VolumeMuteFill.svg" class="me-2"
                                            alt="">
                                        Translate by Voice
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>





        <!--begin::Modal - Add to call-->
        <div class="modal fade" id="kt_add-to-call" tabindex="-1" aria-hidden="true">
            <!--begin::Modal dialog-->
            <div class="modal-dialog modal-dialog-centered mw-650px">
                <!--begin::Modal content-->
                <div class="modal-content">
                    <!--begin::Modal header-->
                    <div class=" justify-content-between modal-header py-2">
                        <h3>Add to Call</h3>
                        <!--begin::Close-->
                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                            <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                            <span class="svg-icon svg-icon-1">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                        transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                        transform="rotate(45 7.41422 6)" fill="currentColor" />
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                        </div>
                        <!--end::Close-->
                    </div>
                    <!--end::Modal header-->

                    <!--begin::Modal body-->
                    <form id="kt_modal_new_card_form" class="form" action="#">
                        <div
                            class="bg-light-primary h-60px py-3 d-flex justify-content-between align-items-center ps-4 pe-7">
                            <input type="input" placeholder="Search" class="search-participant flex-grow-1">
                            <button class="btn btn-primary py-2 px-3">Dial pad <img
                                    src="/assets/media/videocall/dial-pad.svg" alt=""></button>
                        </div>
                        <div class="modal-body py-0 mt-0 scroll-y py-2 h-375px">
                            <!--begin::Form-->
                            <p class="text-black fs-4 fw-semibold">Suggested</p>
                            <div class="d-flex align-items-center gap-3 justify-content-between py-2 border-bottom">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="/assets/media/avatars/300-5.jpg" class="h-40px w-40px rounded-pill"
                                        alt="">
                                    <p class="text-gray-700 fs-4 m-0 fw-semibold">James</p>
                                </div>
                                <div class="form-check form-check-solid mb-0 ">
                                    <input class="form-check-input" type="checkbox" value="" checked="checked"
                                        data-kt-check="true">
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3 justify-content-between py-2 border-bottom">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="/assets/media/avatars/300-13.jpg" class="h-40px w-40px rounded-pill"
                                        alt="">
                                    <p class="text-gray-700 fs-4 m-0 fw-semibold">Jack</p>
                                </div>
                                <div class="form-check form-check-solid mb-0 ">
                                    <input class="form-check-input" type="checkbox" value="" data-kt-check="true">
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3 justify-content-between py-2 border-bottom">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="/assets/media/avatars/300-1.jpg" class="h-40px w-40px rounded-pill"
                                        alt="">
                                    <p class="text-gray-700 fs-4 m-0 fw-semibold">Nayab</p>
                                </div>
                                <div class="form-check form-check-solid mb-0 ">
                                    <input class="form-check-input" type="checkbox" value="" data-kt-check="true">
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3 justify-content-between py-2 border-bottom">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="/assets/media/avatars/300-3.jpg" class="h-40px w-40px rounded-pill"
                                        alt="">
                                    <p class="text-gray-700 fs-4 m-0 fw-semibold">Ella</p>
                                </div>
                                <div class="form-check form-check-solid mb-0 ">
                                    <input class="form-check-input" type="checkbox" value="" data-kt-check="true">
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3 justify-content-between py-2 border-bottom">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="/assets/media/avatars/300-31.jpg" class="h-40px w-40px rounded-pill"
                                        alt="">
                                    <p class="text-gray-700 fs-4 m-0 fw-semibold">Emma</p>
                                </div>
                                <div class="form-check form-check-solid mb-0 ">
                                    <input class="form-check-input" type="checkbox" value="" checked="checked"
                                        data-kt-check="true">
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3 justify-content-between py-2 border-bottom">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="/assets/media/avatars/300-4.jpg" class="h-40px w-40px rounded-pill"
                                        alt="">
                                    <p class="text-gray-700 fs-4 m-0 fw-semibold">Sophia</p>
                                </div>
                                <div class="form-check form-check-solid mb-0 ">
                                    <input class="form-check-input" type="checkbox" value="" data-kt-check="true">
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3 justify-content-between py-2 border-bottom">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="/assets/media/avatars/300-5.jpg" class="h-40px w-40px rounded-pill"
                                        alt="">
                                    <p class="text-gray-700 fs-4 m-0 fw-semibold">James</p>
                                </div>
                                <div class="form-check form-check-solid mb-0 ">
                                    <input class="form-check-input" type="checkbox" value="" data-kt-check="true">
                                </div>
                            </div>


                            <!--end::Form-->
                        </div>
                        <div class="text-center pt-5 gap-2 mb-8">
                            <button type="submit" id="kt_modal_new_card_submit"
                                class="btn px-3 btn-primary me-3 w-125px" id="kt_modal_new_card_cancel">
                                <span class="indicator-label">Add</span>
                                <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                        </div>
                    </form>
                    <!--end::Modal body-->
                </div>
                <!--end::Modal content-->
            </div>
            <!--end::Modal dialog-->
        </div>
        <!--end::Modal - Add to call-->

        <!--begin::Modal - Share Screen-->
        <div class="modal fade" id="kt_share-screen" tabindex="-1" aria-hidden="true">
            <!--begin::Modal dialog-->
            <div class="modal-dialog modal-dialog-centered mw-650px">
                <!--begin::Modal content-->
                <div class="modal-content">
                    <!--begin::Modal header-->
                    <div class="border-0 justify-content-between modal-header py-2">
                        <h3>Choose Screen to share</h3>
                        <!--begin::Close-->
                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                            <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                            <span class="svg-icon svg-icon-1">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                        transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                        transform="rotate(45 7.41422 6)" fill="currentColor" />
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                        </div>
                        <!--end::Close-->
                    </div>
                    <!--end::Modal header-->

                    <!--begin::Modal body-->
                    <form id="kt_modal_new_card_form" class="form" action="#">

                        <div class="modal-body py-0 mt-0 scroll-y py-2">
                            <!--begin::Form-->
                            <p class="text-gray-600 fw-semibold fs-4 mb-2 mt-2">Desktop</p>
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="position-relative h-125px w-100 rounded-1 overflow-hidden">
                                        <img src="/assets/media/videocall/win.jpg" class="image-fit" alt="">
                                    </div>
                                </div>
                            </div>
                            <p class="text-gray-600 fw-semibold fs-4 mb-2 mt-5">Window</p>
                            <div class="row">
                                <div class="col-lg-4">
                                    <div class="position-relative h-125px w-100 rounded-1 border overflow-hidden">
                                        <img src="/assets/media/videocall/pik.jpg" class="image-fit" alt="">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div
                                        class="position-relative h-125px w-100 rounded-1 border overflow-hidden border border-primary">
                                        <img src="/assets/media/videocall/book.jpg" class="image-fit" alt="">
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div
                                        class="position-relative h-125px w-100 rounded-1 border overflow-hidden d-flex flex-column justify-content-center align-items-center">
                                        <img src="/assets/media/videocall/laptop.svg" class="img-fluid"
                                            alt="">
                                        <p class="text-black fw-semibold text-center mt-2 m-0">Preview Unavailable</p>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center mt-5 mb-3">
                                <div class="form-check form-switch form-switch-sm form-check-custom form-check-solid">
                                    <label class="form-check-label fs-4 text-black me-3 fw-bold">Share Computer
                                        Sound</label>
                                    <input class="form-check-input" type="checkbox" value=""
                                        name="notifications" checked="checked" />
                                </div>
                            </div>



                            <!--end::Form-->
                        </div>
                        <div class="text-center pt-5 gap-2 mb-8">
                            <button type="submit" id="kt_modal_new_card_submit"
                                class="btn px-3 btn-light-primary me-3 w-150px" id="kt_modal_new_card_cancel">
                                <span class="indicator-label">Start Sharing</span>
                                <span class="indicator-progress">Please wait...
                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                            </button>
                            <button type="reset" id="kt_modal_new_card_cancel"
                                class="btn px-3 btn-light btn-outline w-150px">Cancel</button>
                        </div>
                    </form>
                    <!--end::Modal body-->
                </div>
                <!--end::Modal content-->
            </div>
            <!--end::Modal dialog-->
        </div>
        <!--end::Modal - Share Screen-->





    </div>
@endsection


@section('customjs')
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>
    <script src="/assets/js/custom/apps/chat/chat.js"></script>
@endsection
