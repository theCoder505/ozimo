@extends('userpanel.layout.app')

@section('title')
    Tutor's Wallet | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
@endsection


@section('content')
    <div class="main-container">
        @if ($user_type == 'student')
            <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">
            <img src="/assets/media/shape/sign-2.svg" class="sign-bg-2" alt="">
            <img src="/assets/media/shape/sign-3.svg" class="sign-bg-3" alt="">
        @endif
        <div class="container py-10">

            @if ($user_type == 'tutor')
                <div class="d-flex justify-content-end mb-6">
                    <button class="btn btn-primary">Advance</button>
                </div>


                <div class="card mb-5 mb-xl-10">
                    <div class="card-body">
                        {{-- <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed mb-12 p-6">
                            <span class="svg-icon svg-icon-2tx svg-icon-warning me-4">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10"
                                        fill="currentColor" />
                                    <rect x="11" y="14" width="7" height="2" rx="1"
                                        transform="rotate(-90 11 14)" fill="currentColor" />
                                    <rect x="11" y="17" width="2" height="2" rx="1"
                                        transform="rotate(-90 11 17)" fill="currentColor" />
                                </svg>
                            </span>
                            <div class="d-flex flex-stack flex-grow-1">
                                <div class="fw-semibold">
                                    <h4 class="text-gray-900 fw-bold">We need your attention!</h4>
                                    <div class="fs-6 text-gray-700">Your payment was declined. To start using tools, please
                                        <a href="#" class="fw-bold" data-bs-toggle="modal"
                                            data-bs-target="#kt_modal_new_card">Add Payment Method</a>.
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <div class="row">
                            <div class="col-xl-6 my-2">
                                <div class="card card-dashed h-xl-100 flex-row flex-stack flex-wrap p-6">
                                    <div class="d-flex flex-column py-2">
                                        <div class="d-flex align-items-center fs-4 fw-bold mb-1">All Time Earning
                                        </div>
                                        <div class="fs-6 fw-semibold text-gray-400 mb-2">
                                            Here you can see how much you have earned from {{ $appname }} so far!
                                        </div>
                                        <div class="d-flex align-items-center fs-2 fw-bold">
                                            {{ $tot_amount . ' ' . $currency }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 my-2">
                                <div class="card card-dashed h-xl-100 flex-row flex-stack flex-wrap p-6">
                                    <div class="d-flex flex-column py-2">
                                        <div class="d-flex align-items-center fs-4 fw-bold mb-1">Amounts been withdrawn
                                        </div>
                                        <div class="fs-6 fw-semibold text-gray-400 mb-2">
                                            See how much amount you have withdrawn yet!
                                        </div>
                                        <div class="d-flex align-items-center fs-2 fw-bold">
                                            {{ $cleared_balance . ' ' . $currency }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 my-2">
                                <div class="card card-dashed h-xl-100 flex-row flex-stack flex-wrap p-6">
                                    <div class="d-flex flex-column py-2">
                                        <div class="d-flex align-items-center fs-4 fw-bold mb-1">Remaining Account Clearance
                                        </div>
                                        <div class="fs-6 fw-semibold text-gray-400 mb-2">
                                            Your this week balance will add up to this Monday!
                                        </div>
                                        <div class="d-flex align-items-center fw-semibold text-gray-400 fs-2 fw-bold">
                                            {{ $waiting_balance . ' ' . $currency }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 my-2">
                                <div class="card card-dashed h-xl-100 flex-row flex-stack flex-wrap p-6">
                                    <div class="d-flex flex-column py-2">
                                        <div class="d-flex align-items-center fs-4 fw-bold mb-1">Available For Withdraw
                                        </div>
                                        <div class="fs-6 fw-semibold text-gray-400 mb-2">
                                            Withdraw your available money!
                                        </div>
                                        <div class="d-flex align-items-center fs-2 fw-bold">
                                            {{ $available_balance . ' ' . $currency }}</div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="d-flex justify-content-end pb-0 px-0 mt-8">
                            @if ($available_balance > 0)
                                <a href="/withdraw-money" class="btn btn-primary">Withdraw Money</a>
                            @else
                                <button class="btn btn-primary" disabled>Withdraw Money</button>
                            @endif
                        </div>
                    </div>
                </div>


                <div class="card mb-4 mb-xl-6">
                    <div class="card-header card-header-stretch pb-0">
                        <div class="card-title">
                            <h3 class="m-0">Change Paypal Information</h3>
                        </div>
                    </div>
                    <div id="kt_billing_payment_tab_content" class="card-body tab-content">
                        <div id="kt_billing_creditcard" class="tab-pane fade show active" role="tabpanel">
                            <div class="row gx-9 gy-6">
                                <div class="col-xl-12">
                                    <div class="card card-dashed h-xl-100 flex-row flex-stack flex-wrap p-6">
                                        <form action="/tutor/add-paypal-info" method="post">
                                            @csrf
                                            @forelse ($user_data as $user_data)
                                                <div class="d-flex flex-column py-2">
                                                    <div
                                                        class="d-flex align-items-center fs-6 fw-semibold text-gray-400 mb-5">
                                                        <div class="form-group">
                                                            <label for="">Your Paypal Username</label>
                                                            <input type="text" class="form-control"
                                                                placeholder="Karina Clark" required name="paypal_username"
                                                                onkeyup="checkPaypalUserName(this)"
                                                                value="{{ $user_data->paypal_username }}">
                                                            <span class="text-danger warning"></span>
                                                            <span class="text-success proceed"></span>
                                                        </div>
                                                    </div>
                                                    <div class="d-flex align-items-center">
                                                        <img src="/assets/media/svg/card-logos/PayPal.svg" alt=""
                                                            class="me-4 w-80px" />
                                                        <div>
                                                            <div class="row">
                                                                <div class="fs-6 fw-semibold text-gray-400 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="">Your Paypal Email</label>
                                                                        <input type="email" class="form-control"
                                                                            placeholder="Karina@gmail.com" required
                                                                            name="paypal_email"
                                                                            value="{{ $user_data->paypal_email }}"
                                                                            onkeyup="checkPaypalEmail(this)">
                                                                        <span class="text-danger warning"></span>
                                                                        <span class="text-success proceed"></span>
                                                                    </div>
                                                                </div>
                                                                <div class="fs-6 fw-semibold text-gray-400 col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="">Card expires at</label>
                                                                        <input type="date" class="form-control"
                                                                            placeholder="02/08/2025" required
                                                                            name="paypal_expires"
                                                                            value="{{ $user_data->paypal_expires }}">
                                                                        <span class="text-danger warning"></span>
                                                                        <span class="text-success proceed"></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @if ($user_data->paypal_email != null)
                                                        <button
                                                            class="btn btn-sm btn-primary paypal_edit mt-5 uppercase">Change
                                                            Information</button>
                                                    @else
                                                        <button class="btn btn-sm btn-primary paypal_edit mt-5 uppercase"
                                                            disabled>Change Information</button>
                                                    @endif
                                                </div>
                                            @empty
                                            @endforelse
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            @endif




            @if ($user_type == 'student')
                <div class="card">
                    <div class="card-header card-header-stretch border-bottom border-gray-200">
                        <div class="card-title">
                            <h3 class="fw-bold m-0">Billing History</h3>
                        </div>
                        <div class="card-toolbar m-0">
                            <ul class="nav nav-stretch nav-line-tabs border-transparent" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a id="kt_billing_6months_tab" class="nav-link fs-5 fw-semibold me-3 active"
                                        data-bs-toggle="tab" role="tab" href="#kt_billing_months">Month</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a id="kt_billing_1year_tab" class="nav-link fs-5 fw-semibold me-3"
                                        data-bs-toggle="tab" role="tab" href="#kt_billing_year">Year</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a id="kt_billing_alltime_tab" class="nav-link fs-5 fw-semibold" data-bs-toggle="tab"
                                        role="tab" href="#kt_billing_all">All Time</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="tab-content">
                        <div id="kt_billing_months" class="card-body p-0 tab-pane fade show active" role="tabpanel"
                            aria-labelledby="kt_billing_months">
                            <div class="table-responsive">
                                <table class="table table-row-bordered align-middle gy-4 gs-9">
                                    <thead
                                        class="border-bottom border-gray-200 fs-6 text-gray-600 fw-bold bg-light bg-opacity-75">
                                        <tr>
                                            <td class="min-w-150px">Date</td>
                                            <td class="min-w-250px">Description</td>
                                            <td class="min-w-150px">Amount</td>
                                            <td class="min-w-150px">Currency</td>
                                            <td class="min-w-150px">Payment ID</td>
                                            <td class="min-w-150px">Payment Email</td>
                                            <td class="min-w-150px">Payment Status</td>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">
                                        @forelse ($data_month as $item)
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('M d, Y') }}</td>
                                                <td>
                                                    <a class="capitalize">{{ $item->subsription_type }} payment
                                                        subscription.</a>
                                                </td>
                                                <td>{{ $item->amount }}</td>
                                                <td>{{ $item->currency }}</td>
                                                <td>{{ $item->payment_id }}</td>
                                                <td>{{ $item->payer_email }}</td>
                                                <td>
                                                    <span class="capitalize">
                                                        {{ $item->payment_status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7">
                                                    <center>No History Yet!</center>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="kt_billing_year" class="card-body p-0 tab-pane fade" role="tabpanel"
                            aria-labelledby="kt_billing_year">
                            <div class="table-responsive">
                                <table class="table table-row-bordered align-middle gy-4 gs-9">
                                    <thead
                                        class="border-bottom border-gray-200 fs-6 text-gray-600 fw-bold bg-light bg-opacity-75">
                                        <tr>
                                            <td class="min-w-150px">Date</td>
                                            <td class="min-w-250px">Description</td>
                                            <td class="min-w-150px">Amount</td>
                                            <td class="min-w-150px">Currency</td>
                                            <td class="min-w-150px">Payment ID</td>
                                            <td class="min-w-150px">Payment Email</td>
                                            <td class="min-w-150px">Payment Status</td>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">
                                        @forelse ($data_year as $item)
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('M d, Y') }}</td>
                                                <td>
                                                    <a class="capitalize">{{ $item->subsription_type }} payment
                                                        subscription.</a>
                                                </td>
                                                <td>{{ $item->amount }}</td>
                                                <td>{{ $item->currency }}</td>
                                                <td>{{ $item->payment_id }}</td>
                                                <td>{{ $item->payer_email }}</td>
                                                <td>
                                                    <span class="capitalize">
                                                        {{ $item->payment_status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7">
                                                    <center>No History Yet!</center>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="kt_billing_all" class="card-body p-0 tab-pane fade" role="tabpanel"
                            aria-labelledby="kt_billing_all">
                            <div class="table-responsive">
                                <table class="table table-row-bordered align-middle gy-4 gs-9">
                                    <thead
                                        class="border-bottom border-gray-200 fs-6 text-gray-600 fw-bold bg-light bg-opacity-75">
                                        <tr>
                                            <td class="min-w-150px">Date</td>
                                            <td class="min-w-250px">Description</td>
                                            <td class="min-w-150px">Amount</td>
                                            <td class="min-w-150px">Currency</td>
                                            <td class="min-w-150px">Payment ID</td>
                                            <td class="min-w-150px">Payment Email</td>
                                            <td class="min-w-150px">Payment Status</td>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">
                                        @forelse ($data as $item)
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('M d, Y') }}</td>
                                                <td>
                                                    <a class="capitalize">{{ $item->subsription_type }} payment
                                                        subscription.</a>
                                                </td>
                                                <td>{{ $item->amount }}</td>
                                                <td>{{ $item->currency }}</td>
                                                <td>{{ $item->payment_id }}</td>
                                                <td>{{ $item->payer_email }}</td>
                                                <td>
                                                    <span class="capitalize">
                                                        {{ $item->payment_status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7">
                                                    <center>No History Yet!</center>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif



            @if ($user_type == 'tutor')
                <div class="card">
                    <div class="card-header card-header-stretch border-bottom border-gray-200">
                        <div class="card-title">
                            <h3 class="fw-bold m-0">Billing History</h3>
                        </div>
                        <div class="card-toolbar m-0">
                            <ul class="nav nav-stretch nav-line-tabs border-transparent" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a id="kt_billing_6months_tab" class="nav-link fs-5 fw-semibold me-3 active"
                                        data-bs-toggle="tab" role="tab" href="#kt_billing_months">Month</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a id="kt_billing_1year_tab" class="nav-link fs-5 fw-semibold me-3"
                                        data-bs-toggle="tab" role="tab" href="#kt_billing_year">Year</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a id="kt_billing_alltime_tab" class="nav-link fs-5 fw-semibold" data-bs-toggle="tab"
                                        role="tab" href="#kt_billing_all">All Time</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="tab-content">

                        <div id="kt_billing_months" class="card-body p-0 tab-pane fade show active" role="tabpanel"
                            aria-labelledby="kt_billing_months">
                            <div class="table-responsive">
                                <table class="table table-row-bordered align-middle gy-4 gs-9">
                                    <thead
                                        class="border-bottom border-gray-200 fs-6 text-gray-600 fw-bold bg-light bg-opacity-75">
                                        <tr>
                                            <td class="min-w-150px">#</td>
                                            <td class="min-w-150px">Amount</td>
                                            <td class="min-w-150px">Total Earning</td>
                                            <td class="min-w-150px">Currency</td>
                                            <td class="min-w-150px">Date</td>
                                            <td class="min-w-150px">Payment Status</td>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">
                                        @forelse ($billing_monthly_history as $key => $item)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $item->amount }}</td>
                                                <td>{{ $item->total_earning }}</td>
                                                <td>{{ $item->currency }}</td>
                                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('M d, Y') }}</td>
                                                <td>
                                                    <span class="capitalize">
                                                        <button
                                                            class="btn btn-sm btn-dark capitalize">{{ $item->status }}</button>
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7">
                                                    <center>No History Yet!</center>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="kt_billing_year" class="card-body p-0 tab-pane fade" role="tabpanel"
                            aria-labelledby="kt_billing_year">
                            <div class="table-responsive">
                                <table class="table table-row-bordered align-middle gy-4 gs-9">
                                    <thead
                                        class="border-bottom border-gray-200 fs-6 text-gray-600 fw-bold bg-light bg-opacity-75">
                                        <tr>
                                            <td class="min-w-150px">#</td>
                                            <td class="min-w-150px">Amount</td>
                                            <td class="min-w-150px">Total Earning</td>
                                            <td class="min-w-150px">Currency</td>
                                            <td class="min-w-150px">Date</td>
                                            <td class="min-w-150px">Payment Status</td>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">
                                        @forelse ($billing_yearly_history as $key => $item)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $item->amount }}</td>
                                                <td>{{ $item->total_earning }}</td>
                                                <td>{{ $item->currency }}</td>
                                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('M d, Y') }}</td>
                                                <td>
                                                    <span class="capitalize">
                                                        <button
                                                            class="btn btn-sm btn-dark capitalize">{{ $item->status }}</button>
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7">
                                                    <center>No History Yet!</center>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="kt_billing_all" class="card-body p-0 tab-pane fade" role="tabpanel"
                            aria-labelledby="kt_billing_all">
                            <div class="table-responsive">
                                <table class="table table-row-bordered align-middle gy-4 gs-9">
                                    <thead
                                        class="border-bottom border-gray-200 fs-6 text-gray-600 fw-bold bg-light bg-opacity-75">
                                        <tr>
                                            <td class="min-w-150px">#</td>
                                            <td class="min-w-150px">Amount</td>
                                            <td class="min-w-150px">Total Earning</td>
                                            <td class="min-w-150px">Currency</td>
                                            <td class="min-w-150px">Date</td>
                                            <td class="min-w-150px">Payment Status</td>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">
                                        @forelse ($billing_all_history as $key => $item)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $item->amount }}</td>
                                                <td>{{ $item->total_earning }}</td>
                                                <td>{{ $item->currency }}</td>
                                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('M d, Y') }}</td>
                                                <td>
                                                    <span class="capitalize">
                                                        <button
                                                            class="btn btn-sm btn-dark capitalize">{{ $item->status }}</button>
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7">
                                                    <center>No History Yet!</center>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif









            @if ($user_type == 'kids')
                <div class="card">
                    <div class="card-header card-header-stretch border-bottom border-gray-200">
                        <div class="card-title">
                            <h3 class="fw-bold m-0">Billing History</h3>
                        </div>
                        <div class="card-toolbar m-0">
                            <ul class="nav nav-stretch nav-line-tabs border-transparent" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a id="kt_billing_6months_tab" class="nav-link fs-5 fw-semibold me-3 active"
                                        data-bs-toggle="tab" role="tab" href="#kt_billing_months">Month</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a id="kt_billing_1year_tab" class="nav-link fs-5 fw-semibold me-3"
                                        data-bs-toggle="tab" role="tab" href="#kt_billing_year">Year</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a id="kt_billing_alltime_tab" class="nav-link fs-5 fw-semibold" data-bs-toggle="tab"
                                        role="tab" href="#kt_billing_all">All Time</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="tab-content">
                        <div id="kt_billing_months" class="card-body p-0 tab-pane fade show active" role="tabpanel"
                            aria-labelledby="kt_billing_months">
                            <div class="table-responsive">
                                <table class="table table-row-bordered align-middle gy-4 gs-9">
                                    <thead
                                        class="border-bottom border-gray-200 fs-6 text-gray-600 fw-bold bg-light bg-opacity-75">
                                        <tr>
                                            <td class="min-w-150px">Date</td>
                                            <td class="min-w-250px">Description</td>
                                            <td class="min-w-150px">Amount</td>
                                            <td class="min-w-150px">Currency</td>
                                            <td class="min-w-150px">Payment ID</td>
                                            <td class="min-w-150px">Payment Email</td>
                                            <td class="min-w-150px">Payment Status</td>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">
                                        @forelse ($data_month as $item)
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('M d, Y') }}</td>
                                                <td>
                                                    <a class="capitalize">{{ $item->subsription_type }} payment
                                                        subscription.</a>
                                                </td>
                                                <td>{{ $item->amount }}</td>
                                                <td>{{ $item->currency }}</td>
                                                <td>{{ $item->payment_id }}</td>
                                                <td>{{ $item->payer_email }}</td>
                                                <td>
                                                    <span class="capitalize">
                                                        {{ $item->payment_status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7">
                                                    <center>No History Yet!</center>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="kt_billing_year" class="card-body p-0 tab-pane fade" role="tabpanel"
                            aria-labelledby="kt_billing_year">
                            <div class="table-responsive">
                                <table class="table table-row-bordered align-middle gy-4 gs-9">
                                    <thead
                                        class="border-bottom border-gray-200 fs-6 text-gray-600 fw-bold bg-light bg-opacity-75">
                                        <tr>
                                            <td class="min-w-150px">Date</td>
                                            <td class="min-w-250px">Description</td>
                                            <td class="min-w-150px">Amount</td>
                                            <td class="min-w-150px">Currency</td>
                                            <td class="min-w-150px">Payment ID</td>
                                            <td class="min-w-150px">Payment Email</td>
                                            <td class="min-w-150px">Payment Status</td>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">
                                        @forelse ($data_year as $item)
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('M d, Y') }}</td>
                                                <td>
                                                    <a class="capitalize">{{ $item->subsription_type }} payment
                                                        subscription.</a>
                                                </td>
                                                <td>{{ $item->amount }}</td>
                                                <td>{{ $item->currency }}</td>
                                                <td>{{ $item->payment_id }}</td>
                                                <td>{{ $item->payer_email }}</td>
                                                <td>
                                                    <span class="capitalize">
                                                        {{ $item->payment_status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7">
                                                    <center>No History Yet!</center>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div id="kt_billing_all" class="card-body p-0 tab-pane fade" role="tabpanel"
                            aria-labelledby="kt_billing_all">
                            <div class="table-responsive">
                                <table class="table table-row-bordered align-middle gy-4 gs-9">
                                    <thead
                                        class="border-bottom border-gray-200 fs-6 text-gray-600 fw-bold bg-light bg-opacity-75">
                                        <tr>
                                            <td class="min-w-150px">Date</td>
                                            <td class="min-w-250px">Description</td>
                                            <td class="min-w-150px">Amount</td>
                                            <td class="min-w-150px">Currency</td>
                                            <td class="min-w-150px">Payment ID</td>
                                            <td class="min-w-150px">Payment Email</td>
                                            <td class="min-w-150px">Payment Status</td>
                                        </tr>
                                    </thead>
                                    <tbody class="fw-semibold text-gray-600">
                                        @forelse ($data as $item)
                                            <tr>
                                                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('M d, Y') }}</td>
                                                <td>
                                                    <a class="capitalize">{{ $item->subsription_type }} payment
                                                        subscription.</a>
                                                </td>
                                                <td>{{ $item->amount }}</td>
                                                <td>{{ $item->currency }}</td>
                                                <td>{{ $item->payment_id }}</td>
                                                <td>{{ $item->payer_email }}</td>
                                                <td>
                                                    <span class="capitalize">
                                                        {{ $item->payment_status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7">
                                                    <center>No History Yet!</center>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </div>

    </div>

    {{-- @include('userpanel.pages.wallet_modal') --}}
@endsection


@section('customjs')
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>

    <script src="/assets/js/custom/utilities/modals/new-card.js"></script>
    <script src="/assets/js/custom/utilities/modals/new-address.js"></script>

    <script>
        $(".wallet").addClass("header-menu-active");
        $(".wallet").addClass("active");
    </script>
@endsection
