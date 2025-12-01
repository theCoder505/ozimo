@extends('userpanel.layout.app')

@section('title')
    All Schedule Requests | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="//cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
@endsection




@section('content')
    <div class="container my-5 py-5">
        <h1 class="text-center font-weight-bold mb-5">Your Schedule Requests</h1>

        <div class="schedule_table">
            <table id="schedules_requests" class="display">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Schedule UID</th>
                        <th>Duration</th>
                        <th>Lesson Type</th>
                        <th>Shift Time</th>
                        <th>Asking Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($asking_shedules as $uniquekey => $item)
                        <tr>
                            <td>{{ $uniquekey + 1 }}</td>
                            <td>{{ $item->shedule_unique_id }}</td>
                            <td>{{ $item->duration }} Minutes</td>
                            <td>
                                {{ $item->notes }}
                            </td>
                            <td>
                                {{ $item->shift_time }}
                            </td>
                            <td>
                                {{ \Carbon\Carbon::parse($item->asking_date)->format('F jS, Y') }}
                            </td>
                            <td>{{ $item->status }}</td>
                            <td>
                                @if ($item->status == 'pending')
                                    <a data-href="/student/remove-my-shedule/{{ $item->sno }}"
                                        class="btn btn-light-primary py-1 h-35px" onclick="cancel_request(this)"> <i class="fa fa-trash"></i> Cancel</a>
                                @else
                                    <button class="btn btn-dark py-1 h-35px">Approved</button>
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
        $(".schedule-requests").addClass("header-menu-active");
        $(".schedule-requests").addClass("active");

        let table = new DataTable('#schedules_requests');
    </script>
@endsection
