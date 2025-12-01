@extends('userpanel.layout.app')

@section('title')
    See Specific Course | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />

    <style>
        .rotating_card {
            transform: unset !important;
        }

        .courses-img {
            height: 135px;
            display: flex;
        }
    </style>
@endsection


@section('content')
    @forelse ($course as $item)
        <div class="main-container">
            <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">
            <img src="/assets/media/shape/sign-2.svg" class="sign-bg-2" alt="">

            <div class="container py-10">
                <div class="row">
                    <div class="col-lg-4 col-md-4 col-12">
                        <div class="courses-card  mb-4 mb-xl-6 w-100">
                            <div class="courses-main-img">
                                <img src="{{ $item->image }}" alt="">
                            </div>
                            <div class="py-2 pb-5 px-5">
                                <h3 class="enroll_course_title">{{ $item->title }}</h3>
                                <p class="course_enroll_short_desc">{{ $item->short_desc }}</p>
                                <a href="" class="start_course">
                                    START ONLINE
                                </a>
                            </div>

                        </div>
                        <div class="card call-history mb-4 mb-xl-6 d-none">
                            <h4>AI Bot</h4>
                            <a href="#" class="button text-center d-flex justify-content-center">
                                Use AI bot
                            </a>
                        </div>

                    </div>
                    <div class="col-lg-8 col-md-8 col-12">
                        <div class="card mb-4 mb-xl-6">
                            <div class="card-body">
                                <h3 class="mb-3">Overview</h3>
                                <pre class="text-gray-500 mb-0">{!! $item->overview !!}</pre>
                                <h3 class="mt-5 mb-3">Syllabus</h3>
                                <pre class="text-gray-500 mb-0">{!! $item->syllabus !!}</pre>
                            </div>
                        </div>


                        <div class="other_courses">
                            <h3 class="mb-3">Related Courses</h3>

                            <div class="slick-slider">
                                @forelse ($related_courses as $course_item)
                                    <div class="courses-card mx-3 my-6 rotating_card">
                                        <a href="/student/enroll-particular-course/{{ $course_item->sno }}">
                                            <div class="courses-img">
                                                <img src="{{ $course_item->image }}" alt="">
                                            </div>
                                            <div class="py-2 pb-3 px-3">
                                                <h5 class="fw-bolder text-gray-700 spec_course_title">
                                                    {{ $course_item->title }}
                                                </h5>
                                                <pre class="text-gray-700 spec_course_title">{{ substr($course_item->short_desc, 0, 15) . '...' }}</pre>
                                            </div>
                                        </a>

                                    </div>
                                @empty
                                    <h3>No Related Course Yet!</h3>
                                @endforelse
                            </div>


                            <div class="d-flex justify-content-center my-8">
                                <a href="/explore-all-courses" class="btn btn-primary-gradient px-md-16">Explore All
                                    Courses</a>
                            </div>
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



    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">

    <script type="text/javascript" src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="https://code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.slick/1.4.1/slick.min.js"></script>

    <script>
        $('.slick-slider').slick({
            arrows: true,
            centerMode: true,
            centerPadding: '60px',
            slidesToShow: 3,
            slidesToScroll: 3,
            dots: false,
            responsive: [{
                    breakpoint: 1350,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 3,
                        infinite: true,
                        dots: false
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        centerMode: true,
                        centerPadding: '40px',
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 580,
                    settings: {
                        centerMode: true,
                        centerPadding: '40px',
                        slidesToShow: 1,
                        arrows: false,
                    }
                }
            ]
        });
    </script>
@endsection
