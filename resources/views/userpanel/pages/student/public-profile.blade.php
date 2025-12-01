@extends('userpanel.layout.app')

@section('title')
    Private Profile | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
@endsection


@section('content')
    <div class="main-container">
        <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">
        <img src="/assets/media/shape/sign-2.svg" class="sign-bg-2" alt="">
        <img src="/assets/media/shape/sign-3.svg" class="sign-bg-3" alt="">

        <div class="container py-10">
            <div class="row">
                <div class="col-lg-4 col-md-5 col-12">
                    <div class="card bublic-profile mb-4 mb-xl-6">
                        <div class="social">
                            <i class="bi bi-messenger"></i>
                            <i class="bi bi-heart text-danger"></i>
                        </div>
                        <div class="status offline bg-danger">Offline</div>
                        <div class="profile-img">
                            <img src="/assets/media/avatars/300-1.jpg" class="img-fluid rounded-pill" alt="">
                        </div>
                    </div>
                    <div class="card call-history mb-4 mb-xl-6">
                        <h4>Call History</h4>
                        <a href="#" class="button">
                            <i class="bi bi-telephone-fill"></i>
                            View Call History
                        </a>
                    </div>
                </div>
                <div class="col-lg-8 col-md-7 col-12">
                    <div class="card card-body">
                        <h4>About</h4>
                        <p class="text-gray-500 mb-0">
                            Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been
                            the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley
                            of type and scrambled it to make a type specimen book. It has survived not only five centuries,
                            but also the leap into electronic typesetting, remaining essentially unchanged. It was
                            popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages,
                            and more recently with desktop publishing software like Aldus PageMaker including versions of
                            Lorem Ipsum.
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection


@section('customjs')
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>
@endsection
