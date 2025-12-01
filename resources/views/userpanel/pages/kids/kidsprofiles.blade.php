@extends('userpanel.layout.app')

@section('title')
    Your Profile | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">

    <style>
        .create_profile_first_step {
            background: #ffffff;
        }

        .add_user_img {
            cursor: pointer;
            width: 200px;
            height: 200px;
            margin: 0px auto;
            display: block;
        }

        .centered_inputs {
            display: flex;
            justify-content: center;
            align-items: center;
            grid-gap: 2rem;
            height: auto;
            margin-top: 3rem;
        }
    </style>
@endsection


@section('content')
    @forelse ($parentData as $item)
        <div class="main-container">
            <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">
            <img src="/assets/media/shape/sign-2.svg" class="sign-bg-2" alt="">
            <img src="/assets/media/shape/sign-3.svg" class="sign-bg-3" alt="">

            <div class="container py-10">

                <div class="card bublic-profile mb-4 mb-xl-6">
                    <div class="create_title mb-5">Update Profile Picture</div>

                    <form action="/kids/update-profile-picture" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="d-flex justify-content-center align-items-center mt-5">

                            <div class="profile-img">
                                <img src="/assets/media/flags/united-states.svg" alt="" class="rounded-pill flag">
                                @if ($item->user_image != '')
                                    <img src="{{ $item->user_image }}" class="img-fluid rounded-pill profile_image"
                                        alt="">
                                @else
                                    <img src="/assets/media/avatars/300-2.jpg" class="img-fluid rounded-pill profile_image"
                                        alt="">
                                @endif
                                <input type="file" hidden id="imageupload" name="user_image" accept="image/*" required
                                    onchange="showImage(this)">
                                <label class="upload-image" for="imageupload">
                                    <i class="fa fa-camera text-white"></i>
                                </label>
                            </div>


                        </div>
                        <div class="d-flex align-items-center justify-content-center gap-2 mb-1">
                            <img src="/assets/media/svg/badge-success.svg" alt="">
                            <h3 class="mb-0 fw-bolder text-dark">{{ $item->fname }} {{ $item->lname }}</h3>
                        </div>
                        <h4 class="text-gray-400 fw-semibold m-0 text-center mb-3">{{ $item->email }}</h4>
                        <div class="d-flex justify-content-center align-items-center gap-3 mt-7 mb-3">
                            <div class="card-toolbar m-0 d-flex align-items-center">
                                <button type="submit" class="btn btn-light-primary py-1 h-35px"> <i
                                        class="fa fa-wrench"></i> Save Update </button>
                            </div>
                            <a href="/kids/setting#change-password" class="btn w-125px btn-success h-35px py-2">Edit
                                Profile</a>
                            <a href="/kids/setting" class="btn w-125px btn-dark h-35px py-2">Setting</a>
                        </div>
                    </form>
                </div>












                <div class="create_title mb-5">Your All Added Profiles</div>

                @forelse ($profilesData as $profile_item)
                    <form action="/kids/update-existing-profile" method="post" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="profile_id" value="{{ $profile_item->profile_uid }}">
                        <div class="create_profile_first_step mb-5 row">
                            <div class="col-md-4">
                                <img src="{{ $profile_item->profileimg }}" alt="" class="add_user_img"
                                    onclick="triggerFile(this)">
                                <input type="file" name="user_image" class="d-none select_user_profile_img"
                                    onchange="showKidsImage(this)" accept="image/*">
                                <div class="centered_inputs">
                                    <input type="hidden" name="english_level" value="{{ $profile_item->englishlevel }}"
                                        class="eng_level">
                                    <div class="inputs_profile">
                                        <input type="text" class="create_profile_input" required placeholder="First name"
                                            name="profile_fname" value="{{ $profile_item->profilefname }}">
                                        <select name="age_range" id="" class="age_range">
                                            <option value="0">Age Range</option>
                                            <option @if ($profile_item->agerange == '4') selected @endif value="4">4
                                                Years
                                                Old</option>
                                            <option @if ($profile_item->agerange == '5') selected @endif value="5">5
                                                Years
                                                Old</option>
                                            <option @if ($profile_item->agerange == '6') selected @endif value="6">6
                                                Years
                                                Old</option>
                                            <option @if ($profile_item->agerange == '7') selected @endif value="7">7
                                                Years
                                                Old</option>
                                            <option @if ($profile_item->agerange == '8') selected @endif value="8">8
                                                Years
                                                Old</option>
                                            <option @if ($profile_item->agerange == '9') selected @endif value="9">9
                                                Years
                                                Old</option>
                                            <option @if ($profile_item->agerange == '10') selected @endif value="10">10
                                                Years Old</option>
                                            <option @if ($profile_item->agerange == '11') selected @endif value="11">11
                                                Years Old</option>
                                            <option @if ($profile_item->agerange == '12') selected @endif value="12">12
                                                Years Old</option>
                                            <option @if ($profile_item->agerange == '13') selected @endif value="13">13
                                                Years Old</option>
                                            <option @if ($profile_item->agerange == '14') selected @endif value="14">14
                                                Years Old</option>
                                            <option @if ($profile_item->agerange == '15') selected @endif value="15">15
                                                Years Old</option>
                                            <option @if ($profile_item->agerange == '16') selected @endif value="16">16
                                                Years Old</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="english_levels @if ($profile_item->englishlevel == '0') choosed_level @endif"
                                            data-level="0" onclick="chooseLevel(this)">
                                            <img src="/assets/media/business/beginner.jpg" alt=""
                                                class="choose_img">
                                            <div class="level_title">Beginner</div>
                                            <div class="short_info_title">My child has never taken an English class.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="english_levels @if ($profile_item->englishlevel == '1') choosed_level @endif"
                                            data-level="1" onclick="chooseLevel(this)">
                                            <img src="/assets/media/business/intermediate.jpg" alt=""
                                                class="choose_img">
                                            <div class="level_title">Intermediate</div>
                                            <div class="short_info_title">My child is familiar with the English
                                                alphabet
                                                and
                                                can answer yes/no questions.</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="english_levels @if ($profile_item->englishlevel == '2') choosed_level @endif"
                                            data-level="2" onclick="chooseLevel(this)">
                                            <img src="/assets/media/business/advanced.jpg" alt=""
                                                class="choose_img">
                                            <div class="level_title">Advanced</div>
                                            <div class="short_info_title">My child can discuss topics like family
                                                and
                                                hobbies and read simple sentences.</div>
                                        </div>
                                    </div>
                                </div>


                            </div>

                            <div class="col-12 mt-5">
                                <center>
                                    <a class="btn btn-dark px-5" target="_blank"
                                        href="/kids/profile/details/{{ $profile_item->profile_uid }}"> <i
                                            class="fa fa-eye"></i></a>
                                    <button class="btn btn-info px-5 mx-2"> <i class="fa fa-pencil"></i> </button>
                                    <a class="btn btn-danger px-5"
                                        href="/kids/profile/remove-profile/{{ $profile_item->profile_uid }}"> <i
                                            class="fa fa-trash"></i></a>
                                </center>
                            </div>
                        </div>

                    </form>
                @empty
                @endforelse

            </div>
        </div>

        </div>


    @empty
    @endforelse
@endsection


@section('customjs')
    <script>
        $(".profile").addClass("header-menu-active");
        $(".profile").addClass("active");
        $(".footer").remove();
    </script>
@endsection
