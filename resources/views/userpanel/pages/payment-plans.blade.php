@extends('userpanel.layout.app')

@section('title')
    Welcome To Home Page | {{ $appname }}
@endsection


@section('content')

<style>
    .payment_plans{
        margin: 5rem auto;
    }
</style>

    <div class="choose-courses p-5 payment_plans">
        <div class="container">
            <h1>Find and build a payment plan that suits you</h1>
            <div class="row">
                @forelse ($plans_mints_30_packages_details as $item)
                    <div class="col-lg-4 col-md-6 col-12 mt-7">
                        <div class="card payment-card">
                            <img src="/assets/media/home/card.svg" class="w-125px" alt="">
                            <h2 class="mb-2 mt-6"> 30 Minutes Lessons/Week </h2>
                            <h3 class="text-primary">{{ $item->package_amount }}€ <span class="text-gray-500">/
                                    {{ $item->pacakage_type }}</span></h3>
                            <p class="fs-3 text-gray-500 mt-5">{{ $item->package_description }}</p>
                            <div class="d-flex justify-content-end"><a
                                    href="/subscription-plans/{{ $item->pacakage_type }}/{{ $item->package_name }}"
                                    class="btn btn-primary">Check Package</a></div>
                        </div>
                    </div>
                @empty
                @endforelse

                @forelse ($plans_1hrs_packages_details as $item)
                    <div class="col-lg-4 col-md-6 col-12 mt-7">
                        <div class="card payment-card">
                            <img src="/assets/media/home/card.svg" class="w-125px" alt="">
                            <h2 class="mb-2 mt-6"> 1 Hours Lessons/Week </h2>
                            <h3 class="text-primary">{{ $item->package_amount }}€ <span class="text-gray-500">/
                                    {{ $item->pacakage_type }}</span></h3>
                            <p class="fs-3 text-gray-500 mt-5">{{ $item->package_description }}</p>
                            <div class="d-flex justify-content-end"><a
                                    href="/subscription-plans/{{ $item->pacakage_type }}/{{ $item->package_name }}"
                                    class="btn btn-primary">Check Package</a></div>
                        </div>
                    </div>
                @empty
                @endforelse

                @forelse ($plans_1AndHalfhrs_packages_details as $item)
                    <div class="col-lg-4 col-md-6 col-12 mt-7">
                        <div class="card payment-card">
                            <img src="/assets/media/home/card.svg" class="w-125px" alt="">
                            <h2 class="mb-2 mt-6"> 1.5 Hours Lessons/Week </h2>
                            <h3 class="text-primary">{{ $item->package_amount }}€ <span class="text-gray-500">/
                                    {{ $item->pacakage_type }}</span></h3>
                            <p class="fs-3 text-gray-500 mt-5">{{ $item->package_description }}</p>
                            <div class="d-flex justify-content-end"><a
                                    href="/subscription-plans/{{ $item->pacakage_type }}/{{ $item->package_name }}"
                                    class="btn btn-primary">Check Package</a></div>
                        </div>
                    </div>
                @empty
                @endforelse

                @forelse ($plans_2hrs_packages_details as $item)
                    <div class="col-lg-4 col-md-6 col-12 mt-7">
                        <div class="card payment-card">
                            <img src="/assets/media/home/card.svg" class="w-125px" alt="">
                            <h2 class="mb-2 mt-6"> 2 Hours Lessons/Week </h2>
                            <h3 class="text-primary">{{ $item->package_amount }}€ <span class="text-gray-500">/
                                    {{ $item->pacakage_type }}</span></h3>
                            <p class="fs-3 text-gray-500 mt-5">{{ $item->package_description }}</p>
                            <div class="d-flex justify-content-end"><a
                                    href="/subscription-plans/{{ $item->pacakage_type }}/{{ $item->package_name }}"
                                    class="btn btn-primary">Check Package</a></div>
                        </div>
                    </div>
                @empty
                @endforelse

                @forelse ($plans_5hrs_packages_details as $item)
                    <div class="col-lg-4 col-md-6 col-12 mt-7">
                        <div class="card payment-card">
                            <img src="/assets/media/home/card.svg" class="w-125px" alt="">
                            <h2 class="mb-2 mt-6"> 5 Hours Lessons/Week </h2>
                            <h3 class="text-primary">{{ $item->package_amount }}€ <span class="text-gray-500">/
                                    {{ $item->pacakage_type }}</span></h3>
                            <p class="fs-3 text-gray-500 mt-5">{{ $item->package_description }}</p>
                            <div class="d-flex justify-content-end"><a
                                    href="/subscription-plans/{{ $item->pacakage_type }}/{{ $item->package_name }}"
                                    class="btn btn-primary">Check Package</a></div>
                        </div>
                    </div>
                @empty
                @endforelse
            </div>

        </div>
    </div>



@endsection



@section('customjs')

@endsection
