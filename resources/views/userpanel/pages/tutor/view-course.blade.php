@extends('userpanel.layout.app')

@section('title')
    View Curse | {{ $appname }}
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
            <div class="row">
                <div class="col-lg-4 col-md-4 col-12">
                    <div class="courses-card  mb-4 mb-xl-6 w-100">
                        <div class="courses-img">
                            <img src="/assets/media/courses/bg-1.jpg" alt="">
                        </div>
                        <div class="py-2 pb-5 px-5">
                            <h3 class="fw-bolder text-gray-900 mt-5 fs-3">Healthy Mind, Healthy Body</h3>
                            <p class="text-gray-700 mt-5">
                                Let's discuss the many aspects of living a long, happy life
                                <br><br>
                                This course is free with your {{ $appname }} membership
                            </p>
                            <a href="#" class="button text-center text-gray-600 bg-gray-200 w-100">
                                <span class="w-100">Enroll</span>
                            </a>
                        </div>

                    </div>
                    <div class="card call-history mb-4 mb-xl-6">
                        <h4>AI Bot</h4>
                        <a href="#" class="button text-center d-flex justify-content-center">
                            Use AI bot
                        </a>
                    </div>

                </div>
                <div class="col-lg-8 col-md-8 col-12">
                    <div class="card mb-4 mb-xl-6">
                        <div class="card-body">
                            <h3 class="mb-3">Overview</h3>
                            <p class="text-gray-500 mb-0">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras nisl leo, dignissim eget
                                ultricies sed, iaculis eget felis. Phasellus nec ex sem. Vivamus aliquam tincidunt urna,
                                vitae auctor urna malesuada quis. Maecenas ut mollis dui. Nam in elit vitae augue lacinia
                                suscipit feugiat ac lorem. Etiam lacus elit, viverra non elementum vulputate, efficitur a
                                magna. Nulla facilisi. Nunc non ligula rhoncus, mattis nisi ac, sagittis libero. Mauris
                                eleifend mi ac molestie facilisis. Suspendisse elementum urna eget massa viverra, et
                                accumsan quam ornare. Proin laoreet lacus nulla, id ullamcorper ex sollicitudin et.
                                Pellentesque accumsan, felis non egestas pulvinar, nisl lectus tristique est, at posuere
                                lacus lectus eu nisi. Etiam tincidunt lorem ut blandit aliquam.
                                <br>
                                Aenean elementum felis sit amet scelerisque pretium. Proin a pharetra ligula. Donec dolor
                                erat, ultrices quis tincidunt vitae, euismod ut ex. Integer venenatis cursus enim, sit amet
                                interdum urna viverra quis. Cras quis libero massa. Integer a odio gravida, sollicitudin
                                orci at, porta tellus. Sed maximus arcu at congue porta. Donec consequat mauris cursus
                                tortor tincidunt, at tincidunt tellus posuere. Nullam blandit risus mi, vel egestas nisi
                                ornare sit amet. Morbi ac risus sit amet quam convallis bibendum in sed metus. Pellentesque
                                faucibus dignissim magna non congue. Pellentesque ultrices placerat velit nec tempus.
                                Curabitur commodo ante id neque placerat scelerisque.
                            </p>
                            <h3 class="mt-5 mb-3">Syllabus</h3>
                            <p class="text-gray-500 mb-0">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras nisl leo, dignissim eget
                                ultricies sed, iaculis eget felis. Phasellus nec ex sem. Vivamus aliquam tincidunt urna,
                                vitae auctor urna malesuada quis. Maecenas ut mollis dui. Nam in elit vitae augue lacinia
                                suscipit feugiat ac lorem. Etiam lacus elit, viverra non elementum vulputate, efficitur a
                                magna. Nulla facilisi. Nunc non ligula rhoncus, mattis nisi ac, sagittis libero. Mauris
                                eleifend mi ac molestie facilisis. Suspendisse elementum urna eget massa viverra, et
                                accumsan quam ornare. Proin laoreet lacus nulla, id ullamcorper ex sollicitudin et.
                                Pellentesque accumsan, felis non egestas pulvinar, nisl lectus tristique est, at posuere
                                lacus lectus eu nisi. Etiam tincidunt lorem ut blandit aliquam.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <h3 class="mb-3">Other Courses</h3>

            <div class="slick-slider">
                <div class="courses-card mx-3 my-6">
                    <div class="courses-img">
                        <img src="/assets/media/courses/bg-1.jpg" alt="">
                    </div>
                    <div class="py-2 pb-3 px-3">
                        <h3 class="fw-bolder text-gray-700 mt-5 fs-5">Healthy Mind, Healthy Body</h3>
                        <p class="text-gray-700 mt-5">
                            Let's discuss the many aspects of living a long, happy life
                            <br><br>
                            This course is free with your {{ $appname }} membership
                        </p>
                        <a href="#" class="button text-center text-gray-600 bg-gray-200 w-100">
                            <span class="w-100">Enroll</span>
                        </a>
                    </div>

                </div>
                <div class="courses-card mx-3 my-6">
                    <div class="courses-img">
                        <img src="/assets/media/courses/bg-1.jpg" alt="">
                    </div>
                    <div class="py-2 pb-3 px-3">
                        <h3 class="fw-bolder text-gray-700 mt-5 fs-5">Healthy Mind, Healthy Body</h3>
                        <p class="text-gray-700 mt-5">
                            Let's discuss the many aspects of living a long, happy life
                            <br><br>
                            This course is free with your {{ $appname }} membership
                        </p>
                        <a href="#" class="button text-center text-gray-600 bg-gray-200 w-100">
                            <span class="w-100">Enroll</span>
                        </a>
                    </div>

                </div>
                <div class="courses-card mx-3 my-6">
                    <div class="courses-img">
                        <img src="/assets/media/courses/bg-1.jpg" alt="">
                    </div>
                    <div class="py-2 pb-3 px-3">
                        <h3 class="fw-bolder text-gray-700 mt-5 fs-5">Healthy Mind, Healthy Body</h3>
                        <p class="text-gray-700 mt-5">
                            Let's discuss the many aspects of living a long, happy life
                            <br><br>
                            This course is free with your {{ $appname }} membership
                        </p>
                        <a href="#" class="button text-center text-gray-600 bg-gray-200 w-100">
                            <span class="w-100">Enroll</span>
                        </a>
                    </div>

                </div>
                <div class="courses-card mx-3 my-6">
                    <div class="courses-img">
                        <img src="/assets/media/courses/bg-1.jpg" alt="">
                    </div>
                    <div class="py-2 pb-3 px-3">
                        <h3 class="fw-bolder text-gray-700 mt-5 fs-5">Healthy Mind, Healthy Body</h3>
                        <p class="text-gray-700 mt-5">
                            Let's discuss the many aspects of living a long, happy life
                            <br><br>
                            This course is free with your {{ $appname }} membership
                        </p>
                        <a href="#" class="button text-center text-gray-600 bg-gray-200 w-100">
                            <span class="w-100">Enroll</span>
                        </a>
                    </div>

                </div>
                <div class="courses-card mx-3 my-6">
                    <div class="courses-img">
                        <img src="/assets/media/courses/bg-1.jpg" alt="">
                    </div>
                    <div class="py-2 pb-3 px-3">
                        <h3 class="fw-bolder text-gray-700 mt-5 fs-5">Healthy Mind, Healthy Body</h3>
                        <p class="text-gray-700 mt-5">
                            Let's discuss the many aspects of living a long, happy life
                            <br><br>
                            This course is free with your {{ $appname }} membership
                        </p>
                        <a href="#" class="button text-center text-gray-600 bg-gray-200 w-100">
                            <span class="w-100">Enroll</span>
                        </a>
                    </div>

                </div>
                <div class="courses-card mx-3 my-6">
                    <div class="courses-img">
                        <img src="/assets/media/courses/bg-1.jpg" alt="">
                    </div>
                    <div class="py-2 pb-3 px-3">
                        <h3 class="fw-bolder text-gray-700 mt-5 fs-5">Healthy Mind, Healthy Body</h3>
                        <p class="text-gray-700 mt-5">
                            Let's discuss the many aspects of living a long, happy life
                            <br><br>
                            This course is free with your {{ $appname }} membership
                        </p>
                        <a href="#" class="button text-center text-gray-600 bg-gray-200 w-100">
                            <span class="w-100">Enroll</span>
                        </a>
                    </div>

                </div>
                <div class="courses-card mx-3 my-6">
                    <div class="courses-img">
                        <img src="/assets/media/courses/bg-1.jpg" alt="">
                    </div>
                    <div class="py-2 pb-3 px-3">
                        <h3 class="fw-bolder text-gray-700 mt-5 fs-5">Healthy Mind, Healthy Body</h3>
                        <p class="text-gray-700 mt-5">
                            Let's discuss the many aspects of living a long, happy life
                            <br><br>
                            This course is free with your {{ $appname }} membership
                        </p>
                        <a href="#" class="button text-center text-gray-600 bg-gray-200 w-100">
                            <span class="w-100">Enroll</span>
                        </a>
                    </div>

                </div>
                <div class="courses-card mx-3 my-6">
                    <div class="courses-img">
                        <img src="/assets/media/courses/bg-1.jpg" alt="">
                    </div>
                    <div class="py-2 pb-3 px-3">
                        <h3 class="fw-bolder text-gray-700 mt-5 fs-5">Healthy Mind, Healthy Body</h3>
                        <p class="text-gray-700 mt-5">
                            Let's discuss the many aspects of living a long, happy life
                            <br><br>
                            This course is free with your {{ $appname }} membership
                        </p>
                        <a href="#" class="button text-center text-gray-600 bg-gray-200 w-100">
                            <span class="w-100">Enroll</span>
                        </a>
                    </div>

                </div>
            </div>

            <div class="d-flex justify-content-center my-8">
                <button class="btn btn-primary-gradient px-md-16">Explore All Courses</button>
            </div>


        </div>
    </div>
@endsection


@section('customjs')
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>



    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">

    <script type="text/javascript" src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="https://code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.slick/1.4.1/slick.min.js"></script>

    <script>
        $('.slick-slider').slick({
            arrows: true,
            centerMode: true,
            centerPadding: '60px',
            slidesToShow: 4,
            slidesToScroll: 1,
            dots: false,
            responsive: [{
                    breakpoint: 1350,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 1,
                        infinite: true,
                        dots: false
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        centerMode: true,
                        centerPadding: '40px',
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 580,
                    settings: {
                        centerMode: true,
                        centerPadding: '40px',
                        slidesToShow: 1,
                        arrows: false,
                    }
                }
            ]
        });
    </script>
@endsection
