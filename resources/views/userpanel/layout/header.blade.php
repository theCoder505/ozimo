<div id="kt_app_header" class="app-header w-100 bg-transparent shadow-none pt-8">
    <div class=" container container-fluid d-flex align-items-stretch justify-content-between">
        <div class="d-flex align-items-center flex-grow-1">
            @if (!Cookie::get('logger_type'))
                <a href="/">
                    <img alt="Logo" src="{{ asset($sitelogo) }}" class="h-lg-65px h-50px z-index-3">
                </a>
            @elseif(Cookie::get('logger_type') == 'student')
                <a href="/student/profile">
                    <img alt="Logo" src="{{ asset($sitelogo) }}" class="h-lg-65px h-50px z-index-3">
                </a>
            @else
                <a href="/{{ Cookie::get('logger_type') }}/dashboard">
                    <img alt="Logo" src="{{ asset($sitelogo) }}" class="h-lg-65px h-50px z-index-3">
                </a>
            @endif

        </div>
        <div class="d-flex align-items-stretch justify-content-between" id="kt_app_header_wrapper">
            <div class="app-header-menu app-header-mobile-drawer align-items-stretch" data-kt-drawer="true"
                data-kt-drawer-name="app-header-menu" data-kt-drawer-activate="{default: true, lg: false}"
                data-kt-drawer-overlay="true" data-kt-drawer-width="225px" data-kt-drawer-direction="end"
                data-kt-drawer-toggle="#kt_app_header_menu_toggle" data-kt-swapper="true"
                data-kt-swapper-mode="{default: 'append', lg: 'prepend'}"
                data-kt-swapper-parent="{default: '#kt_app_body', lg: '#kt_app_header_wrapper'}">
                <div class="menu menu-rounded menu-column menu-lg-row my-5 my-lg-0 align-items-stretch fw-semibold px-2 px-lg-0"
                    id="kt_app_header_menu" data-kt-menu="true">




                    @if (!Cookie::get('logger_type'))
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2 ">
                            <a href="/" class="menu-link header-menu-hover home">
                                <span class="menu-title">Home</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/view-all-tutors" class="menu-link header-menu-hover tutor">
                                <span class="menu-title">Tutor</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/explore-all-courses" class="menu-link header-menu-hover courses">
                                <span class="menu-title">Courses</span>
                            </a>
                        </div>
                        {{-- <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <span class="menu-link header-menu-hover">
                                <span class="menu-title">Group Lessons</span>
                            </span>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <span class="menu-link header-menu-hover">
                                <span class="menu-title">Resources</span>
                            </span>
                        </div> --}}
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/kids" class="menu-link header-menu-hover kids">
                                <span class="menu-title">Kids</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/business" class="menu-link header-menu-hover business">
                                <span class="menu-title">Business</span>
                            </a>
                        </div>
                    @endif


                    @if (Cookie::get('logger_type') && Cookie::get('logger_type') == 'kids')
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/view-all-tutors" class="menu-link header-menu-hover tutor">
                                <span class="menu-title">Tutors</span>
                            </a>
                        </div>

                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/kids/dashboard" class="menu-link header-menu-hover dashboard">
                                <span class="menu-title">Dashboard</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/kids/profile" class="menu-link header-menu-hover profile">
                                <span class="menu-title">Profile</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/kids/setting" class="menu-link header-menu-hover setting">
                                <span class="menu-title">Setting</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/wallet" class="menu-link header-menu-hover wallet">
                                <span class="menu-title">Wallet</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/chat" class="menu-link header-menu-hover chat">
                                <span class="menu-title">Chats</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/kids/private-call-history" class="menu-link header-menu-hover call_history">
                                <span class="menu-title">Calls</span>
                            </a>
                        </div>
                        {{-- <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/student/book-lesson" class="menu-link header-menu-hover book_schedule">
                                <span class="menu-title">Book Schedule</span>
                            </a>
                        </div> --}}
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/student/schedule-requests" class="menu-link header-menu-hover schedule-requests">
                                <span class="menu-title">Requests</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/student/bookings" class="menu-link header-menu-hover bookings">
                                <span class="menu-title">Bookings</span>
                            </a>
                        </div>

                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/student/blocklists" class="menu-link header-menu-hover blocklist">
                                <span class="menu-title">
                                    Blocks
                                </span>
                            </a>
                        </div>

                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/student/favouritelists" class="menu-link header-menu-hover favourites">
                                <span class="menu-title">
                                    <i class="fa fa-heart bell_icon" aria-hidden="true"></i>
                                </span>
                            </a>
                        </div>
                    @endif




                    @if (Cookie::get('logger_type') && Cookie::get('logger_type') == 'student')
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/view-all-tutors" class="menu-link header-menu-hover tutor">
                                <span class="menu-title">Tutors</span>
                            </a>
                        </div>

                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/student/profile" class="menu-link header-menu-hover profile">
                                <span class="menu-title">Dashboard</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/setting" class="menu-link header-menu-hover setting">
                                <span class="menu-title">Setting</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/wallet" class="menu-link header-menu-hover wallet">
                                <span class="menu-title">Wallet</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/chat" class="menu-link header-menu-hover chat">
                                <span class="menu-title">Chats</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/student/private-call-history" class="menu-link header-menu-hover call_history">
                                <span class="menu-title">Calls</span>
                            </a>
                        </div>
                        {{-- <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/student/book-lesson" class="menu-link header-menu-hover book_schedule">
                                <span class="menu-title">Book Schedule</span>
                            </a>
                        </div> --}}
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/student/schedule-requests"
                                class="menu-link header-menu-hover schedule-requests">
                                <span class="menu-title">Requests</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/student/bookings" class="menu-link header-menu-hover bookings">
                                <span class="menu-title">Bookings</span>
                            </a>
                        </div>

                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/student/blocklists" class="menu-link header-menu-hover blocklist">
                                <span class="menu-title">
                                    Blocks
                                </span>
                            </a>
                        </div>

                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/student/favouritelists" class="menu-link header-menu-hover favourites">
                                <span class="menu-title">
                                    <i class="fa fa-heart bell_icon" aria-hidden="true"></i>
                                </span>
                            </a>
                        </div>
                    @endif




                    @if (Cookie::get('logger_type') && Cookie::get('logger_type') == 'tutor')
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2 ">
                            <a href="/tutor/dashboard" class="menu-link header-menu-hover dashboard">
                                <span class="menu-title">Dashboard</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2 ">
                            <a href="/tutor/private-profile" class="menu-link header-menu-hover profile">
                                <span class="menu-title">Profile</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2 ">
                            <a href="/tutor/setting" class="menu-link header-menu-hover setting">
                                <span class="menu-title">Setting</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2 ">
                            <a href="/wallet" class="menu-link header-menu-hover wallet">
                                <span class="menu-title">Wallet</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2 ">
                            <a href="/chat" class="menu-link header-menu-hover chat">
                                <span class="menu-title">Chats</span>
                            </a>
                        </div>
                        {{-- <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2 ">
                            <a href="/call-history" class="menu-link header-menu-hover call_history">
                                <span class="menu-title">Calls</span>
                            </a>
                        </div> --}}
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2 ">
                            <a href="/tutor/shifts" class="menu-link header-menu-hover shifts">
                                <span class="menu-title">Shifts</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2 ">
                            <a href="/tutor/schedules" class="menu-link header-menu-hover schedules">
                                <span class="menu-title">Schedules</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2 ">
                            <a href="/tutor/schedule-requests" class="menu-link header-menu-hover schedule-requests">
                                <span class="menu-title">Requests</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2 ">
                            <a href="/tutor/bookings" class="menu-link header-menu-hover bookings">
                                <span class="menu-title">Bookings</span>
                            </a>
                        </div>
                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2 ">
                            <a href="/tutor/my-reviews" class="menu-link header-menu-hover reviews">
                                <span class="menu-title">Reviews</span>
                            </a>
                        </div>

                        <div data-kt-menu-placement="bottom-start"
                            class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                            <a href="/notifications" class="menu-link header-menu-hover notifications">
                                <span class="menu-title">
                                    <i class="fa fa-bell bell_icon" aria-hidden="true"></i>
                                </span>
                            </a>
                        </div>
                    @endif




                    <div data-kt-menu-placement="bottom-start"
                        class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                        <a href="/frequently-asked-questions" class="menu-link header-menu-hover favourites">
                            <span class="menu-title">
                                Faqs 
                            </span>
                        </a>
                    </div>




                    <div id="google_element"></div>

                    {{-- <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}" data-kt-menu-placement="bottom-start"
                        class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">
                        <span class="menu-link py-2 px-3">
                            <img class="w-25px h-25px rounded-4 me-2"
                                src="{{ asset('assets/media/flags/united-states.svg') }}" alt="">
                            <span class="menu-title">Eng</span>
                            <span class="menu-arrow"></span>
                        </span>
                        <div class="menu-sub menu-sub-lg-down-accordion menu-sub-lg-dropdown px-lg-2 py-lg-4 w-lg-200px"
                            style="">
                            <div class="menu-item px-2">
                                <a href="/#" class="menu-link d-flex px-5 active">
                                    <span class="symbol symbol-20px me-4">
                                        <img class="rounded-1"
                                            src="{{ asset('assets/media/flags/united-states.svg') }}" alt="">
                                    </span>English</a>
                            </div>
                            <div class="menu-item px-2">
                                <a href="/#" class="menu-link d-flex px-5">
                                    <span class="symbol symbol-20px me-4">
                                        <img class="rounded-1" src="{{ asset('assets/media/flags/spain.svg') }}"
                                            alt="">
                                    </span>Spanish</a>
                            </div>
                            <div class="menu-item px-2">
                                <a href="/#" class="menu-link d-flex px-5">
                                    <span class="symbol symbol-20px me-4">
                                        <img class="rounded-1" src="{{ asset('assets/media/flags/germany.svg') }}"
                                            alt="">
                                    </span>German</a>
                            </div>
                            <div class="menu-item px-2">
                                <a href="/#" class="menu-link d-flex px-5">
                                    <span class="symbol symbol-20px me-4">
                                        <img class="rounded-1" src="{{ asset('assets/media/flags/japan.svg') }}"
                                            alt="">
                                    </span>Japanese
                                </a>
                            </div>
                            <div class="menu-item px-2">
                                <a href="/#" class="menu-link d-flex px-5">
                                    <span class="symbol symbol-20px me-4">
                                        <img class="rounded-1" src="{{ asset('assets/media/flags/france.svg') }}"
                                            alt="">
                                    </span>French
                                </a>
                            </div>
                            <div class="menu-item px-2">
                                <a href="/#" class="menu-link d-flex px-5">
                                    <span class="symbol symbol-20px me-4">
                                        <img class="rounded-1" src="{{ asset('assets/media/flags/pakistan.svg') }}"
                                            alt="">
                                    </span>Urdu
                                </a>
                            </div>
                            <div class="menu-item px-2">
                                <a href="/#" class="menu-link d-flex px-5">
                                    <span class="symbol symbol-20px me-4">
                                        <img class="rounded-1" src="{{ asset('assets/media/flags/australia.svg') }}"
                                            alt="">
                                    </span>Australia
                                </a>
                            </div>
                            <div class="menu-item px-2">
                                <a href="/#" class="menu-link d-flex px-5">
                                    <span class="symbol symbol-20px me-4">
                                        <img class="rounded-1" src="{{ asset('assets/media/flags/belgium.svg') }}"
                                            alt="">
                                    </span>Dutch
                                </a>
                            </div>
                            <div class="menu-item px-2">
                                <a href="/#" class="menu-link d-flex px-5">
                                    <span class="symbol symbol-20px me-4">
                                        <img class="rounded-1" src="{{ asset('assets/media/flags/india.svg') }}"
                                            alt="">
                                    </span>Hindi
                                </a>
                            </div>
                            <div class="menu-item px-2">
                                <a href="/#" class="menu-link d-flex px-5">
                                    <span class="symbol symbol-20px me-4">
                                        <img class="rounded-1" src="{{ asset('assets/media/flags/brazil.svg') }}"
                                            alt="">
                                    </span>Brazil
                                </a>
                            </div>
                        </div>
                    </div> --}}

                    @if (Cookie::get('logger_type'))
                        <a href="/logout"
                            class="btn btn-primary-gradient h-45px py-2 fs-7 d-flex align-items-center">Logout</a>
                    @else
                        <div class="sign_up_mobile">
                            <div class="menu-item">
                                <a href="/sign-in" class="menu-link">Sign In</a>
                            </div>
                            <div class="menu-item">
                                <a href="/sign-up-tutor" class="menu-link">Tutor sign Up</a>
                            </div>
                            <div class="menu-item">
                                <a href="/sign-up-student" class="menu-link flex-stack">Student sign Up</a>
                            </div>
                            <div class="menu-item">
                                <a href="/sign-up-kids" class="menu-link flex-stack">Kids sign Up</a>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2 sign_up_desktop">

                            <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
                                data-kt-menu-placement="bottom-start"
                                class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">

                                <div class="">
                                    <button class="btn btn-primary-line h-45px py-2 fs-7 d-flex align-items-center"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Sign
                                        In</button>

                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px py-3"
                                        data-kt-menu="true">

                                        <div class="menu-item px-3">
                                            <a href="/sign-in" class="menu-link px-3">Tutor sign In</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="/sign-in" class="menu-link flex-stack px-3">Student sign In</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="/sign-in" class="menu-link flex-stack px-3">Kids sign In</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div data-kt-menu-trigger="{default: 'click', lg: 'hover'}"
                                data-kt-menu-placement="bottom-start"
                                class="menu-item menu-lg-down-accordion menu-sub-lg-down-indention me-0 me-lg-2">

                                <div class="">
                                    <button class="btn btn-primary-gradient h-45px py-2 fs-7 d-flex align-items-center"
                                        data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Sign
                                        Up</button>

                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px py-3"
                                        data-kt-menu="true">

                                        <div class="menu-item px-3">
                                            <a href="/sign-up-tutor" class="menu-link px-3">Tutor sign Up</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="/sign-up-student" class="menu-link flex-stack px-3">Student sign
                                                Up</a>
                                        </div>
                                        <div class="menu-item px-3">
                                            <a href="/sign-up-kids" class="menu-link flex-stack px-3">Kids sign Up</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>
            <div class="app-navbar flex-shrink-0">
                <div class="app-navbar-item d-lg-none ms-2 me-n3" title="Show header menu">
                    <div class="btn btn-icon btn-active-color-primary w-35px h-35px" id="kt_app_header_menu_toggle">
                        <i class="bi bi-list fs-2hx"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>




