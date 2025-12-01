@extends('userpanel.layout.app')

@section('title')
    Your All Bookings | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="//cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <style>
        .small_text {
            font-size: 0.95rem;
            white-space: nowrap;
        }
    </style>
@endsection




@section('content')
    <div class="container my-5 py-5">
        <h1 class="text-center font-weight-bold mb-5">Your All Bookings</h1>

        <div class="schedule_table">
            <table id="bookings_requests" class="display">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NAME</th>
                        <th>Profile</th>
                        <th>Booking UID</th>
                        <th>User Type</th>
                        <th>Asked Duration</th>
                        <th>Class Taken</th>
                        <th>Selected Course</th>
                        <th>Lesson Date</th>
                        <th>Shift Time</th>
                        <th>Booked At</th>
                        <th>Start</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $uniquekey => $item)
                        <tr>
                            <td>{{ $uniquekey + 1 }}</td>
                            <td>
                                @if ($item->kids_profile_uid != null)
                                    @forelse ($kids_data as $kid_item)
                                        @if ($kid_item->profile_uid == $item->kids_profile_uid)
                                            {{ $kid_item->profilefname }}
                                        @endif
                                    @empty
                                    @endforelse
                                @else
                                    @forelse ($users_data as $user_item)
                                        @if ($user_item->id_check == $item->booker_id)
                                            {{ $user_item->fname }}
                                        @endif
                                    @empty
                                    @endforelse
                                @endif
                            </td>





                            <td>
                                @if ($item->kids_profile_uid != null)
                                    @forelse ($kids_data as $kid_item)
                                        @if ($kid_item->profile_uid == $item->kids_profile_uid)
                                            <img src="{{ $kid_item->profileimg }}" alt="" class="profile_image">
                                        @endif
                                    @empty
                                    @endforelse
                                @else
                                    @forelse ($users_data as $user_item)
                                        @if ($user_item->id_check == $item->booker_id)
                                            <a href="/student-public-profile/{{ $user_item->id_check }}">
                                                <img src="{{ $user_item->user_image }}" alt=""
                                                    class="profile_image">
                                            </a>
                                        @endif
                                    @empty
                                    @endforelse
                                @endif
                            </td>





                            <td>{{ $item->booking_unique_id }}</td>
                            <td>
                                @if ($item->kids_profile_uid == null)
                                    Student
                                @else
                                    Kids
                                @endif
                            </td>

                            <td>{{ $item->duration }} Minutes</td>
                            <td>{{ $item->meeting_time }} Minutes</td>
                            <td>
                                {{ $item->selected_course }}
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->asking_date)->format('F jS, Y') }}
                            </td>
                            <td>
                                <button class="shift_btn">
                                    {{ $item->shift_time }}
                                </button>
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->created_at)->format('F jS, Y') }}
                            </td>
                            <td>
                                @if ($item->status == 'pending')
                                    <a target="_blank" href="/conference/{{ $item->booking_unique_id }}"
                                        class="btn btn-dark py-1 h-35px">Start</a>
                                @elseif($item->status == 'started')
                                    <a target="_blank" href="/conference/{{ $item->booking_unique_id }}"
                                        class="btn btn-warning py-1 h-35px">Ongoing</a>
                                @elseif($item->status == 'absent')
                                    <div class="btn btn-primary py-1 h-35px"> <span class="small_text">Student Absent</span>
                                    </div>
                                @elseif($item->status == 'autoend')
                                    <div class="btn btn-danger py-1 h-35px"> <span class="small_text">You Absent</span>
                                    </div>
                                @else
                                    <div class="btn btn-success py-1 h-35px">Completed</div>
                                @endif
                            </td>
                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>


    </div>
@endsection


@section('customjs')
    <script src="//cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script>
        $(".bookings").addClass("header-menu-active");
        $(".bookings").addClass("active");

        let table = new DataTable('#bookings_requests');
    </script>
@endsection
