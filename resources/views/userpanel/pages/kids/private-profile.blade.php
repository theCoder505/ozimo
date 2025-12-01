@extends('userpanel.layout.app')

@section('title')
    Private Profile | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">

    <style>
        .spec_about {
            width: 100%;
            border: none;
            outline: none;
            margin-top: -35px;
            font-size: 1.125rem;
        }

        .tutor_image {
            width: 100px;
            height: 100px;
        }
    </style>
@endsection


@section('content')
    @forelse ($data as $item)
        <div class="main-container">
            <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">
            <img src="/assets/media/shape/sign-2.svg" class="sign-bg-2" alt="">
            <img src="/assets/media/shape/sign-3.svg" class="sign-bg-3" alt="">

            <div class="container py-10">
                <h1 class="text-center fw-bold fs-2hx mb-10">Welcome to {{ $appname }}, {{ $item->fname }} {{ $item->lname }}!</h1>
                <div class="row">
                    <div class="col-lg-4 col-md-5 col-12">
                        <div class="card bublic-profile mb-4 mb-xl-6">
                            @if ($item->online_status == 'online')
                                <div class="status offline bg-success">Online</div>
                            @else
                                <div class="status offline bg-danger">Offline</div>
                            @endif


                            <div class="d-flex justify-content-center align-items-center mt-5">
                                <form action="/student/update-profile-picture" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="profile-img">
                                        @if ($item->user_image != '')
                                            <img src="{{ $item->user_image }}" class="img-fluid rounded-pill profile_image"
                                                alt="">
                                        @else
                                            <img src="/assets/media/avatars/300-1.jpg"
                                                class="img-fluid rounded-pill profile_image" alt="">
                                        @endif
                                        <input type="file" hidden id="imageupload" name="user_image" accept="image/*"
                                            required onchange="showImage(this)">
                                        <label class="upload-image" for="imageupload">
                                            <i class="fa fa-camera text-white"></i>
                                        </label>
                                    </div>
                                    <div class="card-toolbar m-0 d-flex align-items-center">
                                        <button type="submit" class="btn btn-light-primary py-1 h-35px"> <i
                                                class="fa fa-wrench"></i> Update</button>
                                    </div>
                                </form>
                            </div>


                        </div>
                        <div class="card call-history mb-4 mb-xl-6">
                            <h4>Call History</h4>
                            <a href="/private-call-history" class="button">
                                <i class="bi bi-telephone-fill"></i>
                                View Call History
                            </a>
                        </div>
                        <div class="card call-history mb-4 mb-xl-6">
                            <h4>AI Generated Bot</h4>
                            <p class="text-gray-500">Experience the innovation of our AI-generated bot, capable of
                                conducting
                                demo lessons to assess students' English proficiency or simulate mock exams, such as IELTS,
                                providing a comprehensive evaluation of language skills.</p>
                            <a href="#" class="button">
                                <img src="/assets/media/svg/ai-bot.svg" alt="">
                                Test Your Language Skills
                            </a>
                        </div>
                        <div class="card call-history mb-4 mb-xl-6">
                            <h4>My Chat</h4>
                            <a href="/chat" class="button">
                                <img src="/assets/media/svg/chat.svg" alt="">
                                View Message
                            </a>
                        </div>
                        <div class="card call-history mb-4 mb-xl-6 py-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-gray-800">Group lessons now available</h5>
                                <div
                                    class="h-40px w-40px bg-light d-flex justify-content-center align-items-center rounded-pill">
                                    <img src="/assets/media/svg/arr003.svg" alt="">
                                </div>
                            </div>
                        </div>
                        <div class="card call-history mb-4 mb-xl-6 py-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-gray-800">Refer a friend</h5>
                                <div
                                    class="h-40px w-40px bg-light d-flex justify-content-center align-items-center rounded-pill">
                                    <img src="/assets/media/svg/arr003.svg" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8 col-md-7 col-12">

                        <div class="card mb-4 mb-xl-6">
                            <div class="card-body">
                                <h4>User Profile</h4>
                                <div class="row mt-1">
                                    <div class="col-lg-4 col-md-6 col-sm-4 col-12 mb-1">
                                        <p class="text-gray-400">ID Check: <span
                                                class="text-gray-600 ms-3">{{ $item->id_check }}</span>
                                        </p>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-4 col-12 mb-1">
                                        <p class="text-gray-400">email: <span
                                                class="text-gray-600 ms-3">{{ $item->email }}</span></p>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-4 col-12 mb-1">
                                        <p class="text-gray-400">Phone No: <span
                                                class="text-gray-600 ms-3">{{ $item->phone_number }}</span></p>
                                    </div>
                                    {{-- <div class="col-lg-4">
                                        <p class="text-gray-400">Password: <span
                                                class="text-gray-600 ms-3">**********</span>
                                        </p>
                                    </div> --}}
                                </div>

                                <form action="/student/update-profile-about" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="card mb-4 mb-xl-6">
                                        <div class="card-header card-header-stretch pb-0">
                                            <div class="card-title">
                                                <h3 class="m-0">About</h3>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <textarea rows="5" placeholder="Your About Info" required name="about_info"
                                                class="spec_about text-gray-500 mb-0">{{ $item->about }}</textarea>
                                        </div>

                                        <div class="card-toolbar mb-5 d-flex justify-content-end">
                                            <button type="submit" class="btn btn-light-primary py-1 h-35px"> <i
                                                    class="fa fa-wrench"></i> Update About</button>
                                        </div>

                                    </div>

                                </form>


                                <div class="mt-6 d-flex gap-3 flex-wrap">
                                    <a href="/setting" class="btn btn-primary h-40px py-1 d-flex align-items-center">Edit
                                        Profile</a>
                                    <a href="/setting#change-password"
                                        class="btn btn-primary-line h-40px py-1 d-flex align-items-center">Change
                                        Password</a>
                                </div>
                            </div>
                        </div>
                        <div class="card mb-4 mb-xl-6">
                            <div class="card-header card-header-stretch pb-0">
                                <div class="card-title">
                                    <h3 class="m-0">Tutors for you: Technology</h3>
                                </div>
                                <div class="card-toolbar m-0 d-flex align-items-center">
                                    <button class="btn btn-light-primary py-1 h-35px">See All</button>
                                </div>
                            </div>
                            <div class="card-body py-2 pb-10">
                                <div class="slick-slider">
                                    @forelse ($suggested_tutors as $tutor_item)
                                        <div class="tutor-card mx-4 my-6">
                                            <div class="d-flex justify-content-between flex-wrap-reverse gap-4">
                                                <div class="d-flex flex-column gap-3">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <img src="/assets/media/svg/badge-success.svg" alt="">
                                                        <h3 class="mb-0 fw-bolder text-dark">{{ $tutor_item->fname }}
                                                            {{ $tutor_item->lname }}</h3>
                                                    </div>
                                                    <h4 class="text-gray-400 fw-semibold m-0">{{ $tutor_item->email }}</h4>
                                                    <div class="rating d-flex align-items-center gap-3">
                                                        <div class="d-flex gap-2">
                                                            @for ($i = 0; $i < $tutor_item->tot_rating; $i++)
                                                                <i class="bi bi-star-fill text-warning fs-2"></i>
                                                            @endfor
                                                        </div>
                                                        <p class="m-0 fw-semibold text-gray-500 fs-5">
                                                            {{ $tutor_item->tot_rating }}</p>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-3">
                                                        <img src="/assets/media/flags/united-states.svg" alt=""
                                                            class="h-30px rounded-pill">
                                                        <h5 class="m-0">{{ $tutor_item->country }}</h5>
                                                    </div>
                                                </div>
                                                <div class="position-relative">
                                                    @if ($tutor_item->user_image != '')
                                                        <img src="{{ $tutor_item->user_image }}"
                                                            class="h-100px rounded-pill shadow tutor_image"
                                                            alt="">
                                                    @else
                                                        <img src="/assets/media/avatars/300-2.jpg"
                                                            class="h-100px rounded-pill shadow tutor_image"
                                                            alt="">
                                                    @endif
                                                    <div
                                                        class="status h-15px w-15px bg-success rounded-pill position-absolute">
                                                    </div>
                                                </div>
                                            </div>
                                            <h3 class="mb-0 fw-bolder text-dark mt-5">Highlights</h3>
                                            <a href="/view-certificate/certificate_id" class="button">
                                                <img src="/assets/media/svg/certificates.svg" alt="">
                                                Teaching Certificates <span class="text-dark">(TELF)</span>
                                            </a>
                                            <a href="/visit-{{ $tutor_item->user_type }}-profile/{{ $tutor_item->id_check }}/{{ $tutor_item->fname }}"
                                                class="button mt-2">
                                                <img src="/assets/media/svg/profile.svg" alt="">
                                                Vew Profile
                                            </a>
                                            <div class="d-flex justify-content-center gap-lg-3 gap-2 mt-8 flex-wrap">
                                                <a href="/call-schedule-tutors"
                                                    class="btn btn-primary h-35px py-1 d-flex align-items-center">Call
                                                    Now</a>
                                                <a href="/schedule-tutors"
                                                    class="btn btn-blue h-35px py-1 d-flex align-items-center">Schedule</a>
                                            </div>
                                        </div>
                                    @empty
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <div class="start-learning mb-4 mb-xl-6">
                            <img src="/assets/media/shape/ring-circle.svg" class="ring" alt="">
                            <img src="/assets/media/shape/circle.svg" class="circle" alt="">
                            <div class="row">
                                <div class="col-lg-6 col-md-12 col-sm-6 col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-5">
                                        <h5 class="mb-0 text-white">Talk to a tutor for just PKR170.00</h5>
                                        <div
                                            class="h-40px w-40px bg-white d-flex justify-content-center align-items-center rounded-pill">
                                            <img src="/assets/media/svg/arr003-primary.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-sm-6 col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-5">
                                        <h5 class="mb-0 text-white">Subscribe and start learning</h5>
                                        <div
                                            class="h-40px w-40px bg-white d-flex justify-content-center align-items-center rounded-pill">
                                            <img src="/assets/media/svg/arr003-primary.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-sm-6 col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-5">
                                        <h5 class="mb-0 text-white">Browse our community of tutors</h5>
                                        <div
                                            class="h-40px w-40px bg-white d-flex justify-content-center align-items-center rounded-pill">
                                            <img src="/assets/media/svg/arr003-primary.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-sm-6 col-12">
                                    <div class="d-flex justify-content-between align-items-center mb-5">
                                        <h5 class="mb-0 text-white">Explore our courses</h5>
                                        <div
                                            class="h-40px w-40px bg-white d-flex justify-content-center align-items-center rounded-pill">
                                            <img src="/assets/media/svg/arr003-primary.svg" alt="">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <h3 class="m-0 fw-bolder">Schedule a lesson</h3>
                    <div class="btn btn-light-primary h-35px py-2" id="seeAllTimesBtn">
                        See all times
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-lg-4">
                        <div class="lesson-calender card mb-4 mb-xl-6 px-2 pxl-lg-6">
                            <div id="calendar-container">
                                <div id="schedule-lesson-calender"></div>
                                <div id="month-year"></div>
                            </div>
                        </div>
                        <div class="card px-8 py-8 mb-4 mb-xl-6">
                            <div class="form-check form-check-solid mb-4 disabled">
                                <input class="form-check-input" type="checkbox" disabled value=""
                                    id="kt_settings_notification_email" data-kt-check="true"
                                    data-kt-check-target="[data-kt-settings-notification=email]">
                                <label class="form-check-label ps-2 fs-5 fw-semibold text-gray-900"
                                    for="kt_settings_notification_email">Group lessons</label>
                            </div>
                            <div class="form-check form-check-solid">
                                <input class="form-check-input" type="checkbox" value=""
                                    id="kt_settings_notification_email" checked="checked" data-kt-check="true"
                                    data-kt-check-target="[data-kt-settings-notification=email]">
                                <label class="form-check-label ps-2 fs-5 fw-semibold text-gray-900"
                                    for="kt_settings_notification_email">Private lessons</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div id="events-body" class="group-lesson">

                        </div>

                    </div>
                </div>
            </div>

        </div>


    @empty
    @endforelse
@endsection


@section('customjs')
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>
    <script src="/assets/js/custom/apps/schedule-lesson/schedule-lesson.js"></script>

    <script type="text/javascript" src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="https://code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.slick/1.4.1/slick.min.js"></script>
    <script>
        $('.slick-slider').slick({
            dots: true,
            infinite: false,
            speed: 300,
            slidesToShow: 2,
            slidesToScroll: 1,
            responsive: [{
                    breakpoint: 1350,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        infinite: true,
                        dots: true,
                        arrows: false
                    }
                },
                {
                    breakpoint: 600,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 2,
                        arrows: false
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        arrows: false
                    }
                }
            ]
        });


        
        $(".profile").addClass("header-menu-active");
        $(".profile").addClass("active");
    </script>
@endsection
