@extends('userpanel.layout.app')

@section('title')
    Welcome To Home Page | {{ $appname }}
@endsection


@section('content')
    <div class="landing-container mt-10">
        <img src="/assets/media/shape/sign-1.svg" class="hero-bg-1" alt="">
        <img src="/assets/media/home/shape-1.svg" class="hero-bg-2" alt="">
        <!-- <img src="/assets/media/shape/sign-3.svg" class="sign-bg-3" alt=""> -->

        <div class="hero-banner">
            {{-- <img src="/assets/media/home/dots.svg" class="position-absolute dots" alt=""> --}}
            <div class="container py-10">
                <div class="row">
                    <div
                        class="col-lg-6 mb-10 mb-lg-0 d-flex flex-column justify-content-center text-center align-items-center text-lg-start align-items-lg-start">
                        <h1><b>Improve</b> your skills
                            <b>anywhere <span class="text-primary"> ... </span></b> and
                            <br>
                            <i class="bi bi-arrow-right text-blue"></i><b>Anytime</b>
                        </h1>

                        <p class="mt-7 mb-6">Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                            Lorem Ipsum has been the industry's standard dummy text.</p>
                        <a href="/#courses" class="btn btn-primary-gradient w-275px">Start Learning</a>
                    </div>
                    <div class="col-lg-6 position-relative px-10 header-image">
                        <img src="/assets/media/home/hero-img.svg" class="img-fluid" alt="">
                        <img src="/assets/media/home/rate-1.svg" class="position-absolute bottom-0 start-0 ms-5"
                            alt="">
                        <img src="/assets/media/home/country.svg" class="position-absolute top-0 mt-10"
                            style="right: -50px;" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>



    {{-- <div class="branding">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-lg-between justify-content-center align-items-center gap-11">
                <img src="/assets/media/home/branding/bizjournals.svg" alt="">
                <img src="/assets/media/home/branding/cu2.svg" alt="">
                <img src="/assets/media/home/branding/wsj.svg" alt="">
                <img src="/assets/media/home/branding/americanBanker.svg" alt="">
                <img src="/assets/media/home/branding/techCrunch.svg" alt="">
                <img src="/assets/media/home/branding/yCombinator.svg" alt="">
            </div>
        </div>
    </div> --}}




    <div class="container how_ozimo_works">
        <div class="how_works_title">How {{ $appname }} works: </div>

        <div class="row">
            <div class="col-md-4">
                <div class="how_works_card">
                    <span class="numbering">1</span>
                    <div class="how_works_subtitle">
                        Sign Up & Subscribe:
                    </div>
                    <div class="how_works_details">
                        Create your account and
                        choose a subscription
                        plan tailored to your
                        learning needs.
                    </div>
                    <div class="how_works_image">
                        <img src="/assets/media/business/signup.png" alt="">
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="how_works_card">
                    <span class="numbering numbering_2">2</span>
                    <div class="how_works_subtitle">
                        Select Your Learning Path:
                    </div>
                    <div class="how_works_details">
                        Browse through a wide
                        range of courses and
                        resources. Pick tutors
                        with native English
                        accents that suit your
                        preference.
                    </div>
                    <div class="how_works_image">
                        <img src="/assets/media/business/medium-shot-woman-working-as-travel-agent.jpg" alt="">
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="how_works_card">
                    <span class="numbering numbering_3">3</span>
                    <div class="how_works_subtitle">
                        Start Learning:
                    </div>
                    <div class="how_works_details">
                        Connect with your chosen
                        tutor and begin your
                        lessons. Enjoy flexible,
                        personalized learning
                        designed to help you
                        achieve your goals.
                    </div>
                    <div class="how_works_image">
                        <img src="/assets/media/business/why-ozimo.jpg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>








    <div class="container tutors_part">
        <div class="range_section">

            <div class="range_level_one">
                <div class="range_title text-center">
                    A range of lesson materials and tutors to choose from
                </div>

                <div class="range_grid_btns">
                    <a href="/sign-up-student" class="left_btn">
                        Get started
                        <svg class="Icon_icon__F3Rj8 _icon_hjka3_78 _lgIcon_hjka3_96 _cambioWhiteColor_m0uph_262"
                            viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M5 13h11.17l-4.88 4.88c-.39.39-.39 1.03 0 1.42.39.39 1.02.39 1.41 0l6.59-6.59c.39-.39.39-1.02 0-1.41l-6.58-6.6a.9959.9959 0 0 0-1.41 0c-.39.39-.39 1.02 0 1.41L16.17 11H5c-.55 0-1 .45-1 1s.45 1 1 1z">
                            </path>
                        </svg>
                    </a>
                    <a href="/sign-up-kids" class="left_btn">
                        Ozimo for Kids
                        <svg class="Icon_icon__F3Rj8 _icon_hjka3_78 _lgIcon_hjka3_96 _cambioWhiteColor_m0uph_262"
                            viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M5 13h11.17l-4.88 4.88c-.39.39-.39 1.03 0 1.42.39.39 1.02.39 1.41 0l6.59-6.59c.39-.39.39-1.02 0-1.41l-6.58-6.6a.9959.9959 0 0 0-1.41 0c-.39.39-.39 1.02 0 1.41L16.17 11H5c-.55 0-1 .45-1 1s.45 1 1 1z">
                            </path>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="range_level_two">

                <div class="row">
                    <div class="col-md-6">
                        <a href="/view-all-tutors">
                            <div class="explore_subtitle">
                                Explore tutors
                            </div>
                        </a>
                    </div>


                    <div class="col-md-6">
                        <a href="/explore-all-courses">
                            <div class="explore_subtitle">
                                Explore courses and lessons that fit your needs
                            </div>
                        </a>
                    </div>


                    <div class="col-12">
                        <div class="row">
                            @forelse ($users_data as $item)
                                <div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-12  mt-4">
                                    <div class="tutor_learn_card">
                                        <div class="image">
                                            @if ($item->user_image != '')
                                                <img src="{{ $item->user_image }}" alt="">
                                            @else
                                                <img src="/assets/media/home/learn/learn-1.PNG" alt="">
                                            @endif
                                        </div>
                                        <div class="info-content bg-white h-auto tutors_item">
                                            <p class="text-dark fs-5 fw-semibold mb-1">{{ $item->fname }}
                                                {{ $item->lname }}</p>
                                            <p class="text-gray-500 fs-5 fw-semibold">
                                                {{ substr($item->about, 0, 100) }}...
                                            </p>

                                            <a class="fs-5 fw-bolder text-blue text-end m-0"
                                                href="/visit-tutor-profile/{{ $item->id_check }}/{{ $item->fname }}"><i
                                                    class="bi bi-arrow-right ps-2 me-1 text-blue mt-1"></i> Start
                                                Learning</a>
                                        </div>
                                    </div>
                                </div>
                            @empty
                            @endforelse
                        </div>

                        <div class="d-flex my-8">
                            <a href="/view-all-tutors" class="btn btn-primary-gradient px-md-16">
                                See All Tutors
                                <svg class="Icon_icon__F3Rj8 _icon_hjka3_78 _lgIcon_hjka3_96 _cambioWhiteColor_m0uph_262"
                                    viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M5 13h11.17l-4.88 4.88c-.39.39-.39 1.03 0 1.42.39.39 1.02.39 1.41 0l6.59-6.59c.39-.39.39-1.02 0-1.41l-6.58-6.6a.9959.9959 0 0 0-1.41 0c-.39.39-.39 1.02 0 1.41L16.17 11H5c-.55 0-1 .45-1 1s.45 1 1 1z">
                                    </path>
                                </svg>
                            </a>
                        </div>
                    </div>




                </div>
            </div>
        </div>
    </div>




    <div class="explore_course_section">
        <div class="container py-10">

            <div class="try_our_resources">
                <div class="row">
                    <div class="col-md-8">
                        <div class="try_resources">
                            Try our free resources
                        </div>
                        <div class="get_a_taste">
                            Get a taste of {{ $appname }} with our most popular tools and guides. No subscription
                            required.
                        </div>
                        <a href="/sign-in" class="join_now">
                            Join now
                            <svg class="Icon_icon__F3Rj8 _icon_hjka3_78 _lgIcon_hjka3_96 _cambioWhiteColor_m0uph_262"
                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M5 13h11.17l-4.88 4.88c-.39.39-.39 1.03 0 1.42.39.39 1.02.39 1.41 0l6.59-6.59c.39-.39.39-1.02 0-1.41l-6.58-6.6a.9959.9959 0 0 0-1.41 0c-.39.39-.39 1.02 0 1.41L16.17 11H5c-.55 0-1 .45-1 1s.45 1 1 1z">
                                </path>
                            </svg>
                        </a>
                    </div>
                    <div class="col-md-4">
                        <img src="/assets/userimages/resource_img.webp" alt="" class="try_resources_img">
                    </div>
                </div>
            </div>


            <div class="slick-slider">
                @forelse ($courses_data as $course_item)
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


            <div class="see_all_sec">
                <h3 class="my-3 courses_for">Courses for every skill level and interesets</h3>
                <div class="focus_on">
                    Focus on your specific goals with our guided courses, including academic test prep, business
                    English,
                    conversation practice, and more.
                </div>
                <a href="/explore-all-courses" class="explore_courses">
                    Explore all courses
                    <svg class="Icon_icon__F3Rj8 _icon_hjka3_78 _lgIcon_hjka3_96 _cambioWhiteColor_m0uph_262"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M5 13h11.17l-4.88 4.88c-.39.39-.39 1.03 0 1.42.39.39 1.02.39 1.41 0l6.59-6.59c.39-.39.39-1.02 0-1.41l-6.58-6.6a.9959.9959 0 0 0-1.41 0c-.39.39-.39 1.02 0 1.41L16.17 11H5c-.55 0-1 .45-1 1s.45 1 1 1z">
                        </path>
                    </svg>
                </a>
            </div>
        </div>
    </div>













    <div class="container payment_plans">
        <div class="choose-courses p-5 try_our_resources">
            <div class="text-center try_resources mt-5">Find and build a payment plan that suits you</div>

            <center>
                <a href="/all-payment-plans" class="join_now explore_plans">
                    Explore All Plans
                    <svg class="Icon_icon__F3Rj8 _icon_hjka3_78 _lgIcon_hjka3_96 _cambioWhiteColor_m0uph_262"
                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M5 13h11.17l-4.88 4.88c-.39.39-.39 1.03 0 1.42.39.39 1.02.39 1.41 0l6.59-6.59c.39-.39.39-1.02 0-1.41l-6.58-6.6a.9959.9959 0 0 0-1.41 0c-.39.39-.39 1.02 0 1.41L16.17 11H5c-.55 0-1 .45-1 1s.45 1 1 1z">
                        </path>
                    </svg>
                </a>
            </center>
        </div>
    </div>




    <div class="choose-courses pt-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mt-7 d-flex justify-content-center">
                    <div
                        class="w-lg-400px h-lg-450px w-300px h-350px border rounded-3 overflow-hidden border-primary border-5">
                        <img src="/assets/media/home/learn/learn-1.PNG" class="w-100 h-100 image-fit" alt="">
                    </div>
                </div>
                <div
                    class="col-lg-6 mt-7 d-flex flex-column justify-content-center align-items-center align-items-lg-start text-center text-lg-start">
                    <h1>Become A Tutor</h1>
                    <p class="fs-3 text-gray-500 mt-5 w-md-50 w-lg-75">For business / corporation - training and improving
                        English for companies and organisations</p>
                    <div class="d-flex justify-content-start"><a href="/sign-up-tutor"
                            class="btn btn-primary w-md-200px">Get Started <i class="bi bi-arrow-right"></i></a></div>

                </div>
            </div>
        </div>
    </div>



    <div class="choose-tutor mb-5">
        <div class="container position-relative">
            <img src="/assets/media/home/wave.svg" alt="" class="img-3">
            <div class="choose-tutor-card">
                <img src="/assets/media/home/ellipse-fill.svg" class="img-1" alt="">
                <img src="/assets/media/home/ellipse-line.svg" alt="" class="img-2">
                <h1 class="text-white text-center">For Business and Organisations</h1>
                <p class="text-white text-center fs-4 fw-normal my-7">
                    Ozimo business training works with organisations to develop their
                    teams English skills, whether that’s with grammar, language,
                    understanding or comprehension, our tutors will have you covered.
                </p>
                <div class="d-flex justify-content-center mt-8">
                    <a href="/sign-in" class="btn btn-primary-gradient px-md-16">Book A Demo</a>
                </div>
            </div>

        </div>
    </div>
@endsection



@section('customjs')
    <script>
        $(".home").addClass("header-menu-active");
    </script>

    <script>
        $('.slick-slider').slick({
            arrows: true,
            centerMode: true,
            centerPadding: '60px',
            slidesToShow: 5,
            slidesToScroll: 1,
            dots: false,
            responsive: [{
                    breakpoint: 1350,
                    settings: {
                        slidesToShow: 5,
                        slidesToScroll: 1,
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
                        slidesToShow: 1
                    }
                }
            ]
        });

        // $(document).ready(function() {
        // $(window).scroll(function() {
        // var scroll = $(window).scrollTop();

        // // Replace 100 with the scroll position where you want to toggle the classes
        // if (scroll >= 100) {
        // $("#kt_app_header").removeClass("bg-transparent mt-5").addClass("bg-white shadow");
        // } else {
        // $("#kt_app_header").removeClass("bg-white").addClass("bg-transparent mt-5 shadow-none position-fixed z-index-1");
        // }
        // });

        // });
    </script>
@endsection
