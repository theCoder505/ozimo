@extends('admin.layouts.app')

@section('title')
    See All Bookings | {{ $appname }}
@endsection

@section('content')
    <style>
        .user_image {
            width: 50px;
            height: 50px;
            border-radius: 50%;
        }

        .btn-warning {
            background: orange;
        }

        .btn-primary {
            background: #1cb7c7 !important;
        }

        td {
            position: relative;
            font-size: 0.8rem;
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

                        <div class="row">
                            <div class="col">
                                <h2 class="mb-2 mb-md-4 text-center title">
                                    All Bookings
                                </h2>
                            </div>
                        </div>


                        <div class="overflow_auto">
                            <table class="table table-striped" id="usersList">
                                <thead>
                                    <tr>
                                        <th scope="col">Booker</th>
                                        <th scope="col">Schedule Owner</th>
                                        <th scope="col">Asked Duration</th>
                                        <th scope="col">Meeting Time</th>
                                        <th scope="col">Earning</th>
                                        <th scope="col">Type</th>
                                        <th scope="col">Shift Time</th>
                                        <th scope="col">Meeting Status</th>
                                        <th scope="col">Remove Schedule</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($bookings_data as $key => $item)
                                        <tr>
                                            @csrf


                                            @forelse ($users_data as $user)
                                                @if ($user->id_check == $item->booker_id)
                                                    <td>
                                                        <center>
                                                            <img src="{{ $user->user_image }}" alt="No Image"
                                                                class="user_image my-2">
                                                            <p class="user_booking_name">{{ $user->fname }}
                                                                {{ $user->lname }}</p>
                                                        </center>
                                                    </td>
                                                @endif
                                            @empty
                                            @endforelse

                                            @forelse ($users_data as $user)
                                                @if ($user->id_check == $item->shedule_of_user_id)
                                                    <td>
                                                        <center>
                                                            <img src="{{ $user->user_image }}" alt="No Image"
                                                                class="user_image my-2">
                                                            <p class="user_booking_name">{{ $user->fname }}
                                                                {{ $user->lname }}</p>
                                                        </center>
                                                    </td>
                                                @endif
                                            @empty
                                            @endforelse

                                            <td>
                                                <div class="capitalize">
                                                    {{ $item->duration }} Mins
                                                </div>
                                            </td>

                                            <td>
                                                <div class="capitalize">
                                                    {{ $item->meeting_time }} Mins
                                                </div>
                                            </td>

                                            <td>
                                                <div class="capitalize">
                                                    {{ $item->meeting_time * $per_class_amount . ' ' . $currency }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="capitalize">{{ $item->type }}</div>
                                            </td>

                                            <td>
                                                <div class="flex_shifts">
                                                    @if (!is_null(json_decode($item->shift_time)))
                                                        @forelse (json_decode($item->shift_time) as $time)
                                                            <span class="btn btn-sm btn-dark">{{ \Carbon\Carbon::createFromFormat('H:i', $time)->format('h:i A') }}</span>
                                                        @empty
                                                        @endforelse
                                                    @endif
                                                </div>
                                            </td>

                                            <td>
                                                <div class="capitalize">{{ $item->status }}</div>
                                            </td>

                                            <td>
                                                <a href="/admin/remove-booking/{{ $item->sno }}"
                                                    class="btn px-3 btn-danger btn-sm">Remove</a>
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
        $(".bookings").addClass("active");

        let table = new DataTable('#usersList');
    </script>
@endsection
