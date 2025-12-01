
        <div class="modal fade" id="kt_schedule_available_time" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered mw-650px">
                <div class="modal-content">
                    <div class="border-0 justify-content-end modal-header py-3">
                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                            <span class="svg-icon svg-icon-1">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                        transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                        transform="rotate(45 7.41422 6)" fill="currentColor" />
                                </svg>
                            </span>
                        </div>
                    </div>


                    <div class="modal-body py-0 mt-0 scroll-y mx-5 mx-xl-10 my-7">
                        <form id="kt_modal_new_card_form" class="form" action="#">
                            <div
                                class="d-flex align-items-center gap-6 flex-wrap justify-content-center text-center text-sm-start justify-content-lg-start ">
                                <img src="/assets/media/avatars/300-1.jpg" class="h-125px w-125px rounded-pill shadow"
                                    alt="">
                                <div>
                                    <p class="fs-2 fw-bolder text-black mb-0">Private lesson with Teacher Linda</p>
                                    <p class="fs-3 fw-normal text-primary">Book/Topic: IELTS Speaking Part 1 </p>
                                    <p class="fs-4 fw-normal text-gray-500 m-0">Nov 12, 2023 I 12:30 AM - 2:00 AM </p>
                                </div>
                            </div>
                            <div class="row mt-10">
                                <div class="mb-5 col-lg-5">
                                    <label class=" required mb-2 fw-semibold fs-6">Time</label>
                                    <select name="country" aria-label="Select a time" data-control="select2"
                                        data-placeholder="--- Select Time ---"
                                        class="form-select form-select-lg fw-semibold">
                                        <option value="">--- Select Time ---</option>
                                        <option value="AF">3:30 pm</option>
                                        <option value="AX">4:30 pm</option>
                                        <option value="AL">9:30 pm</option>
                                        <option value="DZ">11:00 pm</option>
                                    </select>
                                </div>
                                <div class="mb-5 col-lg-7">
                                    <label class=" required mb-2 fw-semibold fs-6">Duration</label>
                                    <select name="country" aria-label="Select a duration" data-control="select2"
                                        data-placeholder="--- Select Minutes ---"
                                        class="form-select form-select-lg fw-semibold">
                                        <option value="">--- Select Minutes ---</option>
                                        <option value="AF">30 minutes</option>
                                        <option value="AX">1 hour</option>
                                    </select>
                                </div>
                                <div class="col-lg-12 mb-6">
                                    <label class=" required mb-2 fw-semibold fs-6">Description</label>
                                    <textarea type="text" placeholder="About lesson..." name="Description" autocomplete="off"
                                        class="form-control h-100px bg-transparent" id="" cols="30" rows="10"></textarea>
                                </div>
                            </div>
                            <div class="text-center pt-5 gap-2">
                                <button type="submit" id="kt_modal_new_card_submit"
                                    class="btn px-3 btn-light-primary me-3 w-125px">
                                    <span class="indicator-label">Reserve</span>
                                    <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                </button>
                                <button type="reset" id="kt_modal_new_card_cancel"
                                    class="btn px-3 btn-light btn-outline w-125px">Back</button>
                            </div>
                            <hr class="my-10">
                            <p class="text-gray-500 text-center fs-4">In case of an emergency, please cancel at least 24
                                hours
                                in advance to have your minutes returned to you.</p>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="shedulepoup" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered mw-650px">
                <div class="modal-content">
                    <div class="border-0 justify-content-end modal-header py-3">
                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                            <span class="svg-icon svg-icon-1">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                        transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                    <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                        transform="rotate(45 7.41422 6)" fill="currentColor" />
                                </svg>
                            </span>
                        </div>
                    </div>


                    <div class="modal-body py-0 mt-0 scroll-y mx-5 mx-xl-10 my-7">
                        <center>
                            <h1 class="font-weight-bold mb-4">Book A Shedule</h1>
                        </center>

                        <h3 class="mb-3 shedule_title"></h3>
                        <h3 class="mb-3 shedule_topic"></h3>
                        <h3 class="mb-3 shedule_duration"></h3>

                        <form action="/book-shedule" method="post">
                            @csrf
                            <input type="hidden" class="lesson_serial" name="shedule_sno">
                            <input type="hidden" class="duration" name="duration">


                            <h4 class="m-0 fs-4 text-black fw-bolder mt-6">Select lesson <span
                                    class="text-gray-500 fw-semibold"></span></h4>
                            <div class="row mt-3">
                                <div class="mb-5 col-12">
                                    <select name="lesson_type" aria-label="Select a time" data-control="select2"
                                        data-placeholder="--- Select lesson ---"
                                        class="form-select form-select-lg fw-semibold" required>
                                        <option value="">--- Select lesson ---</option>
                                        <option value="healthy">Healthy Mind, Healthy Body</option>
                                        <option value="ielts">IELTS Speaking Part 1</option>
                                        <option value="basic_conversation">Basic Conversation Topics</option>
                                    </select>
                                </div>
                            </div>

                            <h4 class="m-0 fs-4 text-black fw-bolder mt-3">Available Shifts Today</h4>
                            <div class="px-3 mt-2">
                                <div class="row shift_time mb-5">
                                    @if ($booked_shifts_today != null)
                                        @forelse (json_decode($booked_shifts_today) as $time)
                                            <div class="col-md-4 form-check shifting_time">
                                                <input type="checkbox" name="shift_time[]" id="{{ $time }}"
                                                    class="form-check-input" value="{{ $time }}" checked>
                                                <label for="{{ $time }}" class="shift_select px-2">
                                                    {{ $time }}
                                                </label>
                                            </div>
                                        @empty
                                        @endforelse
                                    @else
                                        <div class="btn btn-outline-danger px-5">No Shift's Yet!</div>
                                    @endif
                                </div>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button class="btn btn-primary">Schedule</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>