@extends('userpanel.layout.app')

@section('title')
    Private Profile | {{ $appname }}
@endsection

@section('customcss')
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
                <h1 class="text-center fw-bold fs-2hx mb-10">Welcome to {{ $appname }}, {{ $item->fname }}
                    {{ $item->lname }}!</h1>
                <div class="row">
                    <div class="col-lg-4 col-md-5 col-12">
                        <div class="card bublic-profile mb-4 mb-xl-6">
                            @if ($item->online_status == 'online')
                                <div class="status offline bg-success">Online</div>
                            @else
                                <div class="status offline bg-danger">Offline</div>
                            @endif

                            <div class="d-flex justify-content-center align-items-center mt-5">
                                <form action="/tutor/update-profile-picture" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="profile-img">
                                        {{-- <img src="/assets/media/flags/united-states.svg" alt="" class="rounded-pill flag"> --}}
                                        @if ($item->user_image != '')
                                            <img src="{{ $item->user_image }}" class="img-fluid rounded-pill profile_image"
                                                alt="">
                                        @else
                                            <img src="/assets/media/avatars/300-2.jpg"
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
                            <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
                                <img src="/assets/media/svg/badge-success.svg" alt="">
                                <h3 class="mb-0 fw-bolder text-dark">{{ $item->fname }} {{ $item->lname }}</h3>
                            </div>
                            <h4 class="text-gray-400 fw-semibold m-0 text-center mb-3">{{ $item->email }}</h4>
                            <div class="rating d-flex align-items-center gap-3 justify-content-center">
                                <div class="d-flex gap-2">
                                    <i class="bi bi-star-fill text-warning fs-2"></i>
                                    <i class="bi bi-star-fill text-warning fs-2"></i>
                                    <i class="bi bi-star-fill text-warning fs-2"></i>
                                    <i class="bi bi-star-fill text-warning fs-2"></i>
                                </div>
                                <p class="m-0 fw-semibold text-gray-500 fs-5">{{ $item->tot_rating }}</p>
                            </div>
                            <div class="d-flex justify-content-center align-items-center gap-3 mt-7 mb-3">
                                <a href="/tutor/setting#change-password" class="btn w-125px btn-success h-35px py-2">Edit
                                    Profile</a>
                                <a href="/tutor/setting" class="btn w-125px btn-dark h-35px py-2">Setting</a>
                            </div>
                            <hr class="text-gray-400 mt-5">
                            <a href="#" class="button mt-3 fw-semibold">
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
                        <div class="card call-history mb-4 mb-xl-6">
                            <h4>My Chat</h4>
                            <a href="/chat" class="button">
                                <img src="/assets/media/svg/chat.svg" alt="">
                                View Message
                            </a>
                        </div>


                        <div class="card call-history mb-4 mb-xl-6">
                            <h3 class="m-0 fw-bolder">Schedule a lesson</h3>
                            <div class="lesson-calender card mb-4 mb-xl-6 px-2 pxl-lg-6">
                                <div class="shedule_form">
                                    <form action="/tutor/shedule-a-lesson" method="post">
                                        @csrf
                                        <div class="form-group mb-5">
                                            <b>Shedule Date:</b>
                                            <input type="date" name="shedule_date" required
                                                value="{{ now()->format('Y-m-d') }}" class="form-control"
                                                onchange="fetchSpecificShifts(this)">
                                        </div>


                                        <b>Select Shift:</b>
                                        <div class="px-3 mt-2">
                                            <div class="row shift_time mb-5 select_shift_times">
                                                @if ($booked_shifts_today != null)
                                                    @forelse (json_decode($booked_shifts_today) as $time)
                                                        <div class="col-md-4 form-check shifting_time">
                                                            <input type="checkbox" name="shift_time[]"
                                                                id="{{ $time }}" class="form-check-input"
                                                                value="{{ $time }}" checked>
                                                            <label for="{{ $time }}" class="shift_select px-2">
                                                                {{ $time }}
                                                            </label>
                                                        </div>
                                                    @empty
                                                    @endforelse
                                                @else
                                                    No Shift's Yet! Set from <a href="/tutor/shifts">Shifts</a> page.
                                                @endif
                                            </div>
                                        </div>


                                        <b>Lesson Type:</b>
                                        <div class="px-3 mt-2">
                                            <div class="row shift_time mb-5">
                                                <div class="col-md-6 form-check shifting_time">
                                                    <input type="radio" name="lesson_type" id="group"
                                                        class="form-check-input" value="group" checked>
                                                    <label for="group" class="px-2 shift_select">
                                                        Group lessons
                                                    </label>
                                                </div>
                                                <div class="col-md-6 form-check shifting_time">
                                                    <input type="radio" name="lesson_type" id="private"
                                                        class="form-check-input" value="private">
                                                    <label for="private" class="px-2 shift_select">
                                                        Private lessons
                                                    </label>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="form-group mb-5">
                                            <b>Lesson Time:</b>
                                            <select name="lesson_time" id="" class="form-control" required>
                                                <option value="15">15 Minutes</option>
                                                <option value="30">30 Minutes</option>
                                                <option value="45">45 Minutes</option>
                                                <option value="60">60 Minutes</option>
                                                <option value="75">75 Minutes</option>
                                                <option value="90">90 Minutes</option>
                                                <option value="105">105 Minutes</option>
                                                <option value="120">120 Minutes</option>
                                            </select>
                                        </div>

                                        <div class="form-group mb-5">
                                            <b>Shedule Title:</b>
                                            <input type="text" name="shedule_title" required id=""
                                                class="form-control">
                                        </div>
                                        <div class="form-group mb-5">
                                            <b>Shedule Topic:</b>
                                            <input type="text" name="shedule_Topic" required id=""
                                                class="form-control">
                                        </div>

                                        <button type="submit" class="btn btn-primary px-6 w-100 create_schedule"
                                            @if ($booked_shifts_today == null) disabled @endif>Create</button>
                                    </form>
                                </div>
                            </div>
                        </div>



                    </div>
                    <div class="col-lg-8 col-md-7 col-12">
                        <div class="card mb-4 mb-xl-6">
                            <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                                data-bs-target="#kt_account_notifications" aria-expanded="true"
                                aria-controls="kt_account_notifications">
                                <div class="card-title m-0">
                                    <h3 class="fw-bold m-0">Settings</h3>
                                </div>
                            </div>
                            <div id="kt_account_settings_notifications" class="collapse show">
                                <form method="POST" action="/tutor/update-settings-info">
                                    @csrf
                                    <div class="card-body border-top px-9 pt-3 pb-4">
                                        <div class="table-responsive">
                                            <table class="table table-row-dashed border-gray-300 align-middle gy-6">
                                                <tbody class="fs-6 fw-semibold">
                                                    <tr>
                                                        <td>Notifications</td>
                                                        <td class="w-125px">
                                                            <div class="form-check form-check-solid">
                                                                <input class="form-check-input" type="checkbox"
                                                                    value="email" id="kt_settings_notification_email"
                                                                    name="notification_status[]"
                                                                    @if (in_array('email', json_decode($item->notification_status))) checked="checked" @endif
                                                                    data-kt-check="true"
                                                                    data-kt-check-target="[data-kt-settings-notification=email]">
                                                                <label class="form-check-label ps-2"
                                                                    for="kt_settings_notification_email">Email</label>
                                                            </div>
                                                        </td>
                                                        <td class="w-125px">
                                                            <div class="form-check form-check-solid">
                                                                <input class="form-check-input" type="checkbox"
                                                                    value="phone" id="kt_settings_notification_phone"
                                                                    name="notification_status[]"
                                                                    @if (in_array('phone', json_decode($item->notification_status))) checked="checked" @endif
                                                                    data-kt-check="true"
                                                                    data-kt-check-target="[data-kt-settings-notification=phone]">
                                                                <label class="form-check-label ps-2"
                                                                    for="kt_settings_notification_phone">Phone</label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Status</td>
                                                        <td class="w-125px">
                                                            <div class="form-check form-check-solid">
                                                                <input class="form-check-input" name="online_status"
                                                                    type="radio" value="online"
                                                                    id="kt_settings_notification_online"
                                                                    @if ($item->online_status == 'online') checked="checked" @endif>
                                                                <label class="form-check-label ps-2"
                                                                    for="kt_settings_notification_email">Online</label>
                                                            </div>
                                                        </td>
                                                        <td class="w-125px">
                                                            <div class="form-check form-check-solid">
                                                                <input class="form-check-input" name="online_status"
                                                                    type="radio" value="offline"
                                                                    id="kt_settings_notification_offline"
                                                                    @if ($item->online_status == 'offline') checked="checked" @endif>
                                                                <label class="form-check-label ps-2"
                                                                    for="kt_settings_notification_phone">Offline</label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Reviews</td>
                                                        <td class="w-125px">
                                                            <div class="form-check form-check-solid">
                                                                <input class="form-check-input" name="review_status"
                                                                    type="radio" value="yes"
                                                                    id="kt_settings_notification_online"
                                                                    @if ($item->reviews_status == 'yes') checked="checked" @endif>
                                                                <label class="form-check-label ps-2"
                                                                    for="kt_settings_notification_email">Yes</label>
                                                            </div>
                                                        </td>
                                                        <td class="w-125px">
                                                            <div class="form-check form-check-solid">
                                                                <input class="form-check-input" name="review_status"
                                                                    type="radio" value="no"
                                                                    id="kt_settings_notification_offline"
                                                                    @if ($item->reviews_status == 'no') checked="checked" @endif>
                                                                <label class="form-check-label ps-2"
                                                                    for="kt_settings_notification_phone">No</label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>Display Badge on Profile</td>
                                                        <td class="w-125px">
                                                            <div class="form-check form-check-solid">
                                                                <input class="form-check-input" name="badge_status"
                                                                    type="radio"
                                                                    @if ($item->badge_status == 'yes') checked="checked" @endif
                                                                    value="yes" id="kt_settings_notification_online">
                                                                <label class="form-check-label ps-2"
                                                                    for="kt_settings_notification_email">Yes</label>
                                                            </div>
                                                        </td>
                                                        <td class="w-125px">
                                                            <div class="form-check form-check-solid">
                                                                <input class="form-check-input" name="badge_status"
                                                                    type="radio"
                                                                    @if ($item->badge_status == 'no') checked="checked" @endif
                                                                    value="no" id="kt_settings_notification_offline">
                                                                <label class="form-check-label ps-2"
                                                                    for="kt_settings_notification_phone">No</label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="card-footer d-flex justify-content-end py-6 px-9">
                                        <button type="button"
                                            class="btn btn-light btn-active-light-primary me-2">Discard</button>
                                        <button type="submit" class="btn btn-primary px-6">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="card mb-4 mb-xl-6">
                            <div class="card-header card-header-stretch pb-0">
                                <div class="card-title">
                                    <h3 class="m-0">Qualification</h3>
                                </div>
                                <div class="card-toolbar m-0 d-flex align-items-center">
                                    <button type="button" class="btn btn-light-primary py-1 h-35px"
                                        onclick="addUniversityDetails(this)">Add</button>
                                </div>
                            </div>
                            <div class="card-body pb-0">
                                <div class="row">

                                    @forelse ($qualification_data as $qualification_item)
                                        <div class="col-lg-6 col-md-12 col-sm-6 col-12 mb-4">
                                            <form action="/tutor/update-qualification" method="post">
                                                @csrf
                                                <input type="hidden" name="qualification_id"
                                                    value="{{ $qualification_item->sno }}">
                                                <input class="fw-bolder text-gray-900 mb-0 qualification_input"
                                                    name="major" placeholder="Type Your Major"
                                                    value="{{ $qualification_item->major }}">
                                                <input class="fw-semibold text-gray-400 mb-0 qualification_input"
                                                    name="university" placeholder="Type Your University"
                                                    value="{{ $qualification_item->university }}">
                                                <div class="input_editing">
                                                    <input class="fw-semibold text-primary profile_date_input"
                                                        name="starting_year" required placeholder="Starting Year"
                                                        value="{{ $qualification_item->starting_year }}"> -
                                                    <input class="fw-semibold text-primary profile_date_input"
                                                        name="ending_year" required placeholder="Ending Year"
                                                        value="{{ $qualification_item->ending_year }}">
                                                    <button type="submit"
                                                        class="btn btn-light-primary qualification_btn"> <i
                                                            class="fa fa-wrench"></i> </button>
                                                    <a href="/tutor/delete-qualification/{{ $qualification_item->sno }}"
                                                        class="btn btn-danger qualification_btn"> <i
                                                            class="fa fa-trash"></i> </a>
                                                </div>
                                            </form>
                                        </div>
                                    @empty
                                    @endforelse
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-12 mb-4 qualification_form d-none">
                                        <form action="/tutor/add-new-qualification" method="post">
                                            @csrf
                                            <div class="row">
                                                <div class="col-6">
                                                    <input type="text" class="form-control mb-5"
                                                        placeholder="ENTER YOUR MAJOR" required name="major">
                                                </div>
                                                <div class="col-6">
                                                    <input type="text" class="form-control mb-5"
                                                        placeholder="Name of University" required name="uni_name">
                                                </div>
                                                <div class="col-6">
                                                    <input type="text" class="form-control mb-5" name="start_year"
                                                        placeholder="Starting Year">
                                                </div>
                                                <div class="col-6">
                                                    <input type="text" class="form-control mb-5" name="end_year"
                                                        placeholder="Ending Year">
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-end">
                                                <button type="submit" class="btn btn-light-primary py-1 h-35px">
                                                    Add Qualification</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <form action="/tutor/update-profile-about-videos" method="post" enctype="multipart/form-data">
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



                                <div class="row mx-5">
                                    <div class="col-lg-6 col-md-12 col-sm-6 col-12">
                                        <div class="card overflow-hidden mb-4 mb-xl-6">
                                            <div class="bg-gray-400 w-100 h-300px">
                                                <video id="myVideo" class="w-100 h-100" controls oncontextmenu="return false;">
                                                    <source src="{{ $item->intro_video }}" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>

                                                <div class="video-thumbnail">
                                                    <div
                                                        class="position-absolute top-0 start-0 w-100 h-300px d-flex justify-content-center align-items-center">
                                                        @if ($item->user_image != '')
                                                            <img src="{{ $item->user_image }}"
                                                                class="img-fluid image-fit" alt="">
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

                                            <div class="form-group">
                                                <h4 class="text-gray-600 text-center my-5">View Tutor Introduction </h4>
                                                <input type="file" name="intro_video_update" id=""
                                                    class="form-control" accept="video/*" onchange="detectVideoLength(this)">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-6 col-12">
                                        <div class="card overflow-hidden mb-4 mb-xl-6">
                                            <div class="bg-gray-400 w-100 h-300px">
                                                <video id="myVideo2" class="w-100 h-100" controls oncontextmenu="return false;">
                                                    <source src="{{ $item->demo_video }}" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>

                                                <div class="video-thumbnail2">
                                                    <div
                                                        class="position-absolute top-0 start-0 w-100 h-300px d-flex justify-content-center align-items-center">
                                                        @if ($item->user_image != '')
                                                            <img src="{{ $item->user_image }}"
                                                                class="img-fluid image-fit" alt="">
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

                                            <div class="form-group">
                                                <h4 class="text-gray-600 text-center my-5">View Demo Class</h4>
                                                <input type="file" name="demo_video_update" id=""
                                                    class="form-control" accept="video/*" onchange="detectVideoLength(this)">
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-toolbar mb-5 d-flex justify-content-center">
                                    <button type="submit" class="btn btn-light-primary py-1 h-35px"> <i
                                            class="fa fa-wrench"></i> Update</button>
                                </div>

                            </div>

                        </form>

                        <div class="card mb-4 mb-xl-6">
                            <div class="card-header card-header-stretch pb-0">
                                <div class="card-title">
                                    <h3 class="m-0"><span class="d-none d-sm-inline-block">
                                            All Your Courses</h3>
                                </div>
                                <div class="card-toolbar m-0 d-flex align-items-center">
                                    <button class="btn btn-light-primary py-1 h-35px"
                                        onclick="popupAddCourse(this)">Add</button>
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
                                                    <button class="btn button text-center text-gray-600 bg-gray-200 w-100"
                                                        onclick="updateCourse({{ $course_item->sno }})"><i
                                                            class="fa fa-wrench"></i> UPDATE COURSE
                                                    </button>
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

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <h3 class="m-0 fw-bolder"> Lesson Schedules </h3>
                    <div class="btn btn-light-primary h-35px py-2" id="seeAllTimesBtn">
                        See all times
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-lg-12">
                        <div id="events-body"></div>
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




        <div class="modal fade" id="kt_modal_new_card" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered mw-650px">
                <div class="modal-content">
                    <div class="border-0 justify-content-end modal-header py-3">
                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                            <span class="svg-icon svg-icon-1">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                        transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                        transform="rotate(45 7.41422 6)" fill="currentColor" />
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="modal-body py-0 mt-0 scroll-y mx-5 mx-xl-15 my-7">
                        <form id="kt_modal_new_card_form" class="form" action="#">
                            <p class="fs-2 fw-bolder text-black text-center">Are you sure, you want to cancel this lesson
                            </p>
                            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4 cursor-pointer bg-light-danger">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-30px me-5">
                                        <img src="/assets/media/svg/block.svg" class="align-self-center" alt="">
                                    </div>
                                    <div class="text-danger fs-5 fw-semibold me-2">
                                        <span>Regarding Tutor Shift Cancellations</span>
                                        <span class="fw-semibold text-gray-800 d-block fs-7 mx-8 ms-0">
                                            If you are cancels their shift with less than 12 hours notice three or more
                                            times,
                                            they will be temporarily blocked from scheduling themselves for a period of 3
                                            days.
                                            <i class="bi bi-info-circle-fill text-primary fs-5"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center pt-5 gap-2">
                                <button type="submit" id="kt_modal_new_card_submit"
                                    class="btn px-3 btn-primary me-3 w-125px">
                                    <span class="indicator-label">Cancel Lesson</span>
                                    <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                                <button type="reset" id="kt_modal_new_card_cancel"
                                    class="btn px-3 btn-light w-125px">Not
                                    Now</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>








        <div class="modal fade" id="add_new_course" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="border-0 justify-content-end modal-header py-3">
                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                            <span class="svg-icon svg-icon-1">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                        transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                        transform="rotate(45 7.41422 6)" fill="currentColor" />
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="modal-body py-0 mt-0 scroll-y mx-5 mx-xl-15 my-7">
                        <form action="/tutor/add-new-course" method="post" enctype="multipart/form-data">
                            @csrf
                            <h3 class="text-center my-3 font-weight-bold">Add New Course</h3>
                            <div class="form-group mb-5">
                                <label for="course_image">
                                    <img src="/assets/media/courses/bg-1.jpg" alt=""
                                        class="course_img profile_image">
                                </label>
                                <input type="file" class="form-control" accept="image/*" id="course_image"
                                    name="course_image" required onchange="showCourseImage(this)">
                            </div>
                            <div class="form-group mb-5">
                                <input type="text" class="form-control" name="course_title" required
                                    placeholder="Course Title">
                            </div>
                            <div class="form-group mb-5">
                                <textarea id="" class="form-control" rows="10" placeholder="Course Overview" name="course_overview"></textarea>
                            </div>
                            <div class="form-group mb-5">
                                <textarea id="" class="form-control" rows="3" placeholder="Course Syllabus" maxlength="500"
                                    name="course_syllabus"></textarea>
                            </div>
                            <div class="form-group mb-5">
                                <textarea id="" class="form-control" rows="3" placeholder="Course Short Description" maxlength="200"
                                    name="course_short_desc"></textarea>
                            </div>
                            <button type="submit" class="btn btn-light-primary btn-lg"> Add New Course </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>





        <div class="modal fade" id="update_course" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="border-0 justify-content-end modal-header py-3">
                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                            <span class="svg-icon svg-icon-1">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                        transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                        transform="rotate(45 7.41422 6)" fill="currentColor" />
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="modal-body py-0 mt-0 scroll-y mx-5 mx-xl-15 my-7">
                        <form action="/tutor/update-course" method="post" enctype="multipart/form-data">
                            @csrf
                            <h3 class="text-center my-3 font-weight-bold">Update Course</h3>
                            <input type="hidden" name="course_serial" class="course_serial">
                            <div class="form-group mb-5">
                                <label for="course_image">
                                    <img src="/assets/media/courses/bg-1.jpg" alt=""
                                        class="course_img profile_image update_course_image">
                                </label>
                                <input type="file" class="form-control" accept="image/*" id="course_image"
                                    name="course_image" onchange="showCourseImage(this)">
                            </div>
                            <div class="form-group mb-5">
                                <label class="font-weight-bold">Course Title:</label>
                                <input type="text" class="form-control update_course_title" name="course_title"
                                    required placeholder="Course Title">
                            </div>
                            <div class="form-group mb-5">
                                <label class="font-weight-bold">Course Overview:</label>
                                <textarea id="" class="form-control update_course_overview" rows="10" placeholder="Course Overview"
                                    name="course_overview"></textarea>
                            </div>
                            <div class="form-group mb-5">
                                <label class="font-weight-bold">Course Syllabus:</label>
                                <textarea id="" class="form-control update_course_syllabus" rows="3" placeholder="Course Syllabus"
                                    maxlength="500" name="course_syllabus"></textarea>
                            </div>
                            <div class="form-group mb-5">
                                <label class="font-weight-bold">Course Short Description:</label>
                                <textarea id="" class="form-control update_course_short_desc" rows="3"
                                    placeholder="Course Short Description" maxlength="200" name="course_short_desc"></textarea>
                            </div>
                            <button type="submit" class="btn btn-light-primary py-1 h-35px"> <i
                                    class="fa fa-wrench"></i> Update Course</button>
                        </form>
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



        $(".profile").addClass("header-menu-active");
        $(".profile").addClass("active");
    </script>
@endsection
