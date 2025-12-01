@extends('userpanel.layout.app')

@section('title')
    Your Bookings | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="//cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
@endsection




@section('content')
    <div class="container my-5 py-5">
        <h1 class="text-center font-weight-bold mb-5">Your Bookings</h1>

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
                                @if ($item->type == 'healthy')
                                    Healthy Mind, Healthy Body
                                @elseif ($item->type == 'ielts')
                                    IELTS Speaking Part 1
                                @elseif ($item->type == 'basic_conversation')
                                    Basic Conversation Topics
                                @else
                                    {{ $item->selected_course }}
                                @endif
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
                                @if ($item->status == 'pending' || $item->status == 'started')
                                    <a target="_blank" href="/conference/{{ $item->booking_unique_id }}"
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
@endsection


@section('customjs')
    <script src="//cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script>
        $(".bookings").addClass("active");
        $(".bookings").addClass("header-menu-active");
        let table = new DataTable('#bookings_requests');
    </script>
@endsection
