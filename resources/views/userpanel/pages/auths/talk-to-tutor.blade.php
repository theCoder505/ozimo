@extends('userpanel.layout.app')

@section('title')
    Talk To Tutor | {{ $appname }}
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

            <div class="d-flex flex-column flex-column-fluid flex-lg-row px-5">
                <div class="d-flex flex-center w-100 pb-15 mt-20">
                    <div class="card rounded-3 w-md-750px shadow-lg">
                        <div class="card-body px-sm-15 pt-20">
                            <h3 class="stepper-title fs-3 fw-bolder">Talk with a {{ $appname }} tutor for just 5$</h3>
                            <p class="text-gray-600 fs-5 mt-3"> Get a taste of {{ $appname }} with a 30-minute trial<br> lesson.</p>

                            <ul class="my-20">
                                <li class="text-gray-600 fs-5 mt-3">Meet with a native-speaking tutor</li>
                                <li class="text-gray-600 fs-5 mt-3">Get to know our lessons and courses</li>
                                <li class="text-gray-600 fs-5 mt-3">Start building a learning plan</li>
                            </ul>

                            <a href=""
                                class="btn btn-primary-line w-sm-150px w-100px h-45px">Call now</a>
                            <a href=""
                                class="btn btn-primary-gradient w-sm-150px w-100px h-45px">Schedule</a>


                            <a href="/student/profile"
                                class="mt-20 fs-3 text-primary text-end cursor-pointer d-block">skip</a>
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
