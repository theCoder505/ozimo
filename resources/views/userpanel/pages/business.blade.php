@extends('userpanel.layout.app')

@section('title')
    Welcome To Business Page | {{ $appname }}
@endsection


@section('content')
    <div class="main-container">
        <img src="assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">
        <img src="assets/media/shape/sign-2.svg" class="sign-bg-2" alt="">
        <img src="assets/media/shape/sign-3.svg" class="sign-bg-3" alt="">

        <div class="container py-10 position-relative">
            <div
                class="w-100 h-600px rounded-2 px-10 overflow-hidden mt-3 overflow-hidden position-relative d-flex justify-content-center align-items-center">
                <img src="./assets/media/business/successful-connected-business-people.jpg"
                    class="w-100 image-fit w-100 h-100 position-absolute" alt="">
                <div class="card py-10 px-7 px-md-10 z-index-3 w-md-500px w-340px text-center flex-center">
                    <h1 class="" style="font-size: 40px;">Unlock your company's
                        global potential</h1>
                    <p class="fs-4">{{ $appname }} equips your team with the real-world English skills to succeed
                        anywhere through
                        specialized private English tutoring from any device.</p>
                    <a href="/sign-in" class="btn btn-primary w-md-200px">Get Quole</a>
                </div>
            </div>

            <div class="row py-10">
                <div class="col-lg-5 col-md-6 mt-7 offset-lg-1">
                    <img src="./assets/media/business/why-ozimo.jpg" class="w-100 rounded-2 shadow-lg" alt="">
                </div>
                <div class="col-lg-5 col-md-6 mt-7 d-flex flex-column justify-content-center">
                    <h1 class="text-dark mt-10" style="font-size: 40px;">Why {{ $appname }}?</h1>
                    <p class="w-md-75 w-100 fs-4">{{ $appname }} gives instant access to private lessons with hundreds
                        of patient,
                        professional native English speaking tutors from the UK, US, Australia, Canada and more</p>
                </div>
            </div>
        </div>
        <div class="bg-primary py-15">
            <div class="container">

                <div class="row py-10">
                    <div class="col-lg-5 offset-lg-1 col-md-6 mt-7 d-flex flex-column justify-content-center">
                        <h5>ONLY WITH {{ $appname }}</h5>
                        <h1 class="text-white" style="font-size: 40px;">Personalized Learning</h1>
                        <p class="w-md-75 text-white w-100 fs-4 mt-7">{{ $appname }} offers a wide range of teachers specializing in
                            various fields such as marketing, business administration, secretarial, etc. in the fields of
                            medicine, engineering and science..</p>
                        <a href="/sign-in" class="btn btn-warning w-md-200px">Get Quole</a>
                    </div>
                    <div class="col-lg-6 mt-7 d-flex justify-content-center">
                        <div class="w-lg-400px h-lg-450px w-300px h-350px border rounded-3 overflow-hidden border-white border-5"
                            style="transform: rotate(-2deg);">
                            <img src="./assets/media/home/learn/learn-1.PNG" class="w-100 h-100 image-fit" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="pt-15">
            <div class="container">

                <div class="row py-10">
                    <div class="col-lg-3 col-md-4 col-12 flex-center text-center">
                        <img src="./assets/media/business/flexible-learning-project.jpg" class="h-100px" alt="">
                        <h1 class="mt-5">Flexibility in learning styles</h1>
                        <p>Choose tutors from your professional field. {{ $appname }} offers a wide variety
                            of professionals from different backgrounds. </p>
                    </div>
                    <div class="col-lg-3 col-md-4 col-12 flex-center text-center">
                        <img src="./assets/media/business/What-Are-B2B-Support-Ticket-Priority-Levels_Img0.webp"
                            class="h-100px" alt="">
                        <h1 class="mt-5">Priority in technical support</h1>
                        <p>Allocation of accounting team to provide fast and high quality service with priority in direct
                            technical support</p>
                    </div>
                    <div class="col-lg-3 col-md-4 col-12 flex-center text-center">
                        <img src="./assets/media/business/images.jpg" class="h-100px" alt="">
                        <h1 class="mt-5">Preparation of calculations</h1>
                        <p>Specialization Admin Laluh Al-Khattab</p>
                    </div>
                    <div class="col-lg-3 col-md-4 col-12 flex-center text-center">
                        <img src="./assets/media/business/hr-recruitment-thumbnail-v1.webp" class="h-100px" alt="">
                        <h1 class="mt-5">Employee Performance Dashboard</h1>
                        <p>You can review the recruitment of employees and follow their progress throughout the subscription
                            period</p>
                    </div>
                </div>
            </div>
        </div>


        <div class="pb-15">
            <div class="container">

                <div class="row">
                    <div class="col-lg-10 offset-lg-1">
                        <div class="row py-10">
                            <div class="col-lg-6 col-md-6 mt-7 px-8">
                                <img src="./assets/media/business/call.jpg" class="w-100 rounded-2 shadow-lg"
                                    alt="">
                            </div>
                            <div class="col-lg-6 col-md-6 mt-7 d-flex flex-column justify-content-center">
                                <p class="w-md-75  w-100 fs-4">Choose tutors from your professional field.

                                    {{ $appname }} offers a wide variety
                                    of professionals from different backgrounds. </p>
                                <a href="/sign-in" class="btn btn-warning w-md-200px">Get Quole</a>
                            </div>
                        </div>
                        <div class="row py-10 flex-row-reverse">
                            <div class="col-lg-6 col-md-6 mt-7 px-8">
                                <img src="./assets/media/business/schedule.png" class="w-100 rounded-2 shadow-lg"
                                    alt="">
                            </div>
                            <div class="col-lg-6 col-md-6 mt-7 d-flex flex-column justify-content-center">
                                <h1 class=" mt-10" style="font-size: 40px;">
                                    Lessons for
                                    any schedule</h1>
                                <p class="w-md-75  w-100 fs-4">Students can book ahead of time with their favorite tutors or
                                    call
                                    on-demand from anywhere,
                                    from any device.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-10 offset-lg-1">
                        <div class="row py-10">
                            <div class="col-lg-6 col-md-6 mt-7 px-8">
                                <img src="./assets/media/business/medium-shot-woman-working-as-travel-agent.jpg"
                                    class="w-100 rounded-2 shadow-lg" alt="">
                            </div>
                            <div class="col-lg-6 col-md-6 mt-7 d-flex flex-column justify-content-center">
                                <h1 class=" mt-10" style="font-size: 40px;">Private
                                    Tutoring</h1>
                                <p class="w-md-75  w-100 fs-4">Every student can focus on their individual needs and goals
                                    in 1-on-1 classes.</p>
                            </div>
                        </div>
                        <div class="row py-10 flex-row-reverse">
                            <div class="col-lg-6 col-md-6 mt-7 px-8">
                                <img src="./assets/media/business/english-books-stacks-table-working-space.jpg"
                                    class="w-100 rounded-2 shadow-lg" alt="">
                            </div>
                            <div class="col-lg-6 col-md-6 mt-7 d-flex flex-column justify-content-center">
                                <h1 class=" mt-10" style="font-size: 40px;">English for
                                    the real world</h1>
                                <p class="w-md-75  w-100 fs-4">Students build skills and confidence to navigate real world
                                    situations with ease through our conversation based methodology.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div
            class="w-100 h-400px px-10 overflow-hidden mt-3 overflow-hidden position-relative d-flex justify-content-center align-items-center">
            <img src="./assets/media/business/students-holding-network-graphic-overlay-banner.jpg"
                class="w-100 image-fit w-100 h-100 position-absolute" alt="">
            <div class="card bg-dark py-10 px-7 px-md-10 z-index-3 w-md-500px w-340px text-center flex-center">
                <h1 class="text-white" style="font-size: 40px;">Empower your global team today</h1>
                <a href="/sign-in" class="btn btn-primary w-md-200px">Get Quole</a>
            </div>
        </div>





        <div class="learning pt-20" id="tutor">

            <div class="container">
                <h1 class="text-center text-primary my-2 fs-1">MORE THAN ENGLISH</h1>
                <h1 class="mt-5 text-center" style="font-size: 40px;">Excel in multi-cultural business</h1>
                <p class="text-center fs-3 mb-7">On {{ $appname }}, students learn more than English - they develop
                    the
                    communication skills to stand out in their field.</p>
                <div class="row">
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12  mt-4">
                        <p class="text-center my-3 fs-4 text-gray-600">Improve your public speaking and presentation skills
                            with a marketing consultant from Toronto.</p>
                        <div class="tutor_learn_card">
                            <div class="image">
                                <img src="./assets/media/avatars/300-1.jpg" alt="">
                            </div>
                            <div class="info-content bg-white h-auto d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-dark fs-5 fw-semibold mb-1">Rebecca C</p>
                                    <p class="text-gray-500 fs-5 fw-semibold">Marketing Consultant</p>
                                </div>
                                <img class="w-25px h-25px rounded-4 me-2" src="assets/media/flags/albania.svg"
                                    alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12  mt-4">
                        <p class="text-center my-3 fs-4 text-gray-600">Build listening comprehension and aviation
                            vocabulary hearing the adventures of an international pilot.</p>
                        <div class="tutor_learn_card">
                            <div class="image">
                                <img src="./assets/media/avatars/300-13.jpg" alt="">
                            </div>
                            <div class="info-content bg-white h-auto d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-dark fs-5 fw-semibold mb-1">Robert J. W.</p>
                                    <p class="text-gray-500 fs-5 fw-semibold">Professional Pilot</p>
                                </div>
                                <img class="w-25px h-25px rounded-4 me-2" src="assets/media/flags/antigua-and-barbuda.svg"
                                    alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12  mt-4">
                        <p class="text-center my-3 fs-4 text-gray-600">Practice speaking while discussing the latest
                            technologies with a software engineer working in San Francisco.</p>
                        <div class="tutor_learn_card">
                            <div class="image">
                                <img src="./assets/media/avatars/300-15.jpg" alt="">
                            </div>
                            <div class="info-content bg-white h-auto d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-dark fs-5 fw-semibold mb-1">
                                        Michael M</p>
                                    <p class="text-gray-500 fs-5 fw-semibold">Software Engineer</p>
                                </div>
                                <img class="w-25px h-25px rounded-4 me-2" src="assets/media/flags/bahrain.svg"
                                    alt="">
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12  mt-4">
                        <p class="text-center my-3 fs-4 text-gray-600">Improve your public speaking and presentation skills
                            with a Toronto marketing consultant</p>
                        <div class="tutor_learn_card">
                            <div class="image">
                                <img src="./assets/media/avatars/300-12.jpg" alt="">
                            </div>
                            <div class="info-content bg-white h-auto d-flex justify-content-between align-items-center">
                                <div>
                                    <p class="text-dark fs-5 fw-semibold mb-1">Alana</p>
                                    <p class="text-gray-500 fs-5 fw-semibold">English Literature</p>
                                </div>
                                <img class="w-25px h-25px rounded-4 me-2" src="assets/media/flags/united-states.svg"
                                    alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>





        <div class="branding py-10">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-lg-between justify-content-center align-items-center gap-11">
                    <img src="./assets/media/home/branding/bizjournals.svg" alt="">
                    <img src="./assets/media/home/branding/cu2.svg" alt="">
                    <img src="./assets/media/home/branding/wsj.svg" alt="">
                    <img src="./assets/media/home/branding/americanBanker.svg" alt="">
                    <img src="./assets/media/home/branding/techCrunch.svg" alt="">
                    <img src="./assets/media/home/branding/yCombinator.svg" alt="">
                </div>
            </div>
        </div>


        <div class="d-flex justify-content-center my-20" id="contact">
            <!--begin::Card-->
            <div class="card rounded-3 w-md-550px shadow-lg">
                <!--begin::Card body-->
                <div class="card-body px-lg-20 px-10 py-lg-12 py-8">
                    <!--begin::Form-->


                    <form class="form w-100" action="/fillup-contact-form" method="POST">
                        @csrf
                        <div class="text-center mb-11">
                            <img src="../assets/media/logos/default-small.png" class="h-65px" alt="">
                            <h1 class="text-dark fw-bolder mb-3">Join {{ $appname }}</h1>
                            <div class="text-gray-500 fw-semibold fs-6">Get in touch to discuss how {{ $appname }} can
                                best support
                                your team.</div>
                        </div>
                        <div class="fv-row mb-6">
                            <input type="text" placeholder="Name" name="name" autocomplete="off"
                                class="form-control bg-transparent" required />
                        </div>
                        <div class="fv-row mb-6">
                            <input type="email" placeholder="Work Email" name="email" autocomplete="off"
                                class="form-control bg-transparent" required />
                        </div>
                        <div class="fv-row mb-6">
                            <input type="text" placeholder="Organization Name" name="org_name" autocomplete="off"
                                class="form-control bg-transparent" required />
                        </div>
                        <div class="fv-row mb-6">
                            <input type="text" placeholder="Role" name="role" autocomplete="off"
                                class="form-control bg-transparent" required />
                        </div>
                        <div class="fv-row mb-6">
                            <input type="text" placeholder="No of Student" name="nameof_student" autocomplete="off"
                                class="form-control bg-transparent" required />
                        </div>
                        <div class="fv-row mb-6">
                            <input type="text" placeholder="Phone Number" name="phone_nomber" autocomplete="off"
                                class="form-control bg-transparent" required />
                        </div>
                        <div class="fv-row mb-6">
                            <textarea type="text" placeholder="Description" name="description" autocomplete="off"
                                class="form-control bg-transparent h-100px" required></textarea>
                        </div>
                        <div class="d-grid mb-10">
                            <button type="submit" id="kt_sign_in_submit" class="btn btn-primary-gradient">
                                <span class="indicator-label">Submit</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>



    </div>
@endsection



@section('customjs')
    <script>
        $(".business").addClass("header-menu-active");
    </script>
@endsection
