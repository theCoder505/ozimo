@extends('userpanel.layout.app')

@section('title')
    Our All Courses | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
@endsection


@section('content')
    <div class="main-container">
        <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">
        <img src="/assets/media/shape/sign-2.svg" class="sign-bg-2" alt="">

        <div class="container py-10">

            <h3 class="mb-3">All Courses</h3>

            <div class="row">
                @forelse ($all_courses as $course_item)
                    <div class="col-md-3 my-2">
                        <div class="courses-img">
                            <img src="{{ $course_item->image }}" alt="">
                        </div>
                        <div class="bg-light py-2 pb-3 px-3">
                            <h3 class="fw-bolder text-gray-700 mt-5 fs-5">
                                {{ $course_item->title }}</h3>
                            <pre class="text-gray-700 mt-5">{{ $course_item->short_desc }}</pre>
                            <a class="btn text-center text-gray-600 bg-gray-200 w-100"
                                href="/student/enroll-particular-course/{{ $course_item->sno }}">
                                Enroll </a>
                        </div>

                    </div>
                @empty
                    <h3>No Related Course Yet!</h3>
                @endforelse
            </div>
        </div>
    </div>
@endsection


@section('customjs')
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>

    <script>
        $(".courses").addClass('header-menu-active');
    </script>
@endsection
