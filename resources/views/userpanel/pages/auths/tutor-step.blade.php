@extends('userpanel.layout.app')

@section('title')
    Tutor Step | {{ $appname }}
@endsection

@section('customcss')
    <style>
        body {
            background-image: url('/assets/media/shape/sign-in-bg.svg');
        }

        [data-theme="dark"] body {
            background-image: url('/assets/media/shape/sign-in-bg.svg');
        }
    </style>
@endsection


@section('content')

    <body data-kt-name="metronic" id="kt_body" class="app-blank app-blank bgi-size-cover bgi-position-center bgi-no-repeat">



        <div class="d-flex flex-column flex-root" id="kt_app_root">
            <div class="d-flex flex-column flex-column-fluid flex-lg-row">
                <div class="d-flex flex-center w-100 p-10 py-20">
                    <div class="card rounded-3 w-md-750px shadow-lg">
                        <div class="card-body px-10 py-8">


                            <div class="d-flex flex-column stepper stepper-pills stepper-multistep"
                                id="kt_create_account_stepper">

                                <div class="d-flex flex-row-fluid justify-content-center pb-6 border-bottom">
                                    <div class="stepper-nav">
                                        <div class="stepper-item d-flex current" data-kt-stepper-element="nav">
                                            <div class="stepper-wrapper d-flex">
                                                <div class="stepper-icon rounded-circle me-2">
                                                    <i class="stepper-check fas fa-check"></i>
                                                    <span class="stepper-number">1</span>
                                                </div>
                                                <div class="stepper-label d-md-flex d-none">
                                                    <h3 class="stepper-title fs-4 text-gray-700 fw-normal">Info</h3>
                                                </div>
                                            </div>
                                            <div class="stepper-line w-sm-100px w-50px h-1px bg-gray-200 mx-3"></div>
                                        </div>
                                        <div class="stepper-item d-flex" data-kt-stepper-element="nav">
                                            <div class="stepper-wrapper d-flex">
                                                <div class="stepper-icon rounded-circle me-2">
                                                    <i class="stepper-check fas fa-check"></i>
                                                    <span class="stepper-number">2</span>
                                                </div>
                                                <div class="stepper-label d-md-flex d-none">
                                                    <h3 class="stepper-title fs-4 text-gray-700 fw-normal">Qualification
                                                    </h3>
                                                </div>
                                            </div>
                                            <div class="stepper-line w-sm-100px w-50px h-1px bg-gray-200 mx-3"></div>
                                        </div>
                                        <div class="stepper-item d-flex" data-kt-stepper-element="nav">
                                            <div class="stepper-wrapper d-flex">
                                                <div class="stepper-icon rounded-circle me-2">
                                                    <i class="stepper-check fas fa-check"></i>
                                                    <span class="stepper-number">3</span>
                                                </div>
                                                <div class="stepper-label d-md-flex d-none">
                                                    <h3 class="stepper-title fs-4 text-gray-700 fw-normal">Courses</h3>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-flex flex-column flex-lg-row-fluid py-5 pb-0">
                                    <div class="d-flex flex-center flex-column flex-column-fluid">
                                        {{-- /tutor/private-profile  --}}
                                        <form action="/update-tutor-steps" method="post" enctype="multipart/form-data"
                                            class="w-100">
                                            <div class="current" data-kt-stepper-element="content">
                                                @csrf
                                                <div class="w-100">
                                                    <h1 class="text-dark fw-bolder mb-4">Info</h1>
                                                    <div class="row">
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <input type="text" placeholder="First Name" required
                                                                name="first_name" autocomplete="off"
                                                                class="form-control bg-transparent" value="" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <input type="text" placeholder="Last Name" required
                                                                name="last_name" autocomplete="off"
                                                                class="form-control bg-transparent" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <input type="text" placeholder="Address1" required
                                                                name="address1" autocomplete="off"
                                                                class="form-control bg-transparent" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <input type="text" placeholder="Address2" required
                                                                name="address2" autocomplete="off"
                                                                class="form-control bg-transparent" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <input type="text" placeholder="City" required name="city"
                                                                autocomplete="off" class="form-control bg-transparent" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            @include('userpanel.pages.auths.select_country')
                                                        </div>
                                                        <div class="col-lg-12 mb-3">
                                                            <input type="text" placeholder="Zip Code" name="zip_code"
                                                                autocomplete="off" class="form-control bg-transparent" />
                                                        </div>
                                                        <div class="col-lg-12 mb-3">
                                                            <textarea type="text" placeholder="About" name="about" autocomplete="off" class="form-control bg-transparent"
                                                                id="" cols="30" rows="10"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>





                                            <div class="pending" data-kt-stepper-element="content">
                                                <div class="w-100">
                                                    <h1 class="text-dark fw-bolder mb-4">Qualification</h1>
                                                    <div class="row">
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <input type="text" placeholder="Major" name="major"
                                                                required autocomplete="off"
                                                                class="form-control bg-transparent" value="" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <input type="text" placeholder="Name of University"
                                                                name="uni_name" required autocomplete="off"
                                                                class="form-control bg-transparent" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <label for="">Start Year</label>
                                                            <input class="form-control" placeholder="Start Year"
                                                                type="text" name="start_year" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <label for="">End Year</label>
                                                            <input class="form-control" placeholder="End Year"
                                                                type="text" name="end_year" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <h1 class="text-dark fw-bolder mb-4">Introductory video</h1>
                                                            <label
                                                                class="btn btn-outline btn-outline-dashed justify-content-center flex-column bg-light-primary d-flex text-start p-6 mb-6 active">
                                                                <input class="btn-check" type="file"
                                                                    name="introductory_video" value="" required
                                                                    accept="video/*" onchange="detectVideoLength(this)">
                                                                <span
                                                                    class="fs-4 fw-bold text-primary text-center d-block mb-1">Upload
                                                                    Introductory Video</span>
                                                                <small class="text-center"> Video Of 2-5 Minutes </small>
                                                            </label>
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <h1 class="text-dark fw-bolder mb-4">Demo class video
                                                                <small>(Optional)</small>
                                                            </h1>
                                                            <label
                                                                class="btn btn-outline btn-outline-dashed justify-content-center flex-column bg-light-primary d-flex text-start p-6 mb-6 active">
                                                                <input class="btn-check" type="file"
                                                                    name="demo_class_video" value=""
                                                                    accept="video/*" onchange="detectVideoLength(this)">
                                                                <span
                                                                    class="fs-4 fw-bold text-primary text-center d-block mb-1">Upload
                                                                    Demo Class Video</span>
                                                                <small class="text-center"> Video Of 2-5 Minutes </small>
                                                            </label>
                                                        </div>
                                                        <div class="col-12">
                                                            <h1 class="text-dark fw-bolder mb-4">Certificate</h1>
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <input type="file" placeholder="Certificate"
                                                                name="certificate_file" required autocomplete="off"
                                                                class="form-control bg-transparent" value=""
                                                                accept=".jpg, .jpeg, .png, .gif, .pdf, .doc, .docx" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <input type="text" placeholder="Certificate From Where?"
                                                                name="certificate" required autocomplete="off"
                                                                class="form-control bg-transparent" value="" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <label for="">When</label>
                                                            <input class="form-control" name="certificate_when"
                                                                type="date" required />
                                                        </div>
                                                        <div class="col-lg-6 mb-3">
                                                            <label for="">From</label>
                                                            <input type="date" name="certificate_from" required
                                                                autocomplete="off" class="form-control bg-transparent" />
                                                        </div>


                                                        <div class="col-lg-12 mb-3">
                                                            <textarea type="text" placeholder="Previous Experience" name="prev_experience" autocomplete="off"
                                                                class="form-control bg-transparent" id="" cols="30" rows="10"></textarea>
                                                        </div>

                                                    </div>

                                                </div>
                                            </div>




                                            <div class="pending" data-kt-stepper-element="content">
                                                <div class="w-100">
                                                    <h1 class="text-dark fw-bolder mb-4">Language, Accent & Experience</h1>
                                                    <div class="row">
                                                        <div class="col-lg-12 mb-3">
                                                            <input type="text" placeholder="Additional Language Spoken"
                                                                name="add_lang_spoken" required autocomplete="off"
                                                                class="form-control bg-transparent" value="" />
                                                        </div>

                                                        @include('userpanel.pages.auths.lang_acc_exp')
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="pending" data-kt-stepper-element="content">
                                                <div class="w-100">
                                                    <div class="pb-8 pb-lg-10">
                                                        <h2 class="fw-bold text-dark">Your Are Done!</h2>
                                                        <div class="text-muted fw-semibold fs-6">If you need more info,
                                                            please
                                                            <a href="//demo1/dist/authentication/sign-in/basic.html"
                                                                class="link-primary fw-bold">Sign In</a>.
                                                        </div>
                                                    </div>
                                                    <div class="mb-0">
                                                        <div class="fs-6 text-gray-600 mb-5">Writing headlines for blog
                                                            posts is as much an art as it is a science and probably warrants
                                                            its own post, but for all advise is with what works for your
                                                            great &amp; amazing audience.</div>
                                                        <div
                                                            class="notice d-flex bg-light-warning rounded border-warning border border-dashed p-6">
                                                            <span class="svg-icon svg-icon-2tx svg-icon-warning me-4">
                                                                <svg width="24" height="24" viewBox="0 0 24 24"
                                                                    fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <rect opacity="0.3" x="2" y="2" width="20"
                                                                        height="20" rx="10"
                                                                        fill="currentColor" />
                                                                    <rect x="11" y="14" width="7" height="2"
                                                                        rx="1" transform="rotate(-90 11 14)"
                                                                        fill="currentColor" />
                                                                    <rect x="11" y="17" width="2" height="2"
                                                                        rx="1" transform="rotate(-90 11 17)"
                                                                        fill="currentColor" />
                                                                </svg>
                                                            </span>
                                                            <div class="d-flex flex-stack flex-grow-1">
                                                                <div class="fw-semibold">
                                                                    <h4 class="text-gray-900 fw-bold">We need your
                                                                        attention!</h4>
                                                                    <div class="fs-6 text-gray-700">To start using great
                                                                        tools, please, please
                                                                        <a href="#" class="fw-bold">Create Team
                                                                            Platform</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-stack mt-2">
                                                <div class="mr-2">
                                                    <button type="button" class="btn btn-lg me-3 px-0"
                                                        data-kt-stepper-action="previous">
                                                        <i class="bi bi-arrow-left" style="font-size: 35px;"></i>
                                                    </button>
                                                </div>
                                                <div>
                                                    <button type="submit" class="btn btn-lg btn-primary-gradient"
                                                        data-kt-stepper-action="submit">
                                                        <span class="indicator-label w-100px">Submit
                                                        </span>
                                                        <span class="indicator-progress">Please wait...
                                                            <span
                                                                class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                                    </button>
                                                    <button type="button" class="btn btn-lg btn-primary-gradient w-150px"
                                                        data-kt-stepper-action="next">Continue
                                                    </button>
                                                </div>
                                            </div>





                                            {{-- Connection Test Checking --}}




                                        </form>
                                    </div>
                                </div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>
        </div>











    </body>
@endsection


@section('customjs')
    <script>
        var hostUrl = "assets/";
    </script>
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>
    <script src="/assets/js/custom/utilities/modals/create-student.js"></script>
    <script src="/assets/js/widgets.bundle.js"></script>
    <script src="/assets/js/custom/widgets.js"></script>
@endsection
