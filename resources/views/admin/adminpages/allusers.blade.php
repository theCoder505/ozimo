@extends('admin.layouts.app')

@section('title')
    See All Users | {{ $appname }}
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

        .course_thumbnail_img {
            max-width: 100%;
            display: block;
            margin: 1rem auto;
        }

        .uppercase {
            text-transform: uppercase;
        }
    </style>
    <div class="main-content">
        <div class="section__content section__content--p30">
            <div class="container-fluid">


                <div class="col-12 allAlerts">
                    @if (session()->has('alertMsg'))
                        <div class="alert text-center alert-{{ session()->get('type') }} alert-dismissible fade show"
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
                                    All Users
                                </h2>
                            </div>
                        </div>


                        <div class="overflow_auto">
                            <table class="table table-striped" id="usersList">
                                <thead>
                                    <tr>
                                        <th scope="col">Image</th>
                                        <th scope="col">Full Name</th>
                                        <th scope="col">User Type</th>
                                        <th scope="col">Profile Type</th>
                                        <th scope="col">Approval</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($users_data as $key => $item)
                                        <tr>
                                            <form action="/admin/update-users-approval" method="post">
                                                @csrf

                                                <td>
                                                    <img src="{{ $item->user_image }}" alt="No Image" class="user_image">
                                                </td>

                                                <td>
                                                    <input type="hidden" value="{{ $item->id_check }}" name="serial">
                                                    {{ $item->fname }} {{ $item->lname }}
                                                </td>
                                                <td>
                                                    <div class="uppercase"> {{ $item->user_type }} </div>
                                                </td>
                                                
                                                <td>
                                                    @if ($item->user_image != '')
                                                        <div class="font-weight-bold text-success">Complete</div>
                                                    @else
                                                        <div class="font-weight-bold text-danger">Incomplete</div>
                                                    @endif
                                                </td>

                                                <td>
                                                    @if ($item->user_type == 'tutor')
                                                        <select name="approval_type" id="" class="form-control">
                                                            <option value="pending"
                                                                @if ($item->approval == 'pending') selected @endif>Pending
                                                            </option>
                                                            <option value="approved"
                                                                @if ($item->approval == 'approved') selected @endif>Approved
                                                            </option>
                                                        </select>
                                                    @else
                                                        <div class="text-secondary">AUTO APPROVAL</div>
                                                    @endif
                                                </td>

                                                <td>
                                                    <button type="button" class="btn btn-secondary btn-sm"
                                                        data-id="{{ $item->id_check }}" onclick="showUserProfile(this)">
                                                        <i class="fa fa-eye"></i>
                                                    </button>
                                                    <button type="submit" class="btn btn-success btn-sm">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                    <a href="/admin/remove-user/{{ $item->id_check }}"
                                                        class="btn btn-danger btn-sm">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                </td>
                                            </form>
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


    <div class="modal fade" id="usersPopUpModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-body">
                    <h2 class="text-center font-weight-bold my-3">User Details</h2>
                    <img src="" alt="" class="user_main_img">
                    <div class="row">
                        <a class="user_email col-md-4" href=""></a>
                        <div class="user_fname col-md-4"></div>
                        <div class="user_lname col-md-4"></div>
                        <div class="address1 col-md-4"></div>
                        <div class="address2 col-md-4"></div>
                        <div class="contact col-md-4"></div>
                        <div class="country col-md-4"></div>
                        <div class="language col-md-4"></div>
                        <div class="time_zone col-md-4"></div>
                        <div class="shift_times col-md-4"></div>
                        <div class="qualifications col-md-4"></div>
                        <div class="all_schedules col-md-4"></div>
                        <div class="Member_Since col-md-12"></div>

                        <div class="col-md-6 my-3">
                            <h5><b>View Tutor Introduction:</b></h5>
                            <video id="myVideo" class="w-100 h-100 intoduction_video" controls="">
                                <source src="" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>

                        <div class="col-md-6 my-3">
                            <h5><b>View Demo Class:</b></h5>
                            <video id="myVideo2" class="w-100 h-100 demo_video" controls="">
                                <source src="" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>



                    <div class="tutor_part d-none">
                        <div class="row certificates">
                            <h3 class="mt-3 text-dark col-12"><b>Qualification</b></h3>
                            <div class="col-md-3 my-1">
                                <h5><b>Major:</b> <span class="Major_name"></span> </h5>
                            </div>
                            <div class="col-md-3 my-1">
                                <h5><b>University:</b> <span class="University_name"></span> </h5>
                            </div>
                            <div class="col-md-3 my-1">
                                <h5><b>Starting Year:</b> <span class="Starting_year_name"></span> </h5>
                            </div>
                            <div class="col-md-3 my-1">
                                <h5><b>Ending Year:</b> <span class="Ending_year_name"></span> </h5>
                            </div>
                        </div>

                        <div class="row certificates">
                            <h3 class="mt-3 text-dark col-12"><b>Certificate</b></h3>
                            <div class="col-md-4 my-1">
                                <h5><b>Certificate:</b> <span class="certificate_name"></span> </h5>
                            </div>
                            <div class="col-md-4 my-1">
                                <h5><b>Starting Time:</b> <span class="StartingTime_name"></span> </h5>
                            </div>
                            <div class="col-md-4 my-1">
                                <h5><b>From:</b> <span class="From_name"></span> </h5>
                            </div>
                        </div>

                        <div class="row courses">
                            <h3 class="mt-3 text-dark col-12"><b>Course</b></h3>
                            <div class="col-md-6 my-1">
                                <h5><b>Course Title:</b></h5>
                                <div class="course_title"></div>
                                <img src="" alt="" class="course_thumbnail_img">
                                <a href="" target="_blank" rel="noopener noreferrer"
                                    class="btn btn-primary btn-sm px-5 check_course_file my-1">
                                    Check Course File
                                </a>
                            </div>
                            <div class="col-md-6 my-1">
                                <h5><b>Course Description:</b></h5>
                                <div class="course_description"></div>
                            </div>
                        </div>
                    </div>



                    <div class="mt-5">
                        <h5><b>About:</b></h5>
                        <p class="about_data"></p>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <script>
        $(".manageusersactivity").addClass("active");

        let table = new DataTable('#usersList');
    </script>
@endsection
