@extends('userpanel.layout.app')

@section('title')
    Welcome To Dashboard | {{ $appname }}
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
    @forelse ($parentData as $item)
        <div class="main-container">
            <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">
            <img src="/assets/media/shape/sign-2.svg" class="sign-bg-2" alt="">
            <img src="/assets/media/shape/sign-3.svg" class="sign-bg-3" alt="">

            <div class="container py-10">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card holder_card">
                            <img src="/assets/media/business/circleimage.png" alt="" class="circle_img">
                            <div class="welcome_text">Welcome to {{ $appname }}!</div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card holder_card">
                            <div class="create_title">Create a profile for your child</div>
                            <div class="create_img_bar">
                                <img src="/assets/media/business/create_img.png" alt="" class="create_img"
                                    onclick="addAProfile(this)">
                                <div class="add_title">Add a profile</div>
                            </div>

                            <div class="create_profile_all_steps">
                                <form action="/kids/add-new-profile" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="create_profile_first_step d-none">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <img src="/assets/media/business/user_adding_img.png" alt=""
                                                    class="profile_image add_user_img" onclick="triggerFile(this)">
                                                <input type="file" name="user_image"
                                                    class="d-none select_user_profile_img" onchange="showImage(this)"
                                                    accept="image/*">
                                            </div>
                                            <div class="col-md-8">
                                                <div class="centered_inputs">
                                                    <input type="hidden" name="english_level" value="0"
                                                        class="eng_level">
                                                    <div class="inputs_profile">
                                                        <input type="text" class="create_profile_input" required
                                                            placeholder="First name" name="profile_fname">
                                                        <select name="age_range" id="" class="age_range">
                                                            <option value="0">Age Range</option>
                                                            <option value="4">4 Years Old</option>
                                                            <option value="5">5 Years Old</option>
                                                            <option value="6">6 Years Old</option>
                                                            <option value="7">7 Years Old</option>
                                                            <option value="8">8 Years Old</option>
                                                            <option value="9">9 Years Old</option>
                                                            <option value="10">10 Years Old</option>
                                                            <option value="11">11 Years Old</option>
                                                            <option value="12">12 Years Old</option>
                                                            <option value="13">13 Years Old</option>
                                                            <option value="14">14 Years Old</option>
                                                            <option value="15">15 Years Old</option>
                                                            <option value="16">16 Years Old</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tutors_text">Tutors you contact can see your child's profile.</div>
                                        <div class="next_step" onclick="nextStep(this)">NEXT</div>
                                    </div>


                                    <div class="create_profile_second_step d-none">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="english_levels" data-level="0" onclick="chooseLevel(this)">
                                                    <img src="/assets/media/business/beginner.jpg" alt=""
                                                        class="choose_img">
                                                    <div class="level_title">Beginner</div>
                                                    <div class="short_info_title">My child has never taken an English class.
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="english_levels" data-level="1" onclick="chooseLevel(this)">
                                                    <img src="/assets/media/business/intermediate.jpg" alt=""
                                                        class="choose_img">
                                                    <div class="level_title">Intermediate</div>
                                                    <div class="short_info_title">My child is familiar with the English
                                                        alphabet
                                                        and
                                                        can answer yes/no questions.</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="english_levels" data-level="2" onclick="chooseLevel(this)">
                                                    <img src="/assets/media/business/advanced.jpg" alt=""
                                                        class="choose_img">
                                                    <div class="level_title">Advanced</div>
                                                    <div class="short_info_title">My child can discuss topics like family
                                                        and
                                                        hobbies and read simple sentences.</div>
                                                </div>
                                            </div>
                                        </div>

                                        <center>
                                            <button class="next_step mt-5">DONE</button>
                                        </center>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>




                    <div class="col-md-4"></div>
                    <div class="col-md-8">
                        <div class="card mb-4 mt-5">
                            <div class="card-header card-header-stretch pb-0">
                                <div class="card-title">
                                    <h3 class="m-0">Tutors for you: Technology</h3>
                                </div>
                                <div class="card-toolbar m-0 d-flex align-items-center">
                                    <a class="btn btn-light-primary py-1 h-35px" href="/view-all-tutors">See All</a>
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
                                                <a href="/call-atutor-now/{{ $tutor_item->id_check }}/{{ $tutor_item->fname }}"
                                                    class="btn btn-primary h-35px py-1 d-flex align-items-center">Call
                                                    Now</a>
                                                <a href="/visit-{{ $tutor_item->user_type }}-profile/{{ $tutor_item->id_check }}/{{ $tutor_item->fname }}#book-a-lesson"
                                                    class="btn btn-blue h-35px py-1 d-flex align-items-center">Schedule</a>
                                            </div>
                                        </div>
                                    @empty
                                    @endforelse
                                </div>
                            </div>
                        </div>



                        <div class="card mb-4 mt-5">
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
                </div>
            </div>

        </div>


    @empty
    @endforelse
@endsection


@section('customjs')
    <script>
        $(".dashboard").addClass("header-menu-active");
        $(".dashboard").addClass("active");
        $(".footer").remove();
    </script>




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
    </script>
@endsection
