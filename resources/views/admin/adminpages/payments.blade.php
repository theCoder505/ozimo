@extends('admin.layouts.app')

@section('title')
    See All Users | {{ $appname }}
@endsection

@section('content')
    <style>
        .user_image {
            width: 55px;
            height: 55px;
            border-radius: 50%;
        }

        .btn-warning {
            background: orange;
        }

        .btn-primary {
            background: #1cb7c7 !important;
        }

        .date {
            width: 180px;
        }

        td {
            font-size: 0.8rem;
        }

        .email a {
            width: 150px;
            word-wrap: break-word;
        }
    </style>
    <div class="main-content">
        <div class="section__content section__content--p30">
            <div class="container-fluid">


                <div class="col-12 allAlerts">
                    @if (session()->has('alertMsg'))
                        <div class="alert text-center {{ session()->get('type') }} alert-dismissible fade show"
                            role="alert">
                            {{ session()->get('alertMsg') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                </div>


                <div class="showAddNewPost mb-5">
                    <div class="add_posts_form">
                        <h2 class="mb-2 mb-md-4 text-center title">
                            Income Statistics
                        </h2>

                        <div class="income_stat_grid">
                            <div class="today income_item" onclick="showStat('today')">Today</div>
                            <div class="month income_item" onclick="showStat('month')">This Month</div>
                            <div class="year income_item" onclick="showStat('year')">This Year</div>
                            <div class="entire income_item activated" onclick="showStat('entire')">Entire</div>
                        </div>

                        <div id="today" class="income_stat_details mt-5 d-none">
                            <h2 class="text-muted">{{ \Carbon\Carbon::now()->format('l') }}'s Income Statistics</h2>
                            <div class="stat_cards mt-3">
                                <div class="card">
                                    <p class="income text-muted font-weight-bold">Earning BY Student Payment:
                                    <h3 class="earning text-warning">{{ $today_income . $currency }}</h3>
                                    </p>
                                </div>
                                <div class="card">
                                    <p class="income text-muted font-weight-bold">Send To Tutors For Withdraw/Cost:
                                    <h3 class="earning text-danger">{{ $today_withdraw_amounts . $currency }}</h3>
                                    </p>
                                </div>
                                <div class="card">
                                    <p class="income text-muted font-weight-bold">Entire/Net Reserved Amount:
                                    <h3 class="earning text-primary">
                                        {{ $entire_income - $entire_withdraw_amounts . $currency }}
                                    </h3>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div id="month" class="income_stat_details mt-5 d-none">
                            <h2 class="text-muted">{{ \Carbon\Carbon::now()->format('F, Y') }} Income Statistics</h2>
                            <div class="stat_cards mt-3">
                                <div class="card">
                                    <p class="income text-muted font-weight-bold">Earning BY Student Payment:
                                    <h3 class="earning text-warning">{{ $running_month_income . $currency }}</h3>
                                    </p>
                                </div>
                                <div class="card">
                                    <p class="income text-muted font-weight-bold">Send To Tutors For Withdraw/Cost:
                                    <h3 class="earning text-danger">{{ $running_month_withdraw_amounts . $currency }}</h3>
                                    </p>
                                </div>
                                <div class="card">
                                    <p class="income text-muted font-weight-bold">Entire/Net Reserved Amount:
                                    <h3 class="earning text-primary">
                                        {{ $entire_income - $entire_withdraw_amounts . $currency }}
                                    </h3>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div id="year" class="income_stat_details mt-5 d-none">
                            <h2 class="text-muted">{{ \Carbon\Carbon::now()->format('Y') }} Income Statistics</h2>
                            <div class="stat_cards mt-3">
                                <div class="card">
                                    <p class="income text-muted font-weight-bold">Earning BY Student Payment:
                                    <h3 class="earning text-warning">{{ $running_year_income . $currency }}</h3>
                                    </p>
                                </div>
                                <div class="card">
                                    <p class="income text-muted font-weight-bold">Send To Tutors For Withdraw/Cost:
                                    <h3 class="earning text-danger">{{ $running_year_withdraw_amounts . $currency }}</h3>
                                    </p>
                                </div>
                                <div class="card">
                                    <p class="income text-muted font-weight-bold">Entire/Net Reserved Amount:
                                    <h3 class="earning text-primary">
                                        {{ $entire_income - $entire_withdraw_amounts . $currency }}
                                    </h3>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div id="entire" class="income_stat_details mt-5">
                            <h2 class="text-muted">Entire Income Statistics</h2>
                            <div class="stat_cards mt-3">
                                <div class="card">
                                    <p class="income text-muted font-weight-bold">Earning BY Student Payment:
                                    <h3 class="earning text-warning">{{ $entire_income . $currency }}</h3>
                                    </p>
                                </div>
                                <div class="card">
                                    <p class="income text-muted font-weight-bold">Send To Tutors For Withdraw/Cost:
                                    <h3 class="earning text-danger">{{ $entire_withdraw_amounts . $currency }}</h3>
                                    </p>
                                </div>
                                <div class="card">
                                    <p class="income text-muted font-weight-bold">Entire/Net Reserved Amount:
                                    <h3 class="earning text-primary">
                                        {{ $entire_income - $entire_withdraw_amounts . $currency }}
                                    </h3>
                                    </p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>




                <div class="showAddNewPost mb-5">

                    <div class="add_posts_form">

                        <div class="row">
                            <div class="col">
                                <h2 class="mb-2 mb-md-4 text-center title">
                                    Payments By Students
                                </h2>
                            </div>
                        </div>


                        <div class="overflow_auto">
                            <table class="table table-striped" id="usersList">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Image</th>
                                        <th scope="col">Subscriber ID</th>
                                        <th scope="col">Full Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Package Name</th>
                                        <th scope="col">Subscription Type</th>
                                        <th scope="col">Payerment ID</th>
                                        <th scope="col">Payer ID</th>
                                        <th scope="col">Payer Email</th>
                                        <th scope="col">Amount</th>
                                        <th scope="col">Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($payments_data as $key => $item)
                                        <tr>
                                            @csrf

                                            <td>
                                                {{ $key + 1 }}
                                            </td>

                                            @forelse ($users_data as $user)
                                                @if ($user->id_check == $item->subscriber_id)
                                                    <td>
                                                        <img src="{{ $user->user_image }}" alt="No Image"
                                                            class="user_image">
                                                    </td>
                                                    <td>
                                                        {{ $item->subscriber_id }}
                                                    </td>
                                                    <td>
                                                        {{ $user->fname }} {{ $user->lname }}
                                                    </td>
                                                    <td class="email">
                                                        <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                                                    </td>
                                                @endif
                                            @empty
                                            @endforelse

                                            <td>
                                                @if ($item->subsription_name == '30mints')
                                                    30 minutes a week
                                                @endif
                                                @if ($item->subsription_name == '1hrs')
                                                    1 hour a week
                                                @endif
                                                @if ($item->subsription_name == '1.5hrs')
                                                    1.5 hours a week
                                                @endif
                                                @if ($item->subsription_name == '2hrs')
                                                    2 hours a week
                                                @endif
                                                @if ($item->subsription_name == '5hrs')
                                                    5 hours a week
                                                @endif
                                            </td>

                                            <td>
                                                {{ $item->subsription_type }}
                                            </td>

                                            <td>
                                                {{ $item->payment_id }}
                                            </td>

                                            <td>
                                                {{ $item->payer_id }}
                                            </td>

                                            <td class="email">
                                                <a href="mailto:{{ $item->payer_email }}">{{ $item->payer_email }}</a>
                                            </td>

                                            <td>
                                                {{ $item->amount . $currency }}
                                            </td>

                                            <td>
                                                <div class="date">
                                                    {{ \Carbon\Carbon::parse($item->created_at)->format('M j, Y, h:i A') }}
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>


                <div class="showAddNewPost mb-5">

                    <div class="add_posts_form">

                        <div class="row">
                            <div class="col">
                                <h2 class="mb-2 mb-md-4 text-center title">
                                    Withdraw Requests By Tutors
                                </h2>
                            </div>
                        </div>


                        <div class="overflow_auto">
                            <table class="table table-striped" id="tutorWithdraw">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Image</th>
                                        <th scope="col">Tutor ID</th>
                                        <th scope="col">Full Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Paypal Email</th>
                                        <th scope="col">Amount To Withdraw</th>
                                        <th scope="col">Entire/Net Income</th>
                                        <th scope="col">Withdraw Status</th>
                                        <th scope="col">Release Funds</th>
                                        <th scope="col">Asking Date</th>
                                        <th scope="col">Release Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($withdraw_requests as $key => $item)
                                        <tr>
                                            @csrf

                                            <td>
                                                {{ $key + 1 }}
                                            </td>

                                            @forelse ($users_data as $user)
                                                @if ($user->id_check == $item->user_id)
                                                    <td>
                                                        <img src="{{ $user->user_image }}" alt="No Image"
                                                            class="user_image">
                                                    </td>
                                                    <td>
                                                        {{ $item->user_id }}
                                                    </td>
                                                    <td>
                                                        {{ $user->fname }} {{ $user->lname }}
                                                    </td>
                                                    <td class="email">
                                                        <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                                                    </td>
                                                    <td class="email">
                                                        <a
                                                            href="mailto:{{ $user->paypal_email }}">{{ $user->paypal_email }}</a>
                                                    </td>
                                                @endif
                                            @empty
                                            @endforelse

                                            <td>
                                                {{ $item->amount . ' ' . $currency }}
                                            </td>

                                            <td>
                                                {{ $item->total_earning . ' ' . $currency }}
                                            </td>

                                            <td>
                                                {{ $item->status }}
                                            </td>

                                            <td>
                                                @if ($item->status == 'pending')
                                                    <a href="/admin/release-funds/{{ $item->sno }}"
                                                        class="btn btn-success btn-sm">Release</a>
                                                @else
                                                    <button class="btn btn-primary btn-sm">Released</button>
                                                @endif
                                            </td>

                                            <td>
                                                <div class="date">
                                                    {{ \Carbon\Carbon::parse($item->created_at)->format('M j, Y, h:i A') }}
                                                </div>
                                            </td>

                                            <td>
                                                @if ($item->status == 'released')
                                                    <div class="date">
                                                        {{ \Carbon\Carbon::parse($item->updated_at)->format('M j, Y, h:i A') }}
                                                    </div>
                                                @else
                                                    <div class="date">Not Released Yet!</div>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>


            </div>
        </div>
    </div>





    <script>
        $(".payments").addClass("active");

        let table = new DataTable('#usersList');
        let table2 = new DataTable('#tutorWithdraw');
    </script>
@endsection
