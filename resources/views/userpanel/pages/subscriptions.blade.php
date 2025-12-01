@extends('userpanel.layout.app')

@section('title')
    Check Our Subscription Plans | {{ $appname }}
@endsection

@section('customcss')
    <style>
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
@endsection


@section('content')
    <div class="main-container">
        <div class="choose-courses pt-5">
            <div class="container">
                <h1 class="text-center font-weight-bold mt-5">Subscribe Now!</h1>
                <div class="row">



                    @forelse ($monthly_plan as $item)
                        <div class="col-lg-4 col-md-6 col-12 mt-7">
                            <div class="card payment-card @if ($subsription_type == 'monthly') activate_card @endif">
                                <img src="/assets/media/home/card.svg" class="w-125px" alt="">
                                <h2 class="mb-2 mt-6">{{ $item->pacakage_type }}</h2>
                                <h3 class="text-primary">{{ $item->package_amount }}$ <span class="text-gray-500">/
                                        {{ $item->pacakage_type }}</span></h3>
                                <p class="fs-3 text-gray-500 mt-5">{{ $item->package_description }}</p>

                                <div class="package_details">
                                    @forelse ($all_plans as $all_plan)
                                        @if ($all_plan->pacakage_type == 'monthly' && $all_plan->package_name == $subsription_name)
                                            <div class="package_detail">
                                                <div class="tick_box">
                                                    @if ($all_plan->availibility == 1)
                                                        <i class="fa fa-check"></i>
                                                </div>
                                            @else
                                                <i class="fa fa-times"></i>
                                            </div>
                                        @endif
                                        <div class="service_text">{{ $all_plan->service_text }}</div>
                                </div>
                    @endif
                @empty
                    @endforelse
                </div>

                <div class="d-flex justify-content-end">
                    <a href="/subscribe-plan/{{ $item->pacakage_type }}/{{ $item->package_name }}"
                        class="btn btn-primary">Subscribe</a>
                </div>
            </div>
        </div>
    @empty
        @endforelse




        @forelse ($quarterly_plan as $item)
            <div class="col-lg-4 col-md-6 col-12 mt-7">
                <div class="card payment-card @if ($subsription_type == 'quarterly') activate_card @endif">
                    <img src="/assets/media/home/card.svg" class="w-125px" alt="">
                    <h2 class="mb-2 mt-6">{{ $item->pacakage_type }}</h2>
                    <h3 class="text-primary">{{ $item->package_amount }}$ <span class="text-gray-500">/
                            {{ $item->pacakage_type }}</span></h3>
                    <p class="fs-3 text-gray-500 mt-5">{{ $item->package_description }}</p>

                    <div class="package_details">
                        @forelse ($all_plans as $all_plan)
                            @if ($all_plan->pacakage_type == 'quarterly' && $all_plan->package_name == $subsription_name)
                                <div class="package_detail">
                                    <div class="tick_box">
                                        @if ($all_plan->availibility == 1)
                                            <i class="fa fa-check"></i>
                                    </div>
                                @else
                                    <i class="fa fa-times"></i>
                                </div>
                            @endif
                            <div class="service_text">{{ $all_plan->service_text }}</div>
                    </div>
        @endif
    @empty
        @endforelse
    </div>


    <div class="d-flex justify-content-end"><a href="/subscribe-plan/{{ $item->pacakage_type }}/{{ $item->package_name }}"
            class="btn btn-primary">Subscribe</a></div>
    </div>
    </div>
@empty
    @endforelse




    @forelse ($yearly_plan as $item)
        <div class="col-lg-4 col-md-6 col-12 mt-7">
            <div class="card payment-card @if ($subsription_type == 'yearly') activate_card @endif">
                <img src="/assets/media/home/card.svg" class="w-125px" alt="">
                <h2 class="mb-2 mt-6">{{ $item->pacakage_type }}</h2>
                <h3 class="text-primary">{{ $item->package_amount }}$ <span class="text-gray-500">/
                        {{ $item->pacakage_type }}</span></h3>
                <p class="fs-3 text-gray-500 mt-5">{{ $item->package_description }}</p>

                <div class="package_details">
                    @forelse ($all_plans as $all_plan)
                        @if ($all_plan->pacakage_type == 'yearly' && $all_plan->package_name == $subsription_name)
                            <div class="package_detail">
                                <div class="tick_box">
                                    @if ($all_plan->availibility == 1)
                                        <i class="fa fa-check"></i>
                                </div>
                            @else
                                <i class="fa fa-times"></i>
                            </div>
                        @endif
                        <div class="service_text">{{ $all_plan->service_text }}</div>
                </div>
    @endif
@empty
    @endforelse
    </div>

    <div class="d-flex justify-content-end"><a href="/subscribe-plan/{{ $item->pacakage_type }}/{{ $item->package_name }}"
            class="btn btn-primary">Subscribe</a></div>
    </div>
    </div>
@empty
    @endforelse
    </div>
    </div>
    </div>

    </div>
@endsection



@section('customjs')
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>
@endsection
