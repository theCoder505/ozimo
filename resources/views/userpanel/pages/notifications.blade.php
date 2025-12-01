@extends('userpanel.layout.app')

@section('title')
    Notifications | {{ $appname }}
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

            <div class="all_notifications">
                @forelse ($notifications as $item)
                    <div class="notification_item">
                        <div class="notify_text">{{ $item->message }}</div>
                        <div class="notify_time">{{ \Carbon\Carbon::parse($item->time)->format('F j, Y') }}</div>
                    </div>
                @empty
                    <div class="notification_item">No notifications yet!</div>
                @endforelse
            </div>
            

        </div>

    </div>
@endsection


@section('customjs')
    <script>
        $(".notifications").addClass("header-menu-active");
        $(".notifications").addClass("active");
    </script>
@endsection
