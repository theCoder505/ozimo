@extends('userpanel.layout.app')

@section('title')
    Sign Up As Student | {{ $appname }}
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
                    <div class="card rounded-3 w-md-550px shadow-lg">
                        <div class="card-body px-4 pt-lg-12 pt-8 pb-4">
                            <form action="/signup-new-student" method="POST">
                                @csrf
                                <div class="text-center mb-11">
                                    <img src="/assets/media/logos/default-small.png" class="h-65px" alt="">
                                    <h1 class="text-dark fw-bolder mb-3">Sign Up As A Student To {{ $appname }}</h1>
                                    <div class="text-gray-500 fw-semibold fs-6">Your Social Campaigns</div>
                                </div>
                                <div class="row g-3 mb-9">
                                    <div class="col-md-6">
                                        <a href="#"
                                            class="btn btn-flex btn-outline btn-text-gray-700 btn-active-color-primary bg-state-light flex-center text-nowrap w-100">
                                            <img alt="Logo" src="/assets/media/svg/brand-logos/google-icon.svg"
                                                class="h-15px me-3" />Sign in with Google</a>
                                    </div>
                                    <div class="col-md-6">
                                        <a href="#"
                                            class="btn btn-flex btn-outline btn-text-gray-700 btn-active-color-primary bg-state-light flex-center text-nowrap w-100">
                                            <img alt="Logo" src="/assets/media/svg/brand-logos/apple-black.svg"
                                                class="theme-light-show h-15px me-3" />
                                            <img alt="Logo" src="/assets/media/svg/brand-logos/apple-black-dark.svg"
                                                class="theme-dark-show h-15px me-3" />Sign in with Apple</a>
                                    </div>
                                </div>
                                <div class="separator separator-content my-14">
                                    <span class="w-125px text-gray-500 fw-semibold fs-7">Or with email</span>
                                </div>
                                <div class="fv-row mb-6">
                                    <input type="text" required placeholder="Email" name="email" autocomplete="off"
                                        class="form-control bg-transparent" />
                                </div>
                                <div class="fv-row mb-6">
                                    <input type="password" required placeholder="Password" name="password" autocomplete="off"
                                        class="form-control bg-transparent" />
                                </div>
                                <div class="fv-row mb-6">
                                    <label class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="toc" value="1" />
                                        <span class="form-check-label fw-semibold text-gray-700 fs-base ms-1">I Accept the
                                            <a href="#" class="ms-1 link-primary">Privacy Policy</a></span>
                                    </label>
                                </div>
                                <div class="d-grid mb-10">
                                    <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                                        <span class="indicator-label">Sign up</span>
                                        <span class="indicator-progress">Please wait...
                                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                    </button>
                                </div>
                                <div class="text-gray-500 text-center fw-semibold fs-6">Already A Member?
                                    <a href="/sign-in" class="link-primary">Sign In</a>
                                </div>
                            </form>


                            <div
                                class="notice d-flex bg-light-blue rounded border-blue border border-solid flex-shrink-0 p-2 flex-wrap flex-sm-nowrap justify-content-center justify-content-sm-start">
                                <img src="/assets/media/svg/kids.svg" alt="" class="h-55px me-3">
                                <div
                                    class="d-flex flex-stack flex-grow-1 flex-wrap justify-content-center justify-content-sm-between">
                                    <div class="mb-3 mb-md-0 fw-semibold">
                                        <h6 class="text-blue fw-bold fs-5">Creating an account for your child?</h6>
                                        <div class="fs-8 text-blue">We've got special tutors and courses just for kids.
                                        </div>
                                    </div>
                                    <a href="/sign-up-kids"
                                        class="btn btn-white px-6 btn-icon rounded-circle bg-hover-primary d-flex justify-content-center align-items-center">
                                        <img src="/assets/media/svg/arr003.svg" alt="" class="h-20px">
                                    </a>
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
        if (document.documentElement) {
            const defaultThemeMode = "system";
            const name = document.body.getAttribute("data-kt-name");
            let themeMode = localStorage.getItem("kt_" + (name !== null ? name + "_" : "") + "theme_mode_value");
            if (themeMode === null) {
                if (defaultThemeMode === "system") {
                    themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
                } else {
                    themeMode = defaultThemeMode;
                }
            }
            document.documentElement.setAttribute("data-theme", themeMode);
        }
    </script>

    <script>
        var hostUrl = "assets/";
    </script>
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>
    <script src="/assets/js/custom/authentication/sign-in/general.js"></script>
@endsection
