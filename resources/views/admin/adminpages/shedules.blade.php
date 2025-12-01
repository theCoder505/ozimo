@extends('admin.layouts.app')

@section('title')
    See All Schedules | {{ $appname }}
@endsection

@section('content')
    <style>
        .user_image {
            width: 65px;
            height: 65px;
            border-radius: 50%;
        }

        .btn-warning {
            background: orange;
        }

        .btn-primary {
            background: #1cb7c7 !important;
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
                                    All Schedules
                                </h2>
                            </div>
                        </div>


                        <div class="overflow_auto">
                            <table class="table table-striped" id="usersList">
                                <thead>
                                    <tr>
                                        <th scope="col">Schedule Token</th>
                                        <th scope="col">Booking Status</th>
                                        <th scope="col">Schedule By</th>
                                        <th scope="col">Booked By</th>
                                        <th scope="col">Schedule Title</th>
                                        <th scope="col">Schedule Topic</th>
                                        <th scope="col">Schedule Date</th>
                                        <th scope="col">Schedule Type</th>
                                        <th scope="col">Lesson Time</th>
                                        <th scope="col">Meeting Status</th>
                                        <th scope="col">Remove Schedule</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($shedules_data as $key => $item)
                                        <tr>
                                            @csrf
                                            <td>
                                                {{ $item->shedule_token }}
                                            </td>

                                            <td>
                                                @if ($item->booked_by != '')
                                                    <b class="text-success"> Booked </b>
                                                @else
                                                    <div class="text-danger">No Bookings</div>
                                                @endif
                                            </td>


                                            <td>
                                                @forelse ($users_data as $user)
                                                    @if ($user->id_check == $item->user_id)
                                                        <center>
                                                            <img src="{{ $user->user_image }}" alt="No Image"
                                                                class="user_image my-2">
                                                            {{ $user->fname }} {{ $user->lname }}
                                                        </center>
                                                    @endif
                                                @empty
                                                @endforelse
                                            </td>

                                            <td>
                                                @forelse ($users_data as $user)
                                                    @if ($user->id_check == $item->booked_by)
                                                        <center>
                                                            <img src="{{ $user->user_image }}" alt="No Image"
                                                                class="user_image my-2">
                                                            {{ $user->fname }} {{ $user->lname }}
                                                        </center>
                                                    @endif
                                                @empty
                                                @endforelse
                                            </td>

                                            <td>
                                                {{ $item->title }}
                                            </td>

                                            <td>
                                                {{ $item->topic }}
                                            </td>

                                            <td>
                                                {{ $item->shedule_date }}
                                            </td>

                                            <td>
                                                <div class="capitalize">{{ $item->type }}</div>
                                            </td>

                                            <td>
                                                {{ $item->lesson_time }}
                                            </td>


                                            <td>
                                                <div class="capitalize">{{ $item->meeting_status }}</div>
                                            </td>

                                            <td>
                                                <a href="/admin/remove-schedule/{{ $item->sno }}"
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
        $(".schedules").addClass("active");

        let table = new DataTable('#usersList');
    </script>
@endsection
