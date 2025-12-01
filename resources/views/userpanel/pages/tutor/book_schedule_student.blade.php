<div class="modal fade" id="bookSchedule" tabindex="-1" aria-labelledby="bookScheduleLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="bookScheduleLabel">Lesson with {{ $tutor_fname }}</h5>
            </div>
            <div class="modal-body">
                <div class="timezone"></div>
                <div class="book_typo"></div>

                <div class="booking_form">
                    <form action="/ask-for-shedule" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mt-1">
                                <div class="form-group">
                                    <label for="">Time</label>
                                    <select name="available_time" id="select_time" class="form-control" required>
                                    </select>
                                </div>
                            </div>
                            <input type="hidden" name="tutor_id" value="{{ $tutor_id }}">
                            <input type="hidden" name="profile_uid" class="final_profile_uid" value="0">
                            <input type="hidden" name="course_sno" class="final_course_sno" value="0">
                            <input type="hidden" name="popup_typo" class="popup_typo">
                            <input type="hidden" name="shedule_date" class="shedule_date"
                                value="{{ now()->format('m/d/Y') }}">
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

                        @if (Cookie::get('logger_type') == 'kids')
                            <div class="select_tutors">
                                <p class="select_tutors_title">Choose Your Profile</p>
                                <div class="available_tutors">
                                    @forelse ($my_kids_profiles as $kids_profile)
                                        <div class="tutor_item profile_item" data-profileuid="{{ $kids_profile->profile_uid }}"
                                            onclick="selectProfile(this)">
                                            <img src="{{ $kids_profile->profileimg }}" alt="" class="course_item_img">
                                            <div class="tutor_name" style="grid-column: span 4">{{ $kids_profile->profilefname }}</div>
                                        </div>
                                    @empty
                                        No Profiles Yet!
                                    @endforelse
                                </div>
                            </div>
                        @endif


                        <div class="select_tutors">
                            <p class="select_tutors_title">Select Course</p>
                            <div class="available_tutors">
                                @forelse ($all_courses as $course_item)
                                    <div class="tutor_item course_item" data-course_serial="{{ $course_item->sno }}"
                                        onclick="selectCourse(this)">

                                        <img src="{{ $course_item->image }}" alt="" class="course_item_img">
                                        <div class="tutor_name">{{ $course_item->title }}</div>
                                        <a target="_blank"
                                            href="/student/enroll-particular-course/{{ $course_item->sno }}"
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

                        <button type="submit" class="btn reserve_btn">Reserve</button>
                        <button type="button" class="btn w-100 btn-danger cancel_book_btn"
                            onclick="cancelBooking()">Cancel</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
