@extends('userpanel.layout.app')

@section('title')
    Your favourites | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
@endsection


@section('content')
    <div class="main-container">
        <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">


        <div class="container py-10">
            <h3 class="mb-5 fs-2 text-black fw-bolder">Your All Notifications</h3>

            <div class="all_notifications row">
                @forelse ($favourites as $item)
                    <div class="col-md-6">
                        <div class="notification_item">
                            <div class="notify_text block_text">
                                @forelse ($users as $users_item)
                                    @if ($users_item->id_check == $item->favto)
                                        <img src="{{ $users_item->user_image }}" alt="" class="block_user_img">
                                        <div class="users_name">{{ $users_item->fname . ' ' . $users_item->lname }}</div>
                                        <div class="end_side">
                                            <a href="/student/mark-tutor-favourite/{{ $item->favto }}">
                                                <i class="fa fa-heart-o text-danger fav_icon" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    @endif
                                @empty
                                    <h3 class="text-center font-weight-bold">No user blocked yet!</h3>
                                @endforelse
                            </div>
                            <div class="notify_time">{{ \Carbon\Carbon::parse($item->time)->format('F j, Y') }}</div>
                        </div>
                    </div>
                @empty
                    <div class="notification_item text-center">No favourites yet!</div>
                @endforelse
            </div>


        </div>

    </div>
@endsection


@section('customjs')
    <script>
        $(".favourites").addClass("header-menu-active");
        $(".favourites").addClass("active");
    </script>
@endsection
