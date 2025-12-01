<!-- MENU SIDEBAR-->
<div class="logo">
    <div class="toggle_sidebar">
        <i class="fa fa-bars toggling" aria-hidden="true" onclick="toggleSidebar(this)"></i>
    </div>

    <a href="/">
        <img src="{{ $sitelogo }}" alt="Cool Admin" class="weblogo" />
    </a>
</div>

<aside class="menu-sidebar d-lg-block" id="sidebar">

    <div class="menu-sidebar__content js-scrollbar1">
        <nav class="navbar-sidebar">
            <ul class="list-unstyled navbar__list">
                <li class="dashboard has-sub">
                    <a class="js-arrow" href="/admin/admindashboard">
                        <i class="fa fa-home"></i>
                            <span class="menutitle"> Dashboard </span>
                    </a>
                </li>
            </ul>


            <ul class="list-unstyled navbar__list">
                <li class="managepricings has-sub">
                    <a class="js-arrow" href="/admin/manage-pricings">
                        <i class="fa fa-usd"></i>
                            <span class="menutitle"> Manage Pricings </span>
                    </a>
                </li>
            </ul>


            <ul class="list-unstyled navbar__list">
                <li class="manageusersactivity has-sub">
                    <a class="js-arrow" href="/admin/all-users">
                        <i class="fa fa-users"></i>
                            <span class="menutitle"> Users Activity </span>
                    </a>
                </li>
            </ul>

            <ul class="list-unstyled navbar__list">
                <li class="reviews has-sub">
                    <a class="js-arrow" href="/admin/all-reviews">
                        <i class="fa fa-star"></i>
                            <span class="menutitle"> Reviews </span>
                    </a>
                </li>
            </ul>

            <ul class="list-unstyled navbar__list">
                <li class="shiftsactivity has-sub">
                    <a class="js-arrow" href="/admin/fix-shifts">
                        <i class="fa fa-clock-o"></i>
                            <span class="menutitle"> Shifts </span>
                    </a>
                </li>
            </ul>

            <ul class="list-unstyled navbar__list">
                <li class="schedules has-sub">
                    <a class="js-arrow" href="/admin/all-schedules">
                        <i class="fa fa-calendar-check-o"></i>
                            <span class="menutitle"> Schedules </span>
                    </a>
                </li>
            </ul>

            <ul class="list-unstyled navbar__list">
                <li class="bookings has-sub">
                    <a class="js-arrow" href="/admin/all-bookings">
                        <i class="fa fa-bookmark-o"></i>
                            <span class="menutitle"> Bookings </span>
                    </a>
                </li>
            </ul>

            <ul class="list-unstyled navbar__list">
                <li class="courses has-sub">
                    <a class="js-arrow" href="/admin/all-courses">
                        <i class="fa fa-book"></i>
                            <span class="menutitle"> Courses </span>
                    </a>
                </li>
            </ul>

            <ul class="list-unstyled navbar__list">
                <li class="faqs has-sub">
                    <a class="js-arrow" href="/admin/manage-frequently-asked-questions">
                        <i class="fa fa-book"></i>
                            <span class="menutitle"> FAQs </span>
                    </a>
                </li>
            </ul>

            <ul class="list-unstyled navbar__list">
                <li class="pptxs has-sub">
                    <a class="js-arrow" href="/admin/show-powerpoints">
                        <i class="fa fa-file-powerpoint-o"></i>
                            <span class="menutitle"> Powerpoints </span>
                    </a>
                </li>
            </ul>

            <ul class="list-unstyled navbar__list">
                <li class="payments has-sub">
                    <a class="js-arrow" href="/admin/payments">
                        <i class="fa fa-usd"></i>
                            <span class="menutitle"> Payments </span>
                    </a>
                </li>
            </ul>


            <ul class="list-unstyled navbar__list">
                <li class="siteinfo has-sub">
                    <a class="js-arrow" href="/admin/site-information-setup">
                        <i class="fa fa-sitemap"></i>
                            <span class="menutitle"> Site Information </span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>

<!-- END MENU SIDEBAR-->
