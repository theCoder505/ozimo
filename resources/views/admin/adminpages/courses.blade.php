@extends('admin.layouts.app')

@section('title')
    See All Courses | {{ $appname }}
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
                                    All Courses
                                </h2>
                            </div>
                        </div>


                        <div class="overflow_auto">
                            <table class="table table-striped" id="usersList">
                                <thead>
                                    <tr>
                                        <th scope="col">Course By</th>
                                        <th scope="col">Course Image</th>
                                        <th scope="col">Course Title</th>
                                        <th scope="col">Course Syllabus</th>
                                        <th scope="col">View Course</th>
                                        <th scope="col">Remove Course</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($courses_data as $key => $item)
                                        <tr>
                                            @csrf
                                            @forelse ($users_data as $user)
                                                @if ($user->id_check == $item->user_id)
                                                    <td>
                                                        <center>
                                                            <img src="{{ $user->user_image }}" alt="No Image"
                                                                class="user_image my-2">
                                                            <p>{{ $user->fname }} {{ $user->lname }}</p>
                                                        </center>
                                                    </td>
                                                @endif
                                            @empty
                                            @endforelse

                                            <td>
                                                <center>
                                                    <img src="{{ $item->image }}" alt="No Image" class="course_img my-2">
                                                </center>
                                            </td>

                                            <td>
                                                {{ $item->title }}
                                            </td>

                                            <td>
                                                {{ Str::substr($item->syllabus, 0, 100) }}...
                                            </td>

                                            <td>
                                                <a href="/student/enroll-particular-course/{{ $item->sno }}"
                                                    target="_blank" class="btn px-3 btn-dark btn-sm">Click</a>
                                            </td>

                                            <td>
                                                <a href="/admin/remove-course/{{ $item->sno }}"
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
        $(".courses").addClass("active");

        let table = new DataTable('#usersList');
    </script>
@endsection
