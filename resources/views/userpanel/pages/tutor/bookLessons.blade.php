@extends('userpanel.layout.app')

@section('title')
    Book A Lesson | {{ $appname }}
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
                <h3 class="mb-5 fs-2 text-black fw-bolder">Book A Schedule</h3>

                <div class="calender_container">
                    <div class="lesson-calender card mb-4 mb-xl-6 px-2 pxl-lg-6">
                        <div class="month_name">{{ now()->format('F Y') }}</div>

                        <div class="book_schedule_calender">
                            <div class="all_seven_days">
                                <div class="book_day_name">Su</div>
                                <div class="book_day_name">Mo</div>
                                <div class="book_day_name">Tu</div>
                                <div class="book_day_name">We</div>
                                <div class="book_day_name">Th</div>
                                <div class="book_day_name">Fr</div>
                                <div class="book_day_name">Sa</div>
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



                                    <div class="book_day_date {{ $i == $currentDay ? 'book_current_day' : '' }}"
                                        data-date="{{ $j }}" onclick="openBookingPopup(this)">
                                        <span>{{ $i }}</span>
                                    </div>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>












        {{-- pop up  --}}
        <div class="modal fade" id="bookSchedule" tabindex="-1" aria-labelledby="bookScheduleLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="bookScheduleLabel">Schedule A Lesson</h5>
                    </div>
                    <div class="modal-body">
                        <div class="timezone"></div>
                        <div class="book_typo">Group</div>

                        <div class="booking_form">
                            <form action="/ask-for-shedule" method="post">
                                @csrf

                                <input type="hidden" name="tutor_id" class="final_tutor_id">
                                <input type="hidden" name="course_sno" class="final_course_sno">
                                <input type="hidden" name="popup_typo" class="popup_typo">
                                <input type="hidden" name="shedule_date" class="shedule_date"
                                    value="{{ now()->format('m/d/Y') }}">


                                <div class="row">
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="">Time</label>
                                            <select name="available_time" id="select_time" class="form-control" required
                                                onchange="fetchSchedule(this)">
                                                <option value="0:00AM">Select Time</option>
                                                @for ($i = 0; $i < 24; $i++)
                                                    @php
                                                        $hour = $i % 12;
                                                        $hour = $hour === 0 ? 12 : $hour;
                                                        $period = $i < 12 ? 'AM' : 'PM';
                                                        $shiftId = 'shift' . $i;
                                                        $value = $hour . ':00' . $period;
                                                    @endphp
                                                    <option value="{{ $value }}">{{ $value }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>






                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="">Duration</label>
                                            <select name="duration" class="form-control" required>
                                                <option value="15">15 Minutes</option>
                                                <option value="30">30 Minutes</option>
                                                <option value="45">45 Minutes</option>
                                                <option value="60">60 Minutes</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>


                                <div class="select_tutors">
                                    <p class="select_tutors_title">Select Tutor</p>
                                    <div class="available_tutors select_from_tutors"></div>
                                </div>






                                <div class="select_tutors">
                                    <p class="select_tutors_title">Select Course</p>
                                    <div class="available_tutors">
                                        @forelse ($all_courses as $course_item)
                                            <div class="tutor_item course_item" data-course_serial="{{ $course_item->sno }}"
                                                onclick="selectCourse(this)">

                                                <img src="{{ $course_item->image }}" alt="" class="course_item_img">
                                                <div class="tutor_name">{{ $course_item->title }}</div>
                                                <a target="_blank" href="/student/enroll-particular-course/{{ $course_item->sno }}"
                                                    class="check_details">Check Details</a>
                                            </div>
                                        @empty
                                            No courses Yet!
                                        @endforelse
                                    </div>
                                </div>





                                <div class="form-group mt-5">
                                    <label for="">Notes for this lesson</label>
                                    <textarea name="notes_for_lesson" id="" class="form-control" rows="5"></textarea>
                                </div>

                                <button type="submit" class="btn reserve_btn" disabled>Reserve</button>
                                <button type="button" class="btn w-100 btn-danger cancel_book_btn"
                                    onclick="cancelBooking()">Cancel</button>
                            </form>
                        </div>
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

    <script>
        $(".book_schedule").addClass("header-menu-active");
        $(".book_schedule").addClass("active");
        $(".footer").remove();
    </script>
@endsection
