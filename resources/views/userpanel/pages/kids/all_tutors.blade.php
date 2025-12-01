@extends('userpanel.layout.app')

@section('title')
    Our All Tutors | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
@endsection


@section('content')
    <div class="learning" id="tutor">
        <div class="container">
            <h1 class="font-weight-bold mb-3">All Tutors</h1>

            <div class="row">
                @forelse ($all_tutors as $item)
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12  mt-4">
                        <div class="tutor_learn_card">
                            <div class="image">
                                @if ($item->user_image != '')
                                    <img src="{{ $item->user_image }}" alt="">
                                @else
                                    <img src="/assets/media/home/learn/learn-1.PNG" alt="">
                                @endif
                            </div>
                            <div class="info-content bg-white h-auto tutors_item">
                                <p class="text-dark fs-5 fw-semibold mb-1">{{ $item->fname }} {{ $item->lname }}</p>
                                <p class="text-gray-500 fs-5 fw-semibold">{{ substr($item->about, 0, 100) }}...</p>

                                <a class="fs-5 fw-bolder text-blue text-end m-0"
                                    href="/visit-tutor-profile/{{ $item->id_check }}/{{ $item->fname }}"><i
                                        class="bi bi-arrow-right ps-2 me-1 text-blue mt-1"></i> Start Learning</a>
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse
            </div>
        </div>
    </div>
@endsection


@section('customjs')
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>

    <script>
        $(".tutor").addClass('header-menu-active');
    </script>
@endsection
