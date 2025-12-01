@extends('userpanel.layout.app')

@section('title')
    Rating | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    @forelse ($user_data as $item)
        <div class="main-container">
            <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">
            <img src="/assets/media/shape/sign-2.svg" class="sign-bg-2" alt="">

            <div class="container py-10">
                <div class="row">
                    <form action="/submit-rating-form" method="post">
                        @csrf
                        <div class="col-lg-8 offset-lg-2">
                            <div class="card">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <h3 class="text-dark m-0 fw-bolder ">Rate {{ $item->fname }} {{ $item->lname }}:
                                        </h3>
                                        <div class="rating d-flex align-items-center gap-3">
                                            <div class="d-flex gap-2 mx-8 me-0 rate_tutor"></div>
                                            <p class="m-0 fw-bolder text-gray-500 fs-5 star_num">{{ $tot_rating }}.0</p>
                                        </div>
                                    </div>

                                    <h3 class="text-dark m-0 fw-bolder mt-6 mb-2">Feedback</h3>

                                    <input type="hidden" name="user_id" value="{{ $item->id_check }}">
                                    <input type="hidden" name="booking_id" value="{{ $booking_id }}">
                                    <input type="hidden" name="tot_rating" class="tot_rating" value="{{ $tot_rating }}">
                                    <input type="hidden" name="badge_type" class="badge_type" value="{{ $badge_type }}">

                                    <textarea name="description" class="form-control h-100px" placeholder="Write a feedback over the class..." required>{{ $description }}</textarea>

                                    <h3 class="text-dark m-0 fw-bolder mt-9 mb-2 text-center">Select Badge</h3>
                                    <div
                                        class="d-flex justify-content-sm-between justify-content-center align-items-center flex-wrap gap-4">


                                        <div class="d-flex flex-column justify-content-center my-5 badge @if ($badge_type == 'Warm and friendly') selected @endif"
                                            data-id="Warm and friendly" onclick="badgeSelect(this)">
                                            <p class="text-gray-700 fs-5">Warm and friendly</p>
                                            <div class="d-flex justify-content-center gap-2">
                                                <div class="h-40px w-40px btn btn-icon border border-secondary"><img
                                                        src="/assets/media/svg/badge-gold.svg" alt=""></div>
                                                <div class="h-40px w-40px btn btn-icon border border-secondary"><img
                                                        src="/assets/media/svg/badge-silver.svg" alt=""></div>
                                            </div>
                                        </div>

                                        <div class="d-flex flex-column justify-content-center badge @if ($badge_type == 'Makes me laugh') selected @endif"
                                            data-id="Makes me laugh" onclick="badgeSelect(this)">
                                            <p class="text-gray-700 fs-5">Makes me laugh</p>
                                            <div class="d-flex justify-content-center gap-2">
                                                <div class="h-40px w-40px btn btn-icon border border-secondary"><img
                                                        src="/assets/media/svg/badge-gold.svg" alt=""></div>
                                                <div class="h-40px w-40px btn btn-icon border border-secondary"><img
                                                        src="/assets/media/svg/badge-silver.svg" alt=""></div>
                                            </div>
                                        </div>


                                        <div class="d-flex flex-column justify-content-center badge @if ($badge_type == 'Good listener') selected @endif"
                                            data-id="Good listener" onclick="badgeSelect(this)">
                                            <p class="text-gray-700 fs-5">Good listener</p>
                                            <div class="d-flex justify-content-center gap-2">
                                                <div class="h-40px w-40px btn btn-icon border border-secondary"><img
                                                        src="/assets/media/svg/badge-gold.svg" alt=""></div>
                                                <div class="h-40px w-40px btn btn-icon border border-secondary"><img
                                                        src="/assets/media/svg/badge-silver.svg" alt=""></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-center mt-9">
                                        <button type="submit" class="btn btn-primary-gradient w-200px">Submit</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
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
        var firstValue = Number($(".tot_rating").val());
        var prefilled_stars = '';
        var unprefilled_stars = '';
        for (let index = 0; index < firstValue; index++) {
            prefilled_stars += '<i class="bi bi-star-fill text-warning fs-1" onclick="rateTutor(' + (index + 1) + ')"></i>';
        }
        for (let j = firstValue; j < 5; j++) {
            unprefilled_stars += '<i class="bi bi-star text-warning fs-1" onclick="rateTutor(' + (j + 1) + ')"></i>';
        }
        $(".rate_tutor").html(prefilled_stars + unprefilled_stars);
    </script>
@endsection
