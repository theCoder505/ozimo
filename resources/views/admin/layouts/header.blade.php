<!-- HEADER MOBILE-->
<header class="header-mobile d-block d-lg-none">
    <div class="header-mobile__bar">
        <div class="container-fluid">
            <div class="header-mobile-inner">
                <a class="logo" href="/">
                    <img src="{{ $sitelogo }}" alt="{{ $appname }}" />
                </a>
                <button class="hamburger hamburger--slider" type="button">
                    <span class="hamburger-box">
                        <span class="hamburger-inner"></span>
                    </span>
                </button>
            </div>
        </div>
    </div>
    <nav class="navbar-mobile">
        <div class="container-fluid">
            <ul class="navbar-mobile__list list-unstyled">

                <li class="dashboard has-sub">
                    <a class="js-arrow" href="/admin/admindashboard">
                        <i class="fa fa-home"></i>Dashboard</a>
                </li>


                <li class="managepricings has-sub">
                    <a class="js-arrow" href="/admin/manage-pricings">
                        <i class="fa fa-usd"></i>Manage Pricings</a>
                </li>


                <li class="manageusersactivity has-sub">
                    <a class="js-arrow" href="/admin/all-users">
                        <i class="fa fa-users"></i>Users Activity</a>
                </li>


                <li class="reviews has-sub">
                    <a class="js-arrow" href="/admin/all-reviews">
                        <i class="fa fa-star"></i>Reviews</a>
                </li>


                <li class="shiftsactivity has-sub">
                    <a class="js-arrow" href="/admin/fix-shifts">
                        <i class="fa fa-calendar-check-o"></i>Shifts</a>
                </li>

                <li class="schedules has-sub">
                    <a class="js-arrow" href="/admin/all-schedules">
                        <i class="fa fa-calendar-check-o"></i>Schedules</a>
                </li>


                <li class="bookings has-sub">
                    <a class="js-arrow" href="/admin/all-bookings">
                        <i class="fa fa-bookmark-o"></i>Bookings</a>
                </li>


                <li class="courses has-sub">
                    <a class="js-arrow" href="/admin/all-courses">
                        <i class="fa fa-book"></i>Courses</a>
                </li>

                <li class="courses has-sub">
                    <a class="js-arrow" href="/admin/show-powerpoints">
                        <i class="fa fa-file-powerpoint-o"></i> Powerpoints </a>
                </li>


                <li class="payments has-sub">
                    <a class="js-arrow" href="/admin/payments">
                        <i class="fa fa-usd"></i>Payments</a>
                </li>



                <li class="siteinfo has-sub">
                    <a class="js-arrow" href="/admin/site-information-setup">
                        <i class="fa fa-sitemap"></i>Site Information</a>
                </li>

                <li class="has-sub">
                    <a class="js-arrow" href="/admin/change-admin-email">
                        <i class="fa fa-envelope"></i>Change Email</a>
                </li>

                <li class="has-sub">
                    <a class="js-arrow" href="/admin/forget-password">
                        <i class="fa fa-key"></i>Password Settings</a>
                </li>

                <li>
                    <a href="/admin/logout"><i class="fa fa-sign-out"></i>
                        Logout</a>
                </li>
            </ul>
        </div>
    </nav>
</header>
<!-- END HEADER MOBILE-->
