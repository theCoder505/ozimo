@extends('userpanel.layout.app')

@section('title')
    Your favourites | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
@endsection


@section('content')
    @forelse ($data as $item)
        <div class="main-container">
            <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">


            <div class="container py-10">
                <h3 class="mb-5 fs-2 text-black fw-bolder">Welcome Back!</h3>

                <div class="row">


                    <div class="col-md-4">
                        <div class="short_info">
                            <div class="img_part">
                                <img src="{{ $item->user_image }}" alt="" class="tutor_image">
                            </div>
                            <div class="tutor_name_part">
                                <div class="main_name">Tutor {{ $item->fname }}</div>
                                <div class="timespan">{{ now('UTC')->format('g:i A') }} GMT</div>
                                <a href="/tutor/private-profile" class="tutor_profile_link">View profile</a>
                            </div>
                        </div>


                        <div class="notification_part">
                            @if ($item->online_status == 'online')
                                <div class="online_offline_btn bg-success"></div>
                            @else
                                <div class="online_offline_btn bg-danger"></div>
                            @endif

                            <div class="d-flex justify-content-center align-items-center mt-5">
                                <form action="/tutor/update-profile-picture" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="profile-img">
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


                        <div class="notification_part">
                            <h3 class="mb-5 fs-2 text-black fw-bolder"> <i class="fa fa-bell bell_icon"
                                    aria-hidden="true"></i> Your Notifications</h3>

                            <div class="dashboard_notifications">
                                @forelse ($notifications as $notify_item)
                                    <div class="notification_item">
                                        <div class="notify_text">{{ $notify_item->message }}</div>
                                        <div class="notify_time">
                                            {{ \Carbon\Carbon::parse($notify_item->time)->format('F j, Y') }}
                                        </div>
                                    </div>
                                @empty
                                    <div class="notification_item">No notifications yet!</div>
                                @endforelse
                            </div>
                        </div>



                    </div>



                    <div class="col-md-8">
                        <div class="card mb-4 mb-xl-6">
                            <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                                data-bs-target="#kt_account_notifications" aria-expanded="true"
                                aria-controls="kt_account_notifications">
                                <div class="card-title m-0">
                                    <h3 class="fw-bold m-0">Today's events</h3>
                                </div>
                            </div>

                            <div class="all_events">

                                @forelse ($todays_bookings as $booking_item)
                                    <div class="event_item">
                                        <div class="event_title">
                                            @if ($booking_item->type == 'Group')
                                                Group Lesson With Students
                                            @else
                                                {{ $booking_item->type }} Lesson with
                                                @forelse ($all_users as $users)
                                                    @if ($users->id_check == $booking_item->booker_id)
                                                        {{ $users->fname }}
                                                    @endif
                                                @empty
                                                @endforelse
                                            @endif
                                        </div>

                                        <div class="time_frame">
                                            <div class="start_time">
                                                {{ \Carbon\Carbon::parse($booking_item->shift_time)->format('g:iA') . ' - ' . $booking_item->duration . ' minutes' }}
                                            </div>
                                            <a href="/tutor/bookings" class="see_details">Details</a>
                                        </div>
                                    </div>
                                @empty
                                    <div class="event_title">No events today </div>
                                @endforelse
                            </div>
                        </div>



                        <div class="card mb-4 mb-xl-6">
                            <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                                data-bs-target="#kt_account_notifications" aria-expanded="true"
                                aria-controls="kt_account_notifications">
                                <div class="card-title m-0">
                                    <h3 class="fw-bold m-0">Tomorrow's events</h3>
                                </div>
                            </div>

                            <div class="all_events">

                                @forelse ($tomorrows_bookings as $booking_item)
                                    <div class="event_item">
                                        <div class="event_title">
                                            @if ($booking_item->type == 'Group')
                                                Group Lesson With Students
                                            @else
                                                {{ $booking_item->type }} Lesson with
                                                @forelse ($all_users as $users)
                                                    @if ($users->id_check == $booking_item->booker_id)
                                                        {{ $users->fname }}
                                                    @endif
                                                @empty
                                                @endforelse
                                            @endif
                                        </div>
                                        <div class="time_frame">
                                            <div class="start_time">
                                                {{ \Carbon\Carbon::parse($booking_item->shift_time)->format('g:iA') . ' - ' . $booking_item->duration . ' minutes' }}
                                            </div>
                                            <a href="/tutor/bookings" class="see_details">Details</a>
                                        </div>
                                    </div>
                                @empty
                                    <div class="event_title">No events tomorrow </div>
                                @endforelse
                            </div>
                        </div>



                        <div class="card mb-4 mb-xl-6">
                            <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                                data-bs-target="#kt_account_notifications" aria-expanded="true"
                                aria-controls="kt_account_notifications">
                                <div class="card-title m-0">
                                    <h3 class="fw-bold m-0">Past Lessons</h3>
                                </div>
                            </div>

                            <div class="all_events">
                                @forelse ($older_bookings as $older_booking_item)
                                    <div class="event_item">
                                        <div class="event_title">
                                            @if ($older_booking_item->type == 'Group')
                                                Group Lesson With Students
                                            @else
                                                {{ $older_booking_item->type }} Lesson with
                                                @forelse ($all_users as $users)
                                                    @if ($users->id_check == $older_booking_item->booker_id)
                                                        {{ $users->fname }}
                                                    @endif
                                                @empty
                                                @endforelse
                                            @endif
                                        </div>
                                        <div class="time_frame">
                                            <div class="start_time">
                                                {{ \Carbon\Carbon::parse($older_booking_item->shift_time)->format('g:iA') . ' - ' . $older_booking_item->duration . ' minutes' }}
                                            </div>
                                            <a href="/tutor/bookings" class="see_details">Details</a>
                                        </div>
                                    </div>
                                @empty
                                    <div class="event_title">No Bookings </div>
                                @endforelse

                                <div class="text-center">
                                    <a href="/tutor/bookings">See All</a>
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
    </script>
@endsection
