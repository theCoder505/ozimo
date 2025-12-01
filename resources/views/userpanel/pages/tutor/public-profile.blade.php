@extends('userpanel.layout.app')

@section('title')
    Public Tutor's Profile | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">

    <style>
        .shift_time {
            position: relative;
            z-index: 1;
        }

        .time_input {
            border: none;
            background: no-repeat;
            outline: none;
            z-index: -1;
            position: relative;
        }

        .reviews_holder {
            max-height: 500px;
            overflow-y: auto;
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
                <div class="row">
                    <div class="col-lg-4 col-md-5 col-12">
                        <div class="card bublic-profile mb-4 mb-xl-6">
                            <div class="social">
                                <a href="/student/mark-tutor-favourite/{{ $item->id_check }}">
                                    @if ($chek_if_fav == 1)
                                        <i class="fa fa-heart text-danger" aria-hidden="true"></i>
                                    @else
                                        <i class="fa fa-heart-o text-danger" aria-hidden="true"></i>
                                    @endif
                                </a>
                            </div>

                            @if ($item->online_status == 'online' && $activity_status == 'online')
                                <div class="status offline bg-success">Online</div>
                            @else
                                <div class="status offline bg-danger">Offline</div>
                            @endif
                            <div class="d-flex justify-content-center align-items-center mt-5">
                                <div class="profile-img">
                                    <img src="/assets/media/flags/united-states.svg" alt=""
                                        class="rounded-pill flag">
                                    @if ($item->user_image != '')
                                        <img src="{{ $item->user_image }}" class="img-fluid rounded-pill profile_image"
                                            alt="">
                                    @else
                                        <img src="/assets/media/avatars/300-2.jpg"
                                            class="img-fluid rounded-pill profile_image" alt="">
                                    @endif
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                                <img src="/assets/media/svg/badge-success.svg" alt="">
                                <h3 class="mb-0 fw-bolder text-dark">{{ $item->fname }} {{ $item->lname }}</h3>
                            </div>
                            <div class="rating d-flex align-items-center gap-3 justify-content-center">
                                <div class="d-flex gap-2">
                                    <i class="bi bi-star-fill text-warning fs-2"></i>
                                    <i class="bi bi-star-fill text-warning fs-2"></i>
                                    <i class="bi bi-star-fill text-warning fs-2"></i>
                                    <i class="bi bi-star-fill text-warning fs-2"></i>
                                </div>
                                <p class="m-0 fw-semibold text-gray-500 fs-5">{{ $item->tot_rating }}</p>
                            </div>
                            <div class="d-flex justify-content-center align-items-center gap-3 mt-7 mb-3 flex-wrap">
                                <a href="/call-atutor-now/{{ $item->id_check }}/{{ $item->fname }}"
                                    class="btn btn-blue h-35px py-2 fs-7 fw-semibold">Call
                                    Now</a>
                                <a href="#book-a-lesson" class="btn btn-primary h-35px py-2 fs-7 fw-semibold">Book
                                    Lesson</a>
                                <a class="btn btn-danger h-35px py-2 fs-7 fw-semibold"
                                    href="/student/block-tutor/{{ $item->id_check }}">Block</a>
                                <a class="btn btn-blue h-35px py-2 fs-7 fw-semibold" href="/chat-{{ $item->id_check }}">Send
                                    Message</a>
                            </div>
                            <hr class="text-gray-400 mt-3">
                            <a href="#" class="button mt-2 fw-semibold">
                                <img src="/assets/media/svg/certificates.svg" alt="">
                                Teaching Certificates <span class="text-dark">(TELF)</span>
                            </a>
                        </div>


                        <div class="card call-history mb-4 mb-xl-6">
                            <h4>Shift Time Today</h4>
                            <div class="shift_times">
                                @if ($booked_shifts_today != null)
                                    @forelse (json_decode($booked_shifts_today) as $time)
                                        <div class="shift_time_span"> <i class="fa fa-clock-o"></i> {{ $time }}
                                        </div>
                                    @empty
                                    @endforelse
                                @else
                                    <div class="shift_time_span"> No Shifts </div>
                                @endif
                            </div>
                        </div>


                        <div class="card call-history mb-4 mb-xl-6">
                            <h4>Call History</h4>
                            <a href="/private-call-history" class="button">
                                <i class="bi bi-telephone-fill"></i>
                                View Call History
                            </a>
                        </div>

                    </div>
                    <div class="col-lg-8 col-md-7 col-12">
                        <div class="card mb-4 mb-xl-6">
                            <div class="card-header card-header-stretch pb-0">
                                <div class="card-title">
                                    <h3 class="m-0">Qualification</h3>
                                </div>
                            </div>
                            <div class="card-body pb-0">
                                <div class="row">
                                    @forelse ($qualification_data as $qualification_item)
                                        <div class="col-lg-6 col-md-12 col-sm-6 col-12 mb-4">
                                            <h5 class="fw-bolder text-gray-900 mb-0">{{ $qualification_item->major }}</h5>
                                            <p class="fw-semibold text-gray-400 mb-0">
                                                {{ $qualification_item->university }}
                                            </p>
                                            <p class="fw-semibold text-primary">{{ $qualification_item->starting_year }} -
                                                {{ $qualification_item->ending_year }}</p>
                                        </div>
                                    @empty
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <div class="card mb-4 mb-xl-6">
                            <div class="card-header card-header-stretch pb-0">
                                <div class="card-title">
                                    <h3 class="m-0">About</h3>
                                </div>
                            </div>
                            <div class="card-body">
                                <pre class="text-gray-500 mb-0">{{ $item->about }}</pre>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6 col-md-12 col-sm-6 col-12">
                                <div class="card overflow-hidden mb-4 mb-xl-6">
                                    <div class="bg-gray-400 w-100 h-300px">
                                        <video id="myVideo" class="w-100 h-100" controls>
                                            <source src="{{ $item->intro_video }}" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>

                                        <div class="video-thumbnail">
                                            <div
                                                class="position-absolute top-0 start-0 w-100 h-300px d-flex justify-content-center align-items-center">
                                                @if ($item->user_image != '')
                                                    <img src="{{ $item->user_image }}" class="img-fluid image-fit"
                                                        alt="">
                                                    <div class="video_overlay"></div>
                                                @else
                                                    <img src="/assets/media/courses/thumbnail.png"
                                                        class="img-fluid image-fit" alt="">
                                                    <div class="video_overlay"></div>
                                                @endif
                                                <img src="/assets/media/courses/play.svg" id="playButton"
                                                    class="h-40px w-40px position-absolute z-index-1 cursor-pointer"
                                                    alt="">
                                            </div>
                                        </div>

                                    </div>

                                    <h4 class="text-gray-600 text-center my-5">View Tutor Introduction </h4>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-12 col-sm-6 col-12">
                                <div class="card overflow-hidden mb-4 mb-xl-6">
                                    <div class="bg-gray-400 w-100 h-300px">
                                        <video id="myVideo2" class="w-100 h-100" controls>
                                            <source src="{{ $item->demo_video }}" type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>

                                        <div class="video-thumbnail2">
                                            <div
                                                class="position-absolute top-0 start-0 w-100 h-300px d-flex justify-content-center align-items-center">
                                                @if ($item->user_image != '')
                                                    <img src="{{ $item->user_image }}" class="img-fluid image-fit"
                                                        alt="">
                                                    <div class="video_overlay"></div>
                                                @else
                                                    <img src="/assets/media/courses/thumbnail.png"
                                                        class="img-fluid image-fit" alt="">
                                                    <div class="video_overlay"></div>
                                                @endif
                                                <img src="/assets/media/courses/play.svg" id="playButton2"
                                                    class="h-40px w-40px position-absolute z-index-1 cursor-pointer"
                                                    alt="">
                                            </div>
                                        </div>

                                    </div>
                                    <h4 class="text-gray-600 text-center my-5">View Demo Class</h4>
                                </div>
                            </div>
                        </div>
                        <div class="card mb-4 mb-xl-6">
                            <div class="card-header card-header-stretch pb-0">
                                <div class="card-title">
                                    <h3 class="m-0"><span class="d-none d-sm-inline-block">{{ $item->fname }}
                                            {{ $item->lname }} Teaches
                                            These</span> Courses</h3>
                                </div>
                            </div>
                            <div class="card-body pb-0 px-sm-8 px-0">
                                <div class="card-body py-2 pb-10 px-sm-8 px-0">
                                    <div class="slick-slider">
                                        @forelse ($courses_data as $course_item)
                                            <div class="courses-card mx-3 my-6">
                                                <div class="courses-img">
                                                    <img src="{{ $course_item->image }}" alt="">
                                                </div>
                                                <div class="py-2 pb-3 px-3">
                                                    <h3 class="fw-bolder text-gray-700 mt-5 fs-5">
                                                        {{ $course_item->title }}</h3>
                                                    <pre class="text-gray-700 mt-5">{{ $course_item->short_desc }}</pre>
                                                    <a class="btn button text-center text-gray-600 bg-gray-200 w-100"
                                                        href="/student/enroll-particular-course/{{ $course_item->sno }}">
                                                        Enroll </a>
                                                </div>

                                            </div>
                                        @empty
                                            <h3>No Course Yet!</h3>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3" id="book-a-lesson">
                    <h3 class="m-0 fw-bolder">Book a lesson</h3>
                    <div class="btn btn-light-primary h-35px py-2" id="seeAllTimesBtn">
                        See all times
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-lg-4">
                        <div class="lesson-calender card mb-4 mb-xl-6 px-2 pxl-lg-6">
                            <div class="month_name">{{ now()->format('F Y') }}</div>

                            <div class="schedule_calender">
                                <div class="all_seven_days">
                                    <div class="day_name">Su</div>
                                    <div class="day_name">Mo</div>
                                    <div class="day_name">Tu</div>
                                    <div class="day_name">We</div>
                                    <div class="day_name">Th</div>
                                    <div class="day_name">Fr</div>
                                    <div class="day_name">Sa</div>
                                </div>
                                <div class="week_days">
                                    @php
                                        $currentDate = now();
                                        $currentDate->firstOfMonth();
                                        $startingDay = $currentDate->dayOfWeek;
                                        $daysInMonth = $currentDate->daysInMonth;
                                        $currentDay = now()->day;
                                        $date_extra_class = '';
                                    @endphp

                                    @for ($i = 0; $i < $startingDay; $i++)
                                        <div class="blank"></div>
                                    @endfor

                                    @for ($i = 1; $i <= $daysInMonth; $i++)
                                        @php
                                            if ($i < 10) {
                                                $j = '0' . $i;
                                            } else {
                                                $j = $i;
                                            }

                                            $dateformat = now()->format('Y-m-') . $j;
                                            $tutor_shift_date_format = now()->format('m/' . $j . '/Y');
                                        @endphp



                                        <div class="day_date {{ $i == $currentDay ? 'current_day' : '' }} 
                                        @forelse ($tutor_shifts as $shifts) @if ($shifts->shift_date == $tutor_shift_date_format) shift_available @else @endif @empty @endforelse"
                                            data-date="{{ $j }}" onclick="showShiftsAndchedules(this)"
                                            data-tutid="{{ $tutor_id }}">
                                            {{ $i }}</div>
                                    @endfor
                                </div>
                            </div>
                        </div>



                        <div class="card px-8 py-8 mb-4 mb-xl-6">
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
                        @forelse ($booked_shifts_today_full_data as $shift_item)
                            <div class="schedule_results">
                                @php
                                    $shiftData = json_decode($shift_item->shift_time);
                                    $shiftValues = [];

                                    foreach ($shiftData as $shift_item) {
                                        $shiftValues[] = $shift_item;
                                    }
                                    $firstValue = reset($shiftValues);
                                    $lastValue = \Carbon\Carbon::createFromFormat('g:iA', end($shiftValues))
                                        ->addHour()
                                        ->format('g:iA');
                                    $totalItems = count($shiftValues);
                                @endphp

                                <div class="schedule_res_time">
                                    {{ now()->format('F') }} <span class="date_span">{{ now()->format('d') }}</span>,
                                    {{ now()->format('Y') }} - <span class="available_times">{{ $totalItems }}</span>
                                    <span>available time(s)</span>
                                </div>

                                <div class="lessons-with">Lessons with {{ $tutor_fname }}</div>
                                <div class="time_stamp">{{ now()->format('F') }} <span
                                        class="date_span">{{ now()->format('d') }}</span>,
                                    {{ now()->format('Y') }} - <span class="time_upto">{{ $firstValue }} -
                                        {{ $lastValue }}</span>
                                </div>
                                <div class="typo">Private</div>
                                <hr>
                                <div class="available_shifts">
                                    @forelse ($shiftData as $shift_item)
                                        <div class="shift_data" onclick="bookSchedule('{{ $shift_item }}')">
                                            {{ $shift_item }}</div>
                                    @empty
                                    @endforelse
                                </div>
                            </div>
                        @empty
                            <div class="schedule_results">
                                <div class="schedule_res_time">
                                    {{ now()->format('F') }} <span class="date_span">{{ now()->format('d') }}</span>,
                                    {{ now()->format('Y') }}
                                    - <span class="available_times">0</span> <span>available time(s)</span>
                                </div>

                                <div class="lessons-with">Lessons with {{ $tutor_fname }}</div>
                                <div class="time_stamp">{{ now()->format('F') }} <span
                                        class="date_span">{{ now()->format('d') }}</span>,
                                    {{ now()->format('Y') }} - <span class="time_upto"></span>
                                </div>
                                <div class="typo d-none"></div>
                                <hr>
                                <div class="available_shifts"></div>
                            </div>
                        @endforelse

                        @include('userpanel.pages.tutor.book_schedule_student')

                        <div id="events-body" class="public-profile mt-5 pt-5"></div>
                    </div>
                </div>

                <hr>
                <h3 class="text-primary">Reviews</h3>

                <div class="reviews_holder">
                    @forelse ($reviews as $review)
                        <div class="d-flex flex-grow-1 mt-7">
                            <div class="symbol symbol-65px me-4 symbol-circle">
                                @forelse ($all_users as $user)
                                    @if ($user->id_check == $review->review_by)
                                        <img src="{{ $user->user_image }}" alt="Image" class="profile_img">
                                    @endif
                                @empty
                                @endforelse
                            </div>
                            <div class="d-flex flex-column mt-2">
                                <a href="#" class="text-gray-900 text-hover-primary fs-6 fw-bolder">
                                    @forelse ($all_users as $user)
                                        @if ($user->id_check == $review->review_by)
                                            {{ $user->fname }} {{ $user->lname }}
                                        @endif
                                    @empty
                                    @endforelse
                                </a>
                                <div class="d-flex flex-column gap-2">
                                    <div class="rating d-flex align-items-center gap-6 mb-3 flex-wrap">
                                        <div class="d-flex gap-2">
                                            @for ($i = 0; $i < $review->tot_rating; $i++)
                                                <i class="fa fa-star text-warning fs-2"></i>
                                            @endfor
                                            @for ($i = 0; $i < 5 - $review->tot_rating; $i++)
                                                <i class="fa fa-star text-dark fs-2"></i>
                                            @endfor
                                            <p class="m-0 fw-semibold text-gray-500 fs-6">{{ $review->tot_rating }}</p>
                                        </div>
                                        |
                                        <div class="d-flex align-items-center gap-2">
                                            <img src="/assets/media/svg/badge-success.svg" alt="">
                                            <h3 class="mb-0 fw-semibold text-gray-600 fs-6">{{ $review->badge_type }}</h3>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-gray-700">{{ $review->feedback }}</p>
                            </div>
                        </div>
                        <hr>
                    @empty
                        <h3 class="text-center font-weight-bold">No Reviews Yet!</h3>
                    @endforelse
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
            arrows: true,
            centerMode: true,
            centerPadding: '60px',
            slidesToShow: 2,
            slidesToScroll: 1,
            responsive: [{
                    breakpoint: 1350,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 2,
                        infinite: true,
                        dots: true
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




        $(document).ready(function() {

            $("#playButton").click(function() {
                $('.video-thumbnail').hide();
                // Get the video element
                var video = $("#myVideo")[0];

                // Play the video
                video.play();
            });
            $("#playButton2").click(function() {
                $('.video-thumbnail2').hide();
                // Get the video element
                var video = $("#myVideo2")[0];

                // Play the video
                video.play();
            });

        });
    </script>
@endsection
