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
                                        <form action="/update-student-steps" method="post">
                                            
                                            <div class="current" data-kt-stepper-element="content">
                                                @csrf
                                                <div class="w-100">
                                                    <h1 class="text-dark fw-bolder mb-4">Info</h1>
                                                    <div class="row">
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <input type="text" required placeholder="First Name" name="first_name"
                                                                autocomplete="off" class="form-control bg-transparent"
                                                                value="" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <input type="text" required placeholder="Last Name" name="last_name"
                                                                autocomplete="off" class="form-control bg-transparent" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <input type="text" required placeholder="Address1" name="address1"
                                                                autocomplete="off" class="form-control bg-transparent" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <input type="text" required placeholder="Address2" name="address2"
                                                                autocomplete="off" class="form-control bg-transparent" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <input type="text" required placeholder="City" name="city"
                                                                autocomplete="off" class="form-control bg-transparent" />
                                                        </div>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 mb-3">
                                                            <select name="state" aria-label="Select a Country" 
                                                                data-control="select2" data-required placeholder="Select a Country..."
                                                                class="form-select form-select-lg fw-semibold rounded-1" required name="state_name">
                                                                <option value="">Select a Country...</option>
                                                                <option data-kt-flag="flags/afghanistan.svg" value="AF">
                                                                    Afghanistan</option>
                                                                <option data-kt-flag="flags/aland-islands.svg"
                                                                    value="AX">Aland Islands</option>
                                                                <option data-kt-flag="flags/albania.svg" value="AL">
                                                                    Albania</option>
                                                                <option data-kt-flag="flags/algeria.svg" value="DZ">
                                                                    Algeria</option>
                                                                <option data-kt-flag="flags/american-samoa.svg"
                                                                    value="AS">American Samoa</option>
                                                                <option data-kt-flag="flags/andorra.svg" value="AD">
                                                                    Andorra</option>
                                                                <option data-kt-flag="flags/angola.svg" value="AO">
                                                                    Angola</option>
                                                                <option data-kt-flag="flags/anguilla.svg" value="AI">
                                                                    Anguilla</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-lg-12 mb-3">
                                                            <input type="text" required placeholder="Zip Code" name="zip_code"
                                                                autocomplete="off" class="form-control bg-transparent" />
                                                        </div>
                                                        <div class="col-lg-12 mb-3">
                                                            <textarea type="text" required placeholder="About" required name="about" autocomplete="off" class="form-control bg-transparent"
                                                                id="" cols="30" rows="10"></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="" data-kt-stepper-element="content">
                                                <div class="w-100">
                                                    <h1 class="text-dark fw-bolder mb-4">English Level</h1>
                                                    <div class="mb-10 fv-row">
                                                        <div class="row mb-2" data-kt-buttons="true">
                                                            <div class="col d-flex flex-column align-items-center">
                                                                <label
                                                                    class="btn btn-outline btn-outline-solid w-100px w-md-100 btn-active-light-primary w-100 position-relative overflow-hidden h-100px">
                                                                    <input type="radio" class="btn-check"
                                                                        name="lang_level" value="0" />
                                                                    <span class=""></span>
                                                                </label>
                                                                <div class="form-text text-center text-gray-900">No
                                                                    proficiency</div>
                                                            </div>
                                                            <div class="col d-flex flex-column align-items-center">
                                                                <label
                                                                    class="btn btn-outline btn-outline-solid w-100px w-md-100 btn-active-light-primary w-100 position-relative overflow-hidden active h-100px">
                                                                    <input type="radio" class="btn-check"
                                                                        name="lang_level" checked="checked"
                                                                        value="25" />
                                                                    <span
                                                                        class="bg-primary bottom-0 d-block w-40px h-35px position-absolute start-0 z-index-1"></span>
                                                                </label>
                                                                <div class="form-text text-center text-gray-900"> Low
                                                                    proficiency</div>
                                                            </div>
                                                            <div class="col d-flex flex-column align-items-center">
                                                                <label
                                                                    class="btn btn-outline btn-outline-solid w-100px w-md-100 btn-active-light-primary w-100 h-100px overflow-hidden position-relative">
                                                                    <input type="radio" class="btn-check"
                                                                        name="lang_level" value="50" />
                                                                    <span
                                                                        class="bg-primary bottom-0 d-block w-60px h-50px position-absolute start-0 z-index-1"></span>
                                                                </label>
                                                                <div class="form-text text-center text-gray-900">
                                                                    Intermediate proficiency</div>
                                                            </div>
                                                            <div class="col d-flex flex-column align-items-center">
                                                                <label
                                                                    class="btn btn-outline btn-outline-solid w-100px w-md-100 btn-active-light-primary w-100 h-100px overflow-hidden position-relative">
                                                                    <input type="radio" class="btn-check"
                                                                        name="lang_level" value="75" />
                                                                    <span
                                                                        class="bg-primary bottom-0 d-block w-80px h-70px position-absolute start-0 z-index-1"></span>
                                                                </label>
                                                                <div class="form-text text-center text-gray-900">Upper
                                                                    intermediate proficiency</div>
                                                            </div>
                                                            <div class="col d-flex flex-column align-items-center">
                                                                <label
                                                                    class="btn btn-outline btn-outline-solid w-100px w-md-100 btn-active-light-primary w-100 h-100px overflow-hidden position-relative">
                                                                    <input type="radio" class="btn-check"
                                                                        name="lang_level" value="100" />
                                                                    <span
                                                                        class="bg-primary bottom-0 d-block w-100 h-100px position-absolute start-0 z-index-1"></span>
                                                                </label>
                                                                <div class="form-text text-center text-gray-900">High
                                                                    proficiency</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <h1 class="text-dark fw-bolder mb-6">What are your learning goals?</h1>
                                                    <div class="mb-10 fv-row" data-kt-buttons="true">
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2">
                                                            <input type="radio" class="btn-check" name="learn_goal"
                                                                value="Prepare for a tes" />
                                                            <span>Prepare for a test</span>
                                                        </label>
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2 active">
                                                            <input type="radio" class="btn-check" name="learn_goal"
                                                                value="Travel abroad" />
                                                            <span>Travel abroad</span>
                                                        </label>
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2">
                                                            <input type="radio" class="btn-check" name="learn_goal"
                                                                value="Just for fun" />
                                                            <span>Just for fun</span>
                                                        </label>
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2">
                                                            <input type="radio" class="btn-check" name="learn_goal"
                                                                value="Thrive at university" />
                                                            <span>Thrive at university</span>
                                                        </label>
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2">
                                                            <input type="radio" class="btn-check" name="learn_goal"
                                                                value="Grow your career" />
                                                            <span>Grow your career</span>
                                                        </label>
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2">
                                                            <input type="radio" class="btn-check" name="learn_goal"
                                                                value="Other" />
                                                            <span>Other</span>
                                                        </label>
                                                    </div>
                                                    <h1 class="text-dark fw-bolder mb-6">Which topics would you like to
                                                        focus on?</h1>
                                                    <div class="mb-10 fv-row" data-kt-buttons="true">
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2 active">
                                                            <input type="radio" class="btn-check" name="topic"
                                                                value="Technology" />
                                                            <span>Technology</span>
                                                        </label>
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2">
                                                            <input type="radio" class="btn-check" name="topic"
                                                                value="Healthcare" />
                                                            <span>Healthcare</span>
                                                        </label>
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2">
                                                            <input type="radio" class="btn-check" name="topic"
                                                                value="Science" />
                                                            <span>Science</span>
                                                        </label>
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2">
                                                            <input type="radio" class="btn-check" name="topic"
                                                                value="Food" />
                                                            <span>Food</span>
                                                        </label>
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2">
                                                            <input type="radio" class="btn-check" name="topic"
                                                                value="Art" />
                                                            <span>Art</span>
                                                        </label>
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2">
                                                            <input type="radio" class="btn-check" name="topic"
                                                                value="IELTS" />
                                                            <span>IELTS</span>
                                                        </label>
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2">
                                                            <input type="radio" class="btn-check" name="topic"
                                                                value="TOEFL" />
                                                            <span>TOEFL</span>
                                                        </label>
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2">
                                                            <input type="radio" class="btn-check" name="topic"
                                                                value="Grammar" />
                                                            <span>Grammar</span>
                                                        </label>
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2">
                                                            <input type="radio" class="btn-check" name="topic"
                                                                value="Sports Business" />
                                                            <span>Sports Business</span>
                                                        </label>
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2">
                                                            <input type="radio" class="btn-check" name="topic"
                                                                value="Movies" />
                                                            <span>Movies</span>
                                                        </label>
                                                        <label class="btn btn-light-primary py-2 px-4 mb-2 me-2">
                                                            <input type="radio" class="btn-check" name="topic"
                                                                value="Music" />
                                                            <span>Music</span>
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="" data-kt-stepper-element="content">
                                                <div class="w-100">
                                                    <h1 class="text-dark fw-bolder mb-4">Subscribe today. Your discount is
                                                        waiting.</h1>
                                                    <p class="text-gray-600 fs-4">Get access to all of {{ $appname }}'s lessons and
                                                        courses, <br /> taught by native speakers.</p>
                                                    <p class="text-gray-600 fs-4 mt-20 mb-20">Save today. Learn for life.
                                                    </p>
                                                    <button type="button" class="btn btn-primary-gradient mb-10">Explore plans</button>

                                                </div>
                                            </div>
                                            <div class="" data-kt-stepper-element="content">
                                                <div class="w-100">
                                                    <div class="pb-8 pb-lg-10">
                                                        <h2 class="fw-bold text-dark">Your Are Done!</h2>
                                                        <div class="text-muted fw-semibold fs-6">If you need more info,
                                                            please
                                                            <a href="//demo1/dist/authentication/sign-in/basic"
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
