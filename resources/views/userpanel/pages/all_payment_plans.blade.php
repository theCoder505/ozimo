@extends('userpanel.layout.app')

@section('title')
    Explore Our Payment Plans | {{ $appname }}
@endsection


@section('content')
    <style>
        .payment_plans {
            margin: 5rem auto;
        }


        .card.payment-card:hover,
        .card.payment-card.activate_card {
            background: var(--other-orange-gradient, linear-gradient(90deg, #FBAF41 0%, #F04637 100%));
            cursor: pointer
        }

        .card.payment-card:hover .text-gray-500,
        .card.payment-card.activate_card .text-gray-500 {
            color: #000 !important;
        }

        .package_detail {
            display: flex;
            grid-gap: 1rem;
            color: #a1a5b7;
            font-size: 1.25rem;
            align-items: center;
        }

        .tick_box {
            width: 1.5rem;
            height: 1.5rem;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 50%;
            font-size: 1rem;
            background: var(--other-orange-gradient, linear-gradient(90deg, #F04637 0%, #FBAF41 100%));
        }

        .tick_box i {
            color: #fff;
        }


        .card.payment-card:hover .package_detail,
        .card.payment-card.activate_card .package_detail {
            color: #000;
        }

        .card.payment-card:hover .tick_box,
        .card.payment-card.activate_card .tick_box {
            background: #d34b26;
        }
    </style>

    <div class="choose-courses p-5 payment_plans">
        <div class="container">
            <h1>
                <img src="{{ $siteicon }}" alt="" class="build_plan">
                Find and build a payment plan that suits you
            </h1>

            <form action="/choosen-subscribe-plan" method="GET">
                @csrf
                <div class="row all_price_plans">
                    <div class="col-md-6">
                        <div class="left_step">
                            <img src="/assets/media/home/card.svg" class="h-25px" alt="">
                            Step 1:
                        </div>
                        <div class="how_many">How many hours would you like?</div>


                        <div class="plan_card">
                            <div class="first_part">
                                <div class="left_icon_part">
                                    <i class="fa fa-credit-card-alt credit_icon" aria-hidden="true"></i>
                                </div>
                                <div class="right_section">
                                    <div class="bold_select">
                                        Select Package
                                    </div>
                                    <div class="available_package">
                                        Private Lesson Available
                                    </div>
                                </div>
                            </div>

                            <div class="check_options">
                                @forelse ($plans_mints_30_packages_details as $item)
                                    <div class="form-group form_check_input selected_radio">
                                        <input type="radio" name="per_hour_per_week" class="form-check-input"
                                            id="option1" onclick="selectPackage(this)" checked value="30mints">
                                        <label for="option1" class="spec_label_text">
                                            30 Minutes Lessons / Week
                                        </label>
                                    </div>
                                @empty
                                @endforelse
                                @forelse ($plans_1hrs_packages_details as $item)
                                    <div class="form-group form_check_input">
                                        <input type="radio" name="per_hour_per_week" class="form-check-input"
                                            id="option2" onclick="selectPackage(this)" value="1hrs">
                                        <label for="option2" class="spec_label_text">
                                            1 Hour Lessons / Week
                                        </label>
                                    </div>
                                @empty
                                @endforelse
                                @forelse ($plans_1AndHalfhrs_packages_details as $item)
                                    <div class="form-group form_check_input">
                                        <input type="radio" name="per_hour_per_week" class="form-check-input"
                                            id="option3" onclick="selectPackage(this)" value="1.5hrs">
                                        <label for="option3" class="spec_label_text">
                                            1.5 Hours Lessons / Week
                                        </label>
                                    </div>
                                @empty
                                @endforelse
                                @forelse ($plans_2hrs_packages_details as $item)
                                    <div class="form-group form_check_input">
                                        <input type="radio" name="per_hour_per_week" class="form-check-input"
                                            id="option4" onclick="selectPackage(this)" value="2hrs">
                                        <label for="option4" class="spec_label_text">
                                            2 Hours Lessons / Week
                                        </label>
                                    </div>
                                @empty
                                @endforelse
                                @forelse ($plans_5hrs_packages_details as $item)
                                    <div class="form-group form_check_input">
                                        <input type="radio" name="per_hour_per_week" class="form-check-input"
                                            id="option5" onclick="selectPackage(this)" value="5hrs">
                                        <label for="option5" class="spec_label_text">
                                            5 Hours Lessons / Week
                                        </label>
                                    </div>
                                @empty
                                @endforelse
                            </div>
                        </div>
                    </div>


                    <div class="col-md-6">
                        <div class="left_step">
                            <img src="/assets/media/home/card.svg" class="h-25px" alt="">
                            Step 2:
                        </div>
                        <div class="how_many">How often you will reniew your plan?</div>

                        <div class="plan_card">
                            <div class="plan_details plan_option_30">
                                <div class="form-group selected_radio" onclick="selectRenewal(this)">
                                    <input type="radio" name="reniwel_type" class="form-check-input" id="monthly"
                                        checked value="monthly">
                                    <label for="monthly" class="left_right_combo">
                                        <div class="choose_option">Every Month</div>
                                        <div class="amount_data"> <span class="monthly_price">{{ $monthly_cost }}</span>€ /
                                            monthly</div>
                                        <div class="details" onclick="checkDetails(this)" data-id="monthly">
                                            Check Details
                                        </div>
                                    </label>
                                </div>
                                <div class="form-group" onclick="selectRenewal(this)">
                                    <input type="radio" name="reniwel_type" class="form-check-input" id="quartely"
                                        value="quarterly">
                                    <label for="quartely" class="left_right_combo">
                                        <div class="choose_option">quarterly</div>
                                        <div class="amount_data"> <span
                                                class="quartely_price">{{ $quarterly_cost }}</span>€ / quarterly</div>
                                        <div class="details" onclick="checkDetails(this)" data-id="quarterly">
                                            Check Details
                                        </div>
                                    </label>
                                </div>
                                <div class="form-group" onclick="selectRenewal(this)">
                                    <input type="radio" name="reniwel_type" class="form-check-input" id="yearly"
                                        value="yearly">
                                    <label for="yearly" class="left_right_combo">
                                        <div class="choose_option">yearly</div>
                                        <div class="amount_data"> <span class="yearly_price">{{ $yearly_cost }}</span>€ /
                                            yearly</div>
                                        <div class="details" onclick="checkDetails(this)" data-id="yearly">
                                            Check Details
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>


                        <button type="submit" class="btn-dark btn pay_btn">
                            <i class="fa fa-credit-card" aria-hidden="true"></i>
                            Proceed To Pay
                        </button>
                    </div>

                </div>
            </form>
        </div>








        {{-- Modals --}}
        <div class="modal fade" id="paymentDetails" tabindex="-1" aria-labelledby="paymentDetailsLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="col-12">
                            <h2 class="modal-title mb-3" id="paymentDetailsLabel">Package Details</h2>
                            <div class="card payment-card  activate_card ">
                                <img src="/assets/media/home/card.svg" class="w-125px" alt="">
                                <h2 class="mb-2 mt-6">monthly</h2>
                                <h3 class="text-primary">
                                    <span class="main_price"></span>
                                    <span class="text-gray-500"> / monthly</span>
                                </h3>
                                <p class="fs-3 text-gray-500 mt-5">Enroll maximum <span class="max_time_a_week"></span> class-time over a week in the
                                    current month.</p>

                                <div class="package_details"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



    </div>
    </div>
@endsection



@section('customjs')
@endsection
