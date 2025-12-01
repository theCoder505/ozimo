@extends('userpanel.layout.app')

@section('title')
    Schedule | {{ $appname }}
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
                <div class="row">
                    <div class="col-lg-10 offset-lg-1">
                        <div class="card p-md-10 p-8">
                            <form action="/ask-for-shedule" method="post">
                                @csrf
                                <h3 class="m-0 fs-2 text-black fw-bolder">Connect with {{ $item->fname }}
                                    {{ $item->lname }}</h3>

                                <input type="hidden" name="tutor_id" value="{{ $item->id_check }}">

                                <h4 class="m-0 fs-4 text-black fw-bolder mt-7">Date</h4>
                                <div class="row mt-3">
                                    <div class="mb-5 col-lg-6">
                                        <label class="mb-2 fw-semibold fs-6">Date</label>
                                        <div class="position-relative d-flex align-items-center">
                                            <input class="form-control pe-12" placeholder="MM/DD/YYYY" name="shedule_date"
                                                type="date" required />
                                            <i
                                                class="bi bi-calendar-date-fill position-absolute mx-4 end-0 fs-3 text-gray-500"></i>
                                        </div>
                                    </div>
                                    <div class="mb-5 col-lg-6">
                                        <label class="mb-2 fw-semibold fs-6">Duration</label>
                                        <select name="duration" aria-label="Select a duration" data-control="select2"
                                            data-placeholder="--- Select Minutes ---"
                                            class="form-select form-select-lg fw-semibold" required>
                                            <option value="">--- Select Minutes ---</option>
                                            <option value="15">15 Minutes</option>
                                            <option value="30">30 Minutes</option>
                                            <option value="45">45 Minutes</option>
                                            <option value="60">60 Minutes</option>
                                            <option value="75">75 Minutes</option>
                                            <option value="90">90 Minutes</option>
                                            <option value="105">105 Minutes</option>
                                            <option value="120">120 Minutes</option>
                                        </select>
                                    </div>
                                </div>


                                <h4 class="m-0 fs-4 text-black fw-bolder mt-6">Select lesson <span
                                        class="text-gray-500 fw-semibold">(optional)</span></h4>
                                <div class="row mt-3">
                                    <div class="mb-5 col-lg-6">
                                        <select name="lesson_type" aria-label="Select a time" data-control="select2"
                                            data-placeholder="--- Select lesson ---"
                                            class="form-select form-select-lg fw-semibold">
                                            <option value="">--- Select lesson ---</option>
                                            <option value="AF">Healthy Mind, Healthy Body</option>
                                            <option value="AX">IELTS Speaking Part 1</option>
                                            <option value="AL">Basic Conversation Topics</option>
                                        </select>
                                    </div>
                                </div>

                                <h4 class="m-0 fs-4 text-black fw-bolder mt-6">Time of day</h4>
                                <div class="mb-10 fv-row mt-4" data-kt-buttons="true">
                                    <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2 active">
                                        <input type="radio" class="btn-check" name="learn_goal" value="Evening" />
                                        <span>Evening</span>
                                    </label>
                                </div>


                                <h4 class="m-0 fs-4 text-black fw-bolder mt-3">Available times</h4>
                                <div class="mb-10 fv-row mt-4" data-kt-buttons="true">

                                    @if ($booked_shifts_today != null)
                                        @forelse (json_decode($booked_shifts_today) as $time)
                                            <label class="btn btn-light btn-outline mt-2 py-2 px-4 mb-2 me-2">
                                                <input type="radio" class="btn-check" name="available_time" value="{{ $time }}" />
                                                {{ $time }}
                                            </label>
                                        @empty
                                        @endforelse
                                    @endif
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button class="btn btn-primary">Schedule</button>
                                </div>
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
@endsection
