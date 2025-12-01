@extends('userpanel.layout.app')

@section('title')
    Schedule | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
@endsection


@section('content')


    <div class="container my-5 py-5">
        <h2 class="mb-2 mb-md-4 text-center title">
            Select Shifts For {{ now()->format('F') }}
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

            {{-- <div class="all_weeks">
                <div class="weeks_grid">
                    @for ($week = 1; $week <= $numberOfWeeks; $week++)
                        <div class="week_name {{ $week == $activeWeekIndex ? ' active_week' : '' }}"
                            data-id="week{{ $week }}" onclick="showSpecWeekData(this)">
                            {{ $week }}<sup>th</sup> Week
                        </div>
                    @endfor
                </div>
            </div> --}}



            <div class="week week1 {{ 1 == $activeWeekIndex ? '' : 'd-none' }}">
                <div class="tabular_format">


                    <div class="spec_day_shifts">
                        <div class="day_bold_name"></div>
                        @for ($i = 0; $i < 24; $i++)
                            @php
                                $hour = $i % 12;
                                $hour = $hour === 0 ? 12 : $hour;
                                $period = $i < 12 ? 'AM' : 'PM';
                                $shiftId = 'shift' . $i;
                                $value = $hour . ':00' . $period;
                            @endphp

                            @forelse ($shifts_data as $shiftkey => $item)
                                @php
                                    if ($item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                        $shift_time = $item->shift_time;
                                        $shift_time_array = json_decode($shift_time);
                                    }
                                @endphp
                            @empty
                            @endforelse

                            <div class="check_box_container">
                                {{ $value }}
                            </div>
                        @endfor
                        <div class="day_bold_name"></div>
                    </div>



                    @for ($day = 0; $day < 7; $day++)
                        <div class="spec_day_shifts">
                            <div class="day_bold_name">{{ $firstDayOfMonth->format('l, j M') }}</div>
                            <div class="all_sifts_time_container">
                                <form action="/tutor/book-spec-day-shift" method="POST">
                                    @csrf
                                    <input type="hidden" name="date_value" value="{{ $firstDayOfMonth->format('m/d/Y') }}">

                                    @for ($i = 0; $i < 24; $i++)
                                        @php
                                            $hour = $i % 12;
                                            $hour = $hour === 0 ? 12 : $hour;
                                            $period = $i < 12 ? 'AM' : 'PM';
                                            $shiftId = 'shift' . $i;
                                            $value = $hour . ':00' . $period;
                                            $checked_type = '';
                                            $available = 0;
                                            $shiftstotal = 0;
                                        @endphp

                                        @forelse ($shifts_data as $shiftkey => $item)
                                            @php
                                                if ($item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                                    $shift_time = $item->shift_time;
                                                    $shift_time_array = json_decode($shift_time);
                                                    // Check if the current $value is in the $shift_time_array
                                                    $available = in_array($value, $shift_time_array) ? '1' : 0;
                                                    $shiftstotal = $shiftkey + $shiftstotal + 1;
                                                }
                                            @endphp
                                        @empty
                                        @endforelse

                                        @forelse ($booked_shifts as $booked_item)
                                            @php
                                                if ($booked_item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                                    $booked_shift_time = $booked_item->shift_time;
                                                    $booked_shift_time_array = json_decode($booked_shift_time);
                                                    $checked_type = in_array($value, $booked_shift_time_array) ? 'checked' : '';
                                                }
                                            @endphp
                                        @empty
                                        @endforelse

                                        <div class="check_box_container">
                                            @if ($available == 1)
                                                <input type="checkbox" name="shift[]" id="{{ $firstDayOfMonth . $shiftId }}"
                                                    value="{{ $value }}" class="d-none" {{ $checked_type }}>
                                                <label for="{{ $firstDayOfMonth . $shiftId }}"
                                                    class="shift_title">{{ $value }}</label><br>
                                            @endif
                                        </div>
                                    @endfor
                                    @if ($shiftstotal > 0)
                                        <div class="check_box_container">
                                            <button type="submit" class="add_shift_btn">On Shift</button>
                                        </div>
                                    @endif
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


                    <div class="spec_day_shifts">
                        <div class="day_bold_name"></div>
                        @for ($i = 0; $i < 24; $i++)
                            @php
                                $hour = $i % 12;
                                $hour = $hour === 0 ? 12 : $hour;
                                $period = $i < 12 ? 'AM' : 'PM';
                                $shiftId = 'shift' . $i;
                                $value = $hour . ':00' . $period;
                            @endphp

                            @forelse ($shifts_data as $shiftkey => $item)
                                @php
                                    if ($item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                        $shift_time = $item->shift_time;
                                        $shift_time_array = json_decode($shift_time);
                                    }
                                @endphp
                            @empty
                            @endforelse

                            <div class="check_box_container">
                                {{ $value }}
                            </div>
                        @endfor
                        <div class="day_bold_name"></div>
                    </div>



                    @for ($day = 6; $day < 13; $day++)
                        <div class="spec_day_shifts">
                            <div class="day_bold_name">{{ $firstDayOfMonth->format('l, j M') }}</div>
                            <div class="all_sifts_time_container">
                                <form action="/tutor/book-spec-day-shift" method="POST">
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
                                            $available = 0;
                                            $shiftstotal = 0;
                                        @endphp

                                        @forelse ($shifts_data as $shiftkey => $item)
                                            @php
                                                if ($item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                                    $shift_time = $item->shift_time;
                                                    $shift_time_array = json_decode($shift_time);
                                                    // Check if the current $value is in the $shift_time_array
                                                    $available = in_array($value, $shift_time_array) ? '1' : 0;
                                                    $shiftstotal = $shiftkey + $shiftstotal + 1;
                                                }
                                            @endphp
                                        @empty
                                        @endforelse

                                        @forelse ($booked_shifts as $booked_item)
                                            @php
                                                if ($booked_item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                                    $booked_shift_time = $booked_item->shift_time;
                                                    $booked_shift_time_array = json_decode($booked_shift_time);
                                                    $checked_type = in_array($value, $booked_shift_time_array) ? 'checked' : '';
                                                }
                                            @endphp
                                        @empty
                                        @endforelse

                                        <div class="check_box_container">
                                            @if ($available == 1)
                                                <input type="checkbox" name="shift[]"
                                                    id="{{ $firstDayOfMonth . $shiftId }}" value="{{ $value }}"
                                                    class="d-none" {{ $checked_type }}>
                                                <label for="{{ $firstDayOfMonth . $shiftId }}"
                                                    class="shift_title">{{ $value }}</label><br>
                                            @endif
                                        </div>
                                    @endfor
                                    @if ($shiftstotal > 0)
                                        <div class="check_box_container">
                                            <button type="submit" class="add_shift_btn">On Shift</button>
                                        </div>
                                    @endif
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


                    <div class="spec_day_shifts">
                        <div class="day_bold_name"></div>
                        @for ($i = 0; $i < 24; $i++)
                            @php
                                $hour = $i % 12;
                                $hour = $hour === 0 ? 12 : $hour;
                                $period = $i < 12 ? 'AM' : 'PM';
                                $shiftId = 'shift' . $i;
                                $value = $hour . ':00' . $period;
                            @endphp

                            @forelse ($shifts_data as $shiftkey => $item)
                                @php
                                    if ($item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                        $shift_time = $item->shift_time;
                                        $shift_time_array = json_decode($shift_time);
                                    }
                                @endphp
                            @empty
                            @endforelse

                            <div class="check_box_container">
                                {{ $value }}
                            </div>
                        @endfor
                        <div class="day_bold_name"></div>
                    </div>



                    @for ($day = 13; $day < 20; $day++)
                        <div class="spec_day_shifts">
                            <div class="day_bold_name">{{ $firstDayOfMonth->format('l, j M') }}</div>
                            <div class="all_sifts_time_container">
                                <form action="/tutor/book-spec-day-shift" method="POST">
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
                                            $available = 0;
                                            $shiftstotal = 0;
                                        @endphp

                                        @forelse ($shifts_data as $shiftkey => $item)
                                            @php
                                                if ($item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                                    $shift_time = $item->shift_time;
                                                    $shift_time_array = json_decode($shift_time);
                                                    // Check if the current $value is in the $shift_time_array
                                                    $available = in_array($value, $shift_time_array) ? '1' : 0;
                                                    $shiftstotal = $shiftkey + $shiftstotal + 1;
                                                }
                                            @endphp
                                        @empty
                                        @endforelse

                                        @forelse ($booked_shifts as $booked_item)
                                            @php
                                                if ($booked_item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                                    $booked_shift_time = $booked_item->shift_time;
                                                    $booked_shift_time_array = json_decode($booked_shift_time);
                                                    $checked_type = in_array($value, $booked_shift_time_array) ? 'checked' : '';
                                                }
                                            @endphp
                                        @empty
                                        @endforelse

                                        <div class="check_box_container">
                                            @if ($available == 1)
                                                <input type="checkbox" name="shift[]"
                                                    id="{{ $firstDayOfMonth . $shiftId }}" value="{{ $value }}"
                                                    class="d-none" {{ $checked_type }}>
                                                <label for="{{ $firstDayOfMonth . $shiftId }}"
                                                    class="shift_title">{{ $value }}</label><br>
                                            @endif
                                        </div>
                                    @endfor
                                    @if ($shiftstotal > 0)
                                        <div class="check_box_container">
                                            <button type="submit" class="add_shift_btn">On Shift</button>
                                        </div>
                                    @endif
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


                    <div class="spec_day_shifts">
                        <div class="day_bold_name"></div>
                        @for ($i = 0; $i < 24; $i++)
                            @php
                                $hour = $i % 12;
                                $hour = $hour === 0 ? 12 : $hour;
                                $period = $i < 12 ? 'AM' : 'PM';
                                $shiftId = 'shift' . $i;
                                $value = $hour . ':00' . $period;
                            @endphp

                            @forelse ($shifts_data as $shiftkey => $item)
                                @php
                                    if ($item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                        $shift_time = $item->shift_time;
                                        $shift_time_array = json_decode($shift_time);
                                    }
                                @endphp
                            @empty
                            @endforelse

                            <div class="check_box_container">
                                {{ $value }}
                            </div>
                        @endfor
                        <div class="day_bold_name"></div>
                    </div>



                    @for ($day = 20; $day < 27; $day++)
                        <div class="spec_day_shifts">
                            <div class="day_bold_name">{{ $firstDayOfMonth->format('l, j M') }}</div>
                            <div class="all_sifts_time_container">
                                <form action="/tutor/book-spec-day-shift" method="POST">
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
                                            $available = 0;
                                            $shiftstotal = 0;
                                        @endphp

                                        @forelse ($shifts_data as $shiftkey => $item)
                                            @php
                                                if ($item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                                    $shift_time = $item->shift_time;
                                                    $shift_time_array = json_decode($shift_time);
                                                    // Check if the current $value is in the $shift_time_array
                                                    $available = in_array($value, $shift_time_array) ? '1' : 0;
                                                    $shiftstotal = $shiftkey + $shiftstotal + 1;
                                                }
                                            @endphp
                                        @empty
                                        @endforelse

                                        @forelse ($booked_shifts as $booked_item)
                                            @php
                                                if ($booked_item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                                    $booked_shift_time = $booked_item->shift_time;
                                                    $booked_shift_time_array = json_decode($booked_shift_time);
                                                    $checked_type = in_array($value, $booked_shift_time_array) ? 'checked' : '';
                                                }
                                            @endphp
                                        @empty
                                        @endforelse

                                        <div class="check_box_container">
                                            @if ($available == 1)
                                                <input type="checkbox" name="shift[]"
                                                    id="{{ $firstDayOfMonth . $shiftId }}" value="{{ $value }}"
                                                    class="d-none" {{ $checked_type }}>
                                                <label for="{{ $firstDayOfMonth . $shiftId }}"
                                                    class="shift_title">{{ $value }}</label><br>
                                            @endif
                                        </div>
                                    @endfor
                                    @if ($shiftstotal > 0)
                                        <div class="check_box_container">
                                            <button type="submit" class="add_shift_btn">On Shift</button>
                                        </div>
                                    @endif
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


                    <div class="spec_day_shifts">
                        <div class="day_bold_name"></div>
                        @for ($i = 0; $i < 24; $i++)
                            @php
                                $hour = $i % 12;
                                $hour = $hour === 0 ? 12 : $hour;
                                $period = $i < 12 ? 'AM' : 'PM';
                                $shiftId = 'shift' . $i;
                                $value = $hour . ':00' . $period;
                            @endphp

                            @forelse ($shifts_data as $shiftkey => $item)
                                @php
                                    if ($item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                        $shift_time = $item->shift_time;
                                        $shift_time_array = json_decode($shift_time);
                                    }
                                @endphp
                            @empty
                            @endforelse

                            <div class="check_box_container">
                                {{ $value }}
                            </div>
                        @endfor
                        <div class="day_bold_name"></div>
                    </div>



                    @for ($day = 28; $day < date('t'); $day++)
                        <div class="spec_day_shifts">
                            <div class="day_bold_name">{{ $firstDayOfMonth->format('l, j M') }}</div>
                            <div class="all_sifts_time_container">
                                <form action="/tutor/book-spec-day-shift" method="POST">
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
                                            $available = 0;
                                            $shiftstotal = 0;
                                        @endphp

                                        @forelse ($shifts_data as $shiftkey => $item)
                                            @php
                                                if ($item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                                    $shift_time = $item->shift_time;
                                                    $shift_time_array = json_decode($shift_time);
                                                    // Check if the current $value is in the $shift_time_array
                                                    $available = in_array($value, $shift_time_array) ? '1' : 0;
                                                    $shiftstotal = $shiftkey + $shiftstotal + 1;
                                                }
                                            @endphp
                                        @empty
                                        @endforelse

                                        @forelse ($booked_shifts as $booked_item)
                                            @php
                                                if ($booked_item->shift_date == $firstDayOfMonth->format('m/d/Y')) {
                                                    $booked_shift_time = $booked_item->shift_time;
                                                    $booked_shift_time_array = json_decode($booked_shift_time);
                                                    $checked_type = in_array($value, $booked_shift_time_array) ? 'checked' : '';
                                                }
                                            @endphp
                                        @empty
                                        @endforelse

                                        <div class="check_box_container">
                                            @if ($available == 1)
                                                <input type="checkbox" name="shift[]"
                                                    id="{{ $firstDayOfMonth . $shiftId }}" value="{{ $value }}"
                                                    class="d-none" {{ $checked_type }}>
                                                <label for="{{ $firstDayOfMonth . $shiftId }}"
                                                    class="shift_title">{{ $value }}</label><br>
                                            @endif
                                        </div>
                                    @endfor
                                    @if ($shiftstotal > 0)
                                        <div class="check_box_container">
                                            <button type="submit" class="add_shift_btn">On Shift</button>
                                        </div>
                                    @endif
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


@endsection


@section('customjs')
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>

    <script>
        $(".footer").remove();
        $(".shifts").addClass("header-menu-active");
        $(".shifts").addClass("active");
    </script>
@endsection
