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
                <img src="/assets/media/business/kids_videocall_learning.jpg"
                    class="w-100 image-fit w-100 h-100 position-absolute" alt="">
                <div class="py-10 px-7 px-md-10 z-index-3 w-md-500px w-340px text-center flex-center first_centered_bg">
                    <h1 class="" style="font-size: 40px;">Online English Learning for Kids</h1>
                    <p class="fs-4">{{ $appname }} 1-on-1 English classes for kids ages 4-15, taught by certified
                        native English speaking teachers from around the world.</p>
                    <a href="/sign-in" class="btn btn-primary w-md-250px"> Explore sign up to get started </a>
                </div>
            </div>

            <div class="row py-10">
                <div class="col-lg-5 col-md-6 mt-7 offset-lg-1">
                    <img src="/assets/media/business/teaching_student.png" class="w-100 rounded-2 shadow-lg" alt="">
                </div>
                <div class="col-lg-5 col-md-6 mt-7 d-flex flex-column justify-content-center">
                    <h1 class="text-dark mt-10" style="font-size: 40px;">Why {{ $appname }}?</h1>
                    <p class="w-md-75 w-100 fs-4">{{ $appname }} gives instant access to private lessons with hundreds
                        of patient,
                        professional native English speaking tutors from the UK, US, Australia, Canada and more</p>
                </div>
            </div>
        </div>
        <div class="py-15">
            <div class="container bg_dim_sky">

                <div class="row">
                    <div class="col-lg-5 offset-lg-1 col-md-6 mt-7 d-flex flex-column justify-content-center">
                        <h5>ONLY WITH {{ $appname }}</h5>
                        <h1 style="font-size: 40px;">Give {{ $appname }} Kids a try, for free</h1>
                        <p class="w-md-75 w-100 fs-4 mt-7">Unlock free games, quizzes, and workbooks when you sign up. No
                            subscription required.</p>
                        <a href="/sign-in" class="btn btn-warning w-md-200px">Join Now</a>
                    </div>
                    <div class="col-lg-6 mt-7 d-flex justify-content-center">
                        <div class="w-lg-400px h-lg-450px w-300px h-350px  rounded-3 overflow-hidden ">
                            <img src="/assets/media/business/ozimo_kids.webp" class="w-100 h-100 image-fit" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="pt-15">
            <div class="container">

                <h1 class="why_ozimo_kids">Why {{ $appname }} Kids?</h1>

                <div class="ozimo_kids">
                    <div class="ozimo_kids_items">
                        <img src="/assets/media/svg/lang_skills.svg" class="" alt="">
                        <h1 class="mt-5">Language Skills</h1>
                        <p>Instead than just having kids memorize word lists, teaching them numerous ways to interact
                            with language helps solidify new information. Tutors read passages, anecdotes, and prompts
                            to Kids, and Kids are expected to listen intently while conversing with their tutors
                            by providing answers and engaging in a range of topic discussions. </p>
                    </div>
                    <div class="ozimo_kids_items">
                        <img src="/assets/media/svg/real_communication.svg" class="" alt="">
                        <h1 class="mt-5">Real Communication</h1>
                        <p>{{ $appname }} Kids always has real-time conversations with live tutors. Compared to
                            simply memorizing words and phrases, this helps kids learn English more quickly and
                            effectively. In addition to being entertaining, our conversation-based method helps with the
                            development of other language skills including reading and listening comprehension.</p>
                    </div>
                    <div class="ozimo_kids_items">
                        <img src="/assets/media/svg/instruction.svg" class="" alt="">
                        <h1 class="mt-5">Individualized Instruction</h1>
                        <p>As they listen to children's inquiries and curiosities, {{ $appname }} Kids Tutors
                            adjust to each student's unique requirements and interests. This guarantees that Kids
                            receive the guidance and assistance required to help them become proficient language
                            learners.</p>
                    </div>
                </div>
            </div>
        </div>


        <div class="py-15 bg_dim_skyblue">
            <div class="container">

                <h1 class="why_ozimo_kids">{{ $appname }} Kids Courses</h1>

                <div class="ozimo_kids_stack">
                    <p>The Common European Framework of Reference, or CEFR, is used to determine the leveling of our
                        courses. The CEFR is a global framework for standardizing language proficiency. The scale goes from
                        A1 for absolute novices to C-level for language learners who are almost fluent. We provide classes
                        at {{ $appname }} Kids that range from A1 to C1. </p>
                    <img src="/assets/media/svg/ozimo_stack.svg" class="" alt="">
                    <center>
                        <a href="/explore-all-courses" class="btn btn-primary w-md-200px">Explore Our Courses</a>
                    </center>
                </div>
            </div>
        </div>


        <div class="choose_tutors_bg">
            <div class="container">

                <div class="row">
                    <div class="col-lg-10 offset-lg-1">
                        <div class="row py-10">
                            <div class="col-lg-6 col-md-6 mt-7 px-8">
                                <img src="/assets/media/business/parents_teaching.jpg" class="w-100 rounded-2 shadow-lg"
                                    alt="">
                            </div>
                            <div class="col-lg-6 col-md-6 mt-7 d-flex flex-column justify-content-center">
                                <h1 class=" mt-10" style="font-size: 40px;">
                                    How it works
                                </h1>
                                <p class="w-md-75  w-100 fs-4">Choose tutors from your professional field for your kids.
                                    {{ $appname }} offers a wide variety
                                    of professionals from different backgrounds. </p>
                                <a href="/sign-in" class="btn btn-warning w-md-200px">Get Quole</a>
                            </div>
                        </div>
                        <div class="row py-10 flex-row-reverse">
                            <div class="col-lg-6 col-md-6 mt-7 px-8">
                                <img src="/assets/media/business/schedule.png" class="w-100 rounded-2 shadow-lg"
                                    alt="">
                            </div>
                            <div class="col-lg-6 col-md-6 mt-7 d-flex flex-column justify-content-center">
                                <h1 class=" mt-10" style="font-size: 40px;">
                                    Lessons for any schedule
                                </h1>
                                <p class="w-md-75  w-100 fs-4">Kids can book ahead of time with their favorite tutors or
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
                                <img src="/assets/media/business/kidslearning.avif" class="w-100 rounded-2 shadow-lg"
                                    alt="">
                            </div>
                            <div class="col-lg-6 col-md-6 mt-7 d-flex flex-column justify-content-center">
                                <h1 class=" mt-10" style="font-size: 40px;">Trusted by parents across the globe</h1>
                                <p class="w-md-75  w-100 fs-4">{{ $appname }} Kids is a reputable and well-known
                                    brand. You can rely on us to provide your child with the utmost safety and that we will
                                    treat them with the respect and consideration they merit.</p>
                            </div>
                        </div>
                        <div class="row py-10 flex-row-reverse">
                            <div class="col-lg-6 col-md-6 mt-7 px-8">
                                <img src="/assets/media/business/english-books-stacks-table-working-space.jpg"
                                    class="w-100 rounded-2 shadow-lg" alt="">
                            </div>
                            <div class="col-lg-6 col-md-6 mt-7 d-flex flex-column justify-content-center">
                                <h1 class=" mt-10" style="font-size: 40px;">English for
                                    the real world</h1>
                                <p class="w-md-75  w-100 fs-4">We teach the lessons in very easy and fun way to make our
                                    kid students more engajed with English. {{ $appname }} tutors make it a real
                                    smooth learning.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



        <div class="learning learning_skyblue" id="tutor">
            <div class="container">
                <h1 class="why_ozimo_kids">Our Tutors</h1>
    
                <div class="row">
                    @forelse ($all_tutors as $item)
                        <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12  mt-4">
                            <div class="tutor_learn_card">
                                <div class="image">
                                    @if ($item->user_image != '')
                                        <img src="{{ $item->user_image }}" alt="">
                                    @else
                                        <img src="/assets/media/home/learn/learn-1.PNG" alt="">
                                    @endif
                                </div>
                                <div class="info-content bg-white h-auto tutors_item">
                                    <p class="text-dark fs-5 fw-semibold mb-1">{{ $item->fname }} {{ $item->lname }}</p>
                                    <p class="text-gray-500 fs-5 fw-semibold">{{ substr($item->about, 0, 100) }}...</p>
    
                                    <a class="fs-5 fw-bolder text-blue text-end m-0"
                                        href="/visit-tutor-profile/{{ $item->id_check }}/{{ $item->fname }}"><i
                                            class="bi bi-arrow-right ps-2 me-1 text-blue mt-1"></i> Start Learning</a>
                                </div>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>
            </div>
        </div>








        <div class="branding pt-20 pb-5">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-lg-between justify-content-center align-items-center gap-11">
                    <img src="/assets/media/home/branding/bizjournals.svg" alt="">
                    <img src="/assets/media/home/branding/cu2.svg" alt="">
                    <img src="/assets/media/home/branding/wsj.svg" alt="">
                    <img src="/assets/media/home/branding/americanBanker.svg" alt="">
                    <img src="/assets/media/home/branding/techCrunch.svg" alt="">
                    <img src="/assets/media/home/branding/yCombinator.svg" alt="">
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
                            <div class="text-gray-500 fw-semibold fs-6">Get in touch to discuss how {{ $appname }}
                                can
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
        $(".kids").addClass("header-menu-active");
    </script>
@endsection