<div class="ringingCall d-none">
    <a href="" class="recive_call">
        <img src="/conferenceassets/images/ringing.gif" alt="">
    </a>
</div>



<style>
    .VIpgJd-ZVi9od-ORHb-OEVmcd {
        display: none;
    }

    .skiptranslate {
        margin-top: -40px;
    }

    #google_element {
        /* position: relative; */
        /* top: 0.4rem; */
    }

    .goog-te-gadget {
        color: transparent !important;
        margin-top: 1rem;
        margin-right: 1rem;
    }

    .goog-te-gadget {
        color: transparent;
    }

    .skiptranslate.goog-te-gadget span {
        display: none;
    }

    .goog-te-gadget .goog-te-combo {
        width: 70px;
    }

    .VIpgJd-ZVi9od-ORHb {
        display: none;
    }

    .ringingCall {
        width: 200px;
        height: 200px;
        padding: 10px;
        background: #f15238;
        border-radius: 10px;
        box-shadow: 0px 0px 10px 0px #f93f3f;
        position: fixed;
        right: 1rem;
        bottom: 1rem;
        z-index: 200;
    }


    .recive_call,
    .recive_call img {
        width: 100%;
        height: 100%;
    }






    /* new google translator codes  */
</style>


{{-- @if (Cookie::get('logger_type') && Cookie::get('logger_type') == 'tutor')
    @include('userpanel.layout.tutor_menu')
@endif --}}


{{-- @if (Cookie::get('logger_type') && Cookie::get('logger_type') == 'student')
    @include('userpanel.layout.student_menu')
@endif --}}
