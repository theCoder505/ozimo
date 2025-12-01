@extends('userpanel.layout.app')

@section('title')
    Your All Bookings | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="//cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
@endsection




@section('content')
    <div class="container my-5 py-5">
        <h1 class="text-center font-weight-bold mb-5">Your All Bookings</h1>

        <div class="schedule_table">
            <table id="reviews_requests" class="display">
                <thead>
                    <tr>
                        <th>USER ID</th>
                        <th>Profile</th>
                        <th>Booking UID</th>
                        <th>Rating</th>
                        <th>Badge Type</th>
                        <th>Review</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $item)
                        <tr>
                            <td>{{ $item->review_by }}</td>
                            <td>
                                @forelse ($users_data as $user_item)
                                    @if ($user_item->id_check == $item->review_by)
                                        <a href="/student-public-profile/{{ $user_item->id_check }}">
                                            <img src="{{ $user_item->user_image }}" alt="" class="profile_image">
                                        </a>
                                    @endif
                                @empty
                                @endforelse
                            </td>
                            <td>{{ $item->booking_id }}</td>
                            <td>{{ $item->tot_rating }} <i class="bi bi-star-fill text-warning fs-1"></i> </td>
                            <td>
                                {{$item->badge_type}}
                            </td>
                            <td>
                                {{$item->feedback}}
                            </td>
                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>


    </div>
@endsection


@section('customjs')
    <script src="//cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script>
        $(".reviews").addClass("header-menu-active");
        $(".reviews").addClass("active");

        let table = new DataTable('#reviews_requests');
    </script>
@endsection
