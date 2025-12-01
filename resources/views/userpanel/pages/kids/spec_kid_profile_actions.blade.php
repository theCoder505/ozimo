@extends('userpanel.layout.app')

@section('title')
    {{ $profilefname }} Profile Details | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">
    <link rel="stylesheet" href="//cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <style>
        .create_profile_first_step {
            background: #ffffff;
        }

        .add_user_img {
            cursor: pointer;
            width: 200px;
            height: 200px;
            margin: 0px auto;
            display: block;
        }

        .centered_inputs {
            display: flex;
            justify-content: center;
            align-items: center;
            grid-gap: 2rem;
            height: auto;
            margin-top: 3rem;
        }
    </style>
@endsection


@section('content')
    @forelse ($parentData as $item)
        <div class="main-container">
            <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">
            <img src="/assets/media/shape/sign-2.svg" class="sign-bg-2" alt="">
            <img src="/assets/media/shape/sign-3.svg" class="sign-bg-3" alt="">




            <div class="container my-5 py-5">
                <h1 class="text-center font-weight-bold mb-5">{{ $profilefname }}'s Alltime Bookings </h1>

                <div class="schedule_table">
                    <table id="bookings_requests" class="display">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Booking UID</th>
                                <th>Duration</th>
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
                                    <td>{{ $item->booking_unique_id }}</td>
                                    <td>{{ $item->duration }} Minutes</td>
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
                                            <a target="_blank" href="/video-call/{{ $item->booking_unique_id }}"
                                                class="btn btn-sm btn-dark py-1 h-35px">Join Meeting</a>
                                        @elseif ($item->status == 'started')
                                            <a target="_blank" href="/video-call/{{ $item->booking_unique_id }}"
                                                class="btn btn-sm btn-dark py-1 h-35px">Join Meeting</a>
                                        @elseif($item->status == 'rated')
                                            <a href="/student/review-tutor/{{ $item->shedule_of_user_id }}/{{ $item->booking_unique_id }}"
                                                class="btn btn-sm btn-warning py-1 h-35px">Reviewed</a>
                                        @else
                                            <a href="/student/review-tutor/{{ $item->shedule_of_user_id }}/{{ $item->booking_unique_id }}"
                                                class="btn btn-sm btn-success py-1 h-35px">Review Tutor</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                            @endforelse
                        </tbody>
                    </table>
                </div>


            </div>



            <div class="container">
                <div class="minutes_used_vs_remaining">
                    <div class="left_used_minutes">
                        <div class="used_title">Used Minutes: {{ $used_duration }}Mints <small class="text-sm text-warning">[Current Week (Sun - Sat)]</small> </div>
                    </div>
                    <div class="right_used_minutes">
                        <div class="used_title">Remaining Minutes: {{$remaining}}Mints <small class="text-sm text-warning">[Current Week (Sun - Sat)]</small> </div>
                    </div>
                </div>
            </div>



            <div class="container my-5 py-5">
                @include('userpanel.pages.kids.call_history_component')
            </div>


            <div class="container my-5 py-5">
                <h1 class="text-center font-weight-bold mb-5">Enrolled Courses </h1>
                <div class="all_enrolled_courses">
                    @forelse ($courses as $course => $times)
                        <div class="enroll_course_item">
                            <div class="course_title">{{ $course }}</div>
                            <div class="enroll_times">{{ $times }} Times</div>
                        </div>
                    @empty
                        <p>No enrolled courses found.</p>
                    @endforelse
                </div>
            </div>


        </div>

        </div>


    @empty
    @endforelse
@endsection


@section('customjs')
    <script src="//cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script>
        $(".footer").remove();
        let table = new DataTable('#bookings_requests');
    </script>
@endsection
