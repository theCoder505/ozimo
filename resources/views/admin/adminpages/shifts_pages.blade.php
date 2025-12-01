@extends('admin.layouts.app')

@section('title')
    Set shifts for tutors | {{ $appname }}
@endsection

@section('content')
    <style>
        .user_image {
            width: 65px;
            height: 65px;
            border-radius: 50%;
        }

        .btn-warning {
            background: orange;
        }

        .btn-primary {
            background: #1cb7c7 !important;
        }
    </style>
    <div class="main-content">
        <div class="section__content section__content--p30">
            <div class="container-fluid">



                @if (session()->has('alertMsg'))
                    <div class="alert text-center alert-{{ session()->get('type') }} alert-dismissible fade show"
                        role="alert">
                        {{ session()->get('alertMsg') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <h2 class="mb-2 mb-md-4 text-center title">
                    Shifts Of {{ now()->format('F') }}
                </h2>

                <div class="all_time_data">
                    @php
                        $currentMonth = now()->month;
                        $currentYear = now()->year;
                        $currentDate = now();
                        
                        $firstDayOfMonth = \Carbon\Carbon::create($currentYear, $currentMonth, 1);
                        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $currentDate->format('m'), $currentDate->format('Y'));
                        $numberOfWeeks = ceil($daysInMonth / 7);
                        $activeWeekIndex = ceil($currentDate->format('d') / 7);
                    @endphp

                    <div class="all_weeks">
                        <div class="weeks_grid">
                            @for ($week = 1; $week <= $numberOfWeeks; $week++)
                                <div class="week_name {{ $week == $activeWeekIndex ? ' active_week' : '' }}" data-id="week{{ $week }}" onclick="showSpecWeekData(this)">
                                    {{ $week }}<sup>th</sup> Week
                                </div>
                            @endfor
                        </div>
                    </div>

                    <div class="week week1 {{ 1 == $activeWeekIndex ? '' : 'd-none' }}">
                        <div class="tabular_format">
                            @for ($day = 0; $day < 7; $day++)
                                <div class="spec_day_shifts">
                                    <div class="day_bold_name">{{ $firstDayOfMonth->format('l, j M') }}</div>

                                    <div class="all_sifts_time_container">
                                        <form action="/admin/spec-day-shift" method="POST">
                                            @csrf
                                            <input type="hidden" name="date_value"
                                                value="{{ $firstDayOfMonth->format('m/d/Y') }}">

                                            @for ($i = 0; $i < 24; $i++)
                                                @php
                                                    $hour = $i % 12;
                                                    $hour = $hour === 0 ? 12 : $hour;
                                                    $period = $i < 12 ? 'AM' : 'PM';
                                                    $shiftId = 'shift' . $i;
                                                    $value = $hour . ':00' . $period;
                                                    $checked_type = '';
                                                @endphp

                                                @forelse ($shifts_data as $item)
                                                    @php
                                                        if ($item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                                            $shift_time = $item->shift_time;
                                                            $shift_time_array = json_decode($shift_time);
                                                            // Check if the current $value is in the $shift_time_array
                                                            $checked_type = in_array($value, $shift_time_array) ? 'checked' : '';
                                                        }
                                                    @endphp
                                                @empty
                                                @endforelse

                                                <div class="check_box_container">
                                                    <input type="checkbox" name="shift[]"
                                                        id="{{ $firstDayOfMonth . $shiftId }}" value="{{ $value }}"
                                                        class="d-none" {{ $checked_type }}>
                                                    <label for="{{ $firstDayOfMonth . $shiftId }}"
                                                        class="shift_title">{{ $value }}</label><br>
                                                </div>
                                            @endfor

                                            <div class="check_box_container">
                                                <button type="submit" class="add_shift_btn">Confirm Shifts</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @php
                                    // Move to the next day
                                    $firstDayOfMonth->addDay();
                                @endphp
                            @endfor
                        </div>
                    </div>

                    <div class="week week2 {{ 2 == $activeWeekIndex ? '' : 'd-none' }}">
                        <div class="tabular_format">
                            @for ($day = 6; $day < 13; $day++)
                                <div class="spec_day_shifts">
                                    <div class="day_bold_name">{{ $firstDayOfMonth->format('l, j M') }}</div>
                                    <div class="all_sifts_time_container">
                                        <form action="/admin/spec-day-shift" method="POST">
                                            @csrf
                                            <input type="hidden" name="date_value"
                                                value="{{ $firstDayOfMonth->format('m/d/Y') }}">

                                            @for ($i = 0; $i < 24; $i++)
                                                @php
                                                    $hour = $i % 12;
                                                    $hour = $hour === 0 ? 12 : $hour;
                                                    $period = $i < 12 ? 'AM' : 'PM';
                                                    $shiftId = 'shift' . $i;
                                                    $value = $hour . ':00' . $period;
                                                    $checked_type = '';
                                                @endphp

                                                @forelse ($shifts_data as $item)
                                                    @php
                                                        if ($item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                                            $shift_time = $item->shift_time;
                                                            $shift_time_array = json_decode($shift_time);
                                                            // Check if the current $value is in the $shift_time_array
                                                            $checked_type = in_array($value, $shift_time_array) ? 'checked' : '';
                                                        }
                                                    @endphp
                                                @empty
                                                @endforelse

                                                <div class="check_box_container">
                                                    <input type="checkbox" name="shift[]"
                                                        id="{{ $firstDayOfMonth . $shiftId }}" value="{{ $value }}"
                                                        class="d-none" {{ $checked_type }}>
                                                    <label for="{{ $firstDayOfMonth . $shiftId }}"
                                                        class="shift_title">{{ $value }}</label><br>
                                                </div>
                                            @endfor

                                            <div class="check_box_container">
                                                <button type="submit" class="add_shift_btn">Confirm Shifts</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @php
                                    // Move to the next day
                                    $firstDayOfMonth->addDay();
                                @endphp
                            @endfor
                        </div>
                    </div>

                    <div class="week week3 {{ 3 == $activeWeekIndex ? '' : 'd-none' }}">
                        <div class="tabular_format">
                            @for ($day = 13; $day < 20; $day++)
                                <div class="spec_day_shifts">
                                    <div class="day_bold_name">{{ $firstDayOfMonth->format('l, j M') }}</div>
                                    <div class="all_sifts_time_container">
                                        <form action="/admin/spec-day-shift" method="POST">
                                            @csrf
                                            <input type="hidden" name="date_value"
                                                value="{{ $firstDayOfMonth->format('m/d/Y') }}">

                                            @for ($i = 0; $i < 24; $i++)
                                                @php
                                                    $hour = $i % 12;
                                                    $hour = $hour === 0 ? 12 : $hour;
                                                    $period = $i < 12 ? 'AM' : 'PM';
                                                    $shiftId = 'shift' . $i;
                                                    $value = $hour . ':00' . $period;
                                                    $checked_type = '';
                                                @endphp

                                                @forelse ($shifts_data as $item)
                                                    @php
                                                        if ($item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                                            $shift_time = $item->shift_time;
                                                            $shift_time_array = json_decode($shift_time);
                                                            // Check if the current $value is in the $shift_time_array
                                                            $checked_type = in_array($value, $shift_time_array) ? 'checked' : '';
                                                        }
                                                    @endphp
                                                @empty
                                                @endforelse

                                                <div class="check_box_container">
                                                    <input type="checkbox" name="shift[]"
                                                        id="{{ $firstDayOfMonth . $shiftId }}" value="{{ $value }}"
                                                        class="d-none" {{ $checked_type }}>
                                                    <label for="{{ $firstDayOfMonth . $shiftId }}"
                                                        class="shift_title">{{ $value }}</label><br>
                                                </div>
                                            @endfor

                                            <div class="check_box_container">
                                                <button type="submit" class="add_shift_btn">Confirm Shifts</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @php
                                    // Move to the next day
                                    $firstDayOfMonth->addDay();
                                @endphp
                            @endfor
                        </div>
                    </div>

                    <div class="week week4 {{ 4 == $activeWeekIndex ? '' : 'd-none' }}">
                        <div class="tabular_format">
                            @for ($day = 20; $day < 27; $day++)
                                <div class="spec_day_shifts">
                                    <div class="day_bold_name">{{ $firstDayOfMonth->format('l, j M') }}</div>
                                    <div class="all_sifts_time_container">
                                        <form action="/admin/spec-day-shift" method="POST">
                                            @csrf
                                            <input type="hidden" name="date_value"
                                                value="{{ $firstDayOfMonth->format('m/d/Y') }}">

                                            @for ($i = 0; $i < 24; $i++)
                                                @php
                                                    $hour = $i % 12;
                                                    $hour = $hour === 0 ? 12 : $hour;
                                                    $period = $i < 12 ? 'AM' : 'PM';
                                                    $shiftId = 'shift' . $i;
                                                    $value = $hour . ':00' . $period;
                                                    $checked_type = '';
                                                @endphp

                                                @forelse ($shifts_data as $item)
                                                    @php
                                                        if ($item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                                            $shift_time = $item->shift_time;
                                                            $shift_time_array = json_decode($shift_time);
                                                            // Check if the current $value is in the $shift_time_array
                                                            $checked_type = in_array($value, $shift_time_array) ? 'checked' : '';
                                                        }
                                                    @endphp
                                                @empty
                                                @endforelse

                                                <div class="check_box_container">
                                                    <input type="checkbox" name="shift[]"
                                                        id="{{ $firstDayOfMonth . $shiftId }}"
                                                        value="{{ $value }}" class="d-none" {{ $checked_type }}>
                                                    <label for="{{ $firstDayOfMonth . $shiftId }}"
                                                        class="shift_title">{{ $value }}</label><br>
                                                </div>
                                            @endfor

                                            <div class="check_box_container">
                                                <button type="submit" class="add_shift_btn">Confirm Shifts</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @php
                                    // Move to the next day
                                    $firstDayOfMonth->addDay();
                                @endphp
                            @endfor
                        </div>
                    </div>

                    <div class="week week5 {{ 5 == $activeWeekIndex ? '' : 'd-none' }}">
                        <div class="tabular_format">
                            @for ($day = 28; $day < date('t'); $day++)
                                <div class="spec_day_shifts">
                                    <div class="day_bold_name">{{ $firstDayOfMonth->format('l, j M') }}</div>
                                    <div class="all_sifts_time_container">
                                        <form action="/admin/spec-day-shift" method="POST">
                                            @csrf
                                            <input type="hidden" name="date_value"
                                                value="{{ $firstDayOfMonth->format('m/d/Y') }}">

                                            @for ($i = 0; $i < 24; $i++)
                                                @php
                                                    $hour = $i % 12;
                                                    $hour = $hour === 0 ? 12 : $hour;
                                                    $period = $i < 12 ? 'AM' : 'PM';
                                                    $shiftId = 'shift' . $i;
                                                    $value = $hour . ':00' . $period;
                                                    $checked_type = '';
                                                @endphp

                                                @forelse ($shifts_data as $item)
                                                    @php
                                                        if ($item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                                            $shift_time = $item->shift_time;
                                                            $shift_time_array = json_decode($shift_time);
                                                            // Check if the current $value is in the $shift_time_array
                                                            $checked_type = in_array($value, $shift_time_array) ? 'checked' : '';
                                                        }
                                                    @endphp
                                                @empty
                                                @endforelse

                                                <div class="check_box_container">
                                                    <input type="checkbox" name="shift[]"
                                                        id="{{ $firstDayOfMonth . $shiftId }}"
                                                        value="{{ $value }}" class="d-none" {{ $checked_type }}>
                                                    <label for="{{ $firstDayOfMonth . $shiftId }}"
                                                        class="shift_title">{{ $value }}</label><br>
                                                </div>
                                            @endfor

                                            <div class="check_box_container">
                                                <button type="submit" class="add_shift_btn">Confirm Shifts</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                @php
                                    // Move to the next day
                                    $firstDayOfMonth->addDay();
                                @endphp
                            @endfor
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>




    <script>
        $(".shiftsactivity").addClass("active");

        // let table = new DataTable('#usersList');
    </script>
@endsection
