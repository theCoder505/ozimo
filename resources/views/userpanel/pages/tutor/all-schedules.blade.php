@extends('userpanel.layout.app')

@section('title')
    Your All Schedules | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
@endsection


@section('content')
    <div class="container my-5 py-5">

        <div class="schedule_tabs">
            <div class="schedule_main_tab activated" data-id="todays-schedules" onclick="showSchedules(this)">Today</div>
            <div class="schedule_main_tab" data-id="all-time-schedules" onclick="showSchedules(this)">All Time</div>
        </div>

        <div id="events-body">
            <div class="event-container active" id="todays-schedules">
                <h3 class="fw-bolder text-gray-600 mb-4"> {{ \Carbon\Carbon::now()->format('F jS, Y') }} |
                    {{ $todays_total_schedules }} available schedule(s)</h3>
                @forelse ($todays_schedules as $item)
                    <div class="card schedule-lesson-card mb-4 mb-xl-6">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                            <div>
                                <h4 class="text-dark fw-bolder">{{ $item->title }} II <span><span class="capitalize">
                                            {{ $item->type }} </span> Lesson </span> </h4>
                                <h5 class="m-0 text-primary">{{ $item->topic }}</h5>
                                <h5 class="m-0 text-primary"></h5>
                            </div>
                            <h4 class="text-gray-500 fw-normal">
                                {{ \Carbon\Carbon::parse($item->shedule_date)->format('F jS, Y') }} I
                                {{ $item->lesson_time }} Minutes</h4>
                        </div>
                        <hr class="my-6 text-gray-400">
                        <div class="d-flex justify-content-between align-items-center private-footer flex-wrap gap-4">
                            <a href="#" class="teachers">
                                <img src="../assets/media/avatars/300-3.jpg" class="h-40px rounded-pill" alt="">
                            </a>
                            {{-- @if ($item->meeting_status != 'pending')
                                <div class="d-flex gap-2">
                                    <div class="btn status offline bg-success text-light">Completed</div>
                                </div>
                            @else
                                <div class="d-flex gap-2">
                                    <a target="_blank" href="/video-call/{{ $item->shedule_token }}"
                                        class="btn btn-light-primary h-35px py-2">Join Now</a>
                                    <button class="btn btn-light h-35px py-2" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_new_card">Cancel</button>
                                </div>
                            @endif --}}
                        </div>
                        <div class="d-flex justify-content-between align-items-center public-footer">
                            <div class="d-flex gap-3 align-items-center">
                                <i class="bi bi-clock-fill fs-2"></i>
                                <span class="fs-5 text-gray-600">Multiple times available</span>
                            </div>
                            <button class="btn btn-icon btn-light-primary h-40px w-40px rounded-pill" data-bs-toggle="modal"
                                data-bs-target="#kt_schedule_available_time">
                                <img src="../assets/media/svg/arr003-primary.svg" alt="">
                            </button>
                        </div>
                    </div>
                @empty
                @endforelse
            </div>



            <div class="event-container" id="all-time-schedules">
                @forelse ($all_schedules as $item)
                    <div class="card schedule-lesson-card mb-4 mb-xl-6">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                            <div>
                                <h4 class="text-dark fw-bolder">{{ $item->title }} II <span><span class="capitalize">
                                            {{ $item->type }} </span> Lesson </span> </h4>
                                <h5 class="m-0 text-primary">{{ $item->topic }}</h5>
                                <h5 class="m-0 text-primary"></h5>
                            </div>
                            <h4 class="text-gray-500 fw-normal">
                                {{ \Carbon\Carbon::parse($item->shedule_date)->format('F jS, Y') }} I
                                {{ $item->lesson_time }} Minutes</h4>
                        </div>
                        <hr class="my-6 text-gray-400">
                        <div class="d-flex justify-content-between align-items-center private-footer flex-wrap gap-4">
                            <a href="#" class="teachers">
                                <img src="../assets/media/avatars/300-3.jpg" class="h-40px rounded-pill" alt="">
                            </a>
                            {{-- @if ($item->meeting_status != 'pending')
                                <div class="d-flex gap-2">
                                    <div class="btn status offline bg-success text-light">Completed</div>
                                </div>
                            @else
                                <div class="d-flex gap-2">
                                    <a target="_blank" href="/video-call/{{ $item->shedule_token }}"
                                        class="btn btn-light-primary h-35px py-2">Join Now</a>
                                    <button class="btn btn-light h-35px py-2" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_new_card">Cancel</button>
                                </div>
                            @endif --}}

                        </div>
                        <div class="d-flex justify-content-between align-items-center public-footer">
                            <div class="d-flex gap-3 align-items-center">
                                <i class="bi bi-clock-fill fs-2"></i>
                                <span class="fs-5 text-gray-600">Multiple times available</span>
                            </div>
                            <button class="btn btn-icon btn-light-primary h-40px w-40px rounded-pill" data-bs-toggle="modal"
                                data-bs-target="#kt_schedule_available_time">
                                <img src="../assets/media/svg/arr003-primary.svg" alt="">
                            </button>
                        </div>
                    </div>
                @empty
                @endforelse

            </div>
        </div>
    </div>
@endsection


@section('customjs')
    <script>
        $(".schedules").addClass("header-menu-active");
        $(".schedules").addClass("active");
    </script>
@endsection
