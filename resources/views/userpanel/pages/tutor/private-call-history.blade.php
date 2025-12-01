@extends('userpanel.layout.app')

@section('title')
    Private Call History | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
@endsection


@section('content')
    <div class="main-container">
        <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">
        <img src="/assets/media/shape/sign-2.svg" class="sign-bg-2" alt="">
        <img src="/assets/media/shape/sign-3.svg" class="sign-bg-3" alt="">

        <div class="container py-10">
            <div class="d-flex justify-content-between mb-7 flex-wrap gap-4">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bold fs-3 mb-1 d-block">Call List</span>
                    <span class="text-muted fw-semibold fs-7 d-block">Total 12,300 Calls</span>
                </h3>
                <div class="d-flex gap-3">
                    <form data-kt-search-element="form"
                        class="position-relative mb-3 w-225px bg-white rounded-2 px-3 h-40px" autocomplete="off">
                        <span
                            class="svg-icon svg-icon-2 svg-icon-lg-1 svg-icon-gray-900 position-absolute top-50 translate-middle-y ms-0">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect opacity="0.5" x="17.0365" y="15.1223" width="8.15546" height="2"
                                    rx="1" transform="rotate(45 17.0365 15.1223)" fill="currentColor"></rect>
                                <path
                                    d="M11 19C6.55556 19 3 15.4444 3 11C3 6.55556 6.55556 3 11 3C15.4444 3 19 6.55556 19 11C19 15.4444 15.4444 19 11 19ZM11 5C7.53333 5 5 7.53333 5 11C5 14.4667 7.53333 17 11 17C14.4667 17 17 14.4667 17 11C17 7.53333 14.4667 5 11 5Z"
                                    fill="currentColor"></path>
                            </svg>
                        </span>
                        <input type="text" class="search-input form-control form-control-flush ps-10 text-dark"
                            name="search" value="" placeholder="Search..." data-kt-search-element="input">
                    </form>

                    <div class="m-0">
                        <a href="#"
                            class="btn btn-sm btn-flex bg-body btn-color-gray-700 h-40px btn-active-color-primary fw-bold"
                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                            <span class="svg-icon svg-icon-6 svg-icon-muted me-1">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M19.0759 3H4.72777C3.95892 3 3.47768 3.83148 3.86067 4.49814L8.56967 12.6949C9.17923 13.7559 9.5 14.9582 9.5 16.1819V19.5072C9.5 20.2189 10.2223 20.7028 10.8805 20.432L13.8805 19.1977C14.2553 19.0435 14.5 18.6783 14.5 18.273V13.8372C14.5 12.8089 14.8171 11.8056 15.408 10.964L19.8943 4.57465C20.3596 3.912 19.8856 3 19.0759 3Z"
                                        fill="currentColor" />
                                </svg>
                            </span>
                            Filter
                            <span class="bi bi-chevron-down text-dark ms-3"></span>
                        </a>
                        <div class="menu menu-sub menu-sub-dropdown w-250px w-md-300px" data-kt-menu="true"
                            id="kt_menu_62cfa2c3add5b">
                            <div class="px-7 py-5">
                                <div class="fs-5 text-dark fw-bold">Filter Options</div>
                            </div>
                            <div class="separator border-gray-200"></div>
                            <div class="px-7 py-5">
                                <div class="mb-10">
                                    <label class="form-label fw-semibold">Time:</label>
                                    <div>
                                        <select class="form-select form-select-solid" data-kt-select2="true"
                                            data-placeholder="Select option" data-dropdown-parent="#kt_menu_62cfa2c3add5b"
                                            data-allow-clear="true">
                                            <option></option>
                                            <option value="1">all</option>
                                            <option value="2">1 Hour</option>
                                            <option value="3">6 Hour</option>
                                            <option value="4">12 Hour</option>
                                            <option value="5">24 Hour</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-10">
                                    <label class="form-label fw-semibold">Member Type:</label>
                                    <div class="d-flex">
                                        <label class="form-check form-check-sm form-check-custom form-check-solid me-5">
                                            <input class="form-check-input" type="checkbox" value="1" />
                                            <span class="form-check-label">Student</span>
                                        </label>
                                        <label class="form-check form-check-sm form-check-custom form-check-solid">
                                            <input class="form-check-input" type="checkbox" value="2"
                                                checked="checked" />
                                            <span class="form-check-label">Kids</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="mb-10">
                                    <label class="form-label fw-semibold">Notifications:</label>
                                    <div class="form-check form-switch form-switch-sm form-check-custom form-check-solid">
                                        <input class="form-check-input" type="checkbox" value=""
                                            name="notifications" checked="checked" />
                                        <label class="form-check-label">Enabled</label>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end">
                                    <button type="reset" class="btn btn-sm btn-light btn-active-light-primary me-2"
                                        data-kt-menu-dismiss="true">Reset</button>
                                    <button type="submit" class="btn btn-sm btn-primary"
                                        data-kt-menu-dismiss="true">Apply</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-11.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Robert Doe</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-chat-dots-fill fs-2 text-blue"></i></a>
                            <a href="#"><i class="bi bi-volume-down-fill fs-2hx text-warning"></i></a>
                            <a href="#"><i class="bi bi-file-earmark-pdf-fill fs-2 text-primary"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px symbol-circle cursor-pointer me-5" data-bs-toggle="tooltip"
                            data-kt-initialized="1" aria-describedby="tooltip774187">
                            <span class="symbol-label bg-light-success text-success fw-bold">N</span>
                        </div>
                        <div class="text-gray-800 text-hover-success fs-4 fw-bolder me-2">Neil Owen</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-file-earmark-pdf-fill fs-2 text-primary"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-6.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Olivia Wild</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-7.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Sean Bean</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-chat-dots-fill fs-2 text-blue"></i></a>
                            <a href="#"><i class="bi bi-volume-down-fill fs-2hx text-warning"></i></a>
                            <a href="#"><i class="bi bi-file-earmark-pdf-fill fs-2 text-primary"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-13.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Neil Owen</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-volume-down-fill fs-2hx text-warning"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-11.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Robert Doe</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-chat-dots-fill fs-2 text-blue"></i></a>
                            <a href="#"><i class="bi bi-volume-down-fill fs-2hx text-warning"></i></a>
                            <a href="#"><i class="bi bi-file-earmark-pdf-fill fs-2 text-primary"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px symbol-circle cursor-pointer me-5" data-bs-toggle="tooltip"
                            data-kt-initialized="1" aria-describedby="tooltip774187">
                            <span class="symbol-label bg-light-success text-success fw-bold">N</span>
                        </div>
                        <div class="text-gray-800 text-hover-success fs-4 fw-bolder me-2">Neil Owen</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-file-earmark-pdf-fill fs-2 text-primary"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-6.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Olivia Wild</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-7.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Sean Bean</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-chat-dots-fill fs-2 text-blue"></i></a>
                            <a href="#"><i class="bi bi-volume-down-fill fs-2hx text-warning"></i></a>
                            <a href="#"><i class="bi bi-file-earmark-pdf-fill fs-2 text-primary"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-13.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Neil Owen</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-volume-down-fill fs-2hx text-warning"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-11.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Robert Doe</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-chat-dots-fill fs-2 text-blue"></i></a>
                            <a href="#"><i class="bi bi-volume-down-fill fs-2hx text-warning"></i></a>
                            <a href="#"><i class="bi bi-file-earmark-pdf-fill fs-2 text-primary"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px symbol-circle cursor-pointer me-5" data-bs-toggle="tooltip"
                            data-kt-initialized="1" aria-describedby="tooltip774187">
                            <span class="symbol-label bg-light-success text-success fw-bold">N</span>
                        </div>
                        <div class="text-gray-800 text-hover-success fs-4 fw-bolder me-2">Neil Owen</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-file-earmark-pdf-fill fs-2 text-primary"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-6.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Olivia Wild</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-7.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Sean Bean</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-chat-dots-fill fs-2 text-blue"></i></a>
                            <a href="#"><i class="bi bi-volume-down-fill fs-2hx text-warning"></i></a>
                            <a href="#"><i class="bi bi-file-earmark-pdf-fill fs-2 text-primary"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-13.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Neil Owen</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-volume-down-fill fs-2hx text-warning"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-11.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Robert Doe</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-chat-dots-fill fs-2 text-blue"></i></a>
                            <a href="#"><i class="bi bi-volume-down-fill fs-2hx text-warning"></i></a>
                            <a href="#"><i class="bi bi-file-earmark-pdf-fill fs-2 text-primary"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px symbol-circle cursor-pointer me-5" data-bs-toggle="tooltip"
                            data-kt-initialized="1" aria-describedby="tooltip774187">
                            <span class="symbol-label bg-light-success text-success fw-bold">N</span>
                        </div>
                        <div class="text-gray-800 text-hover-success fs-4 fw-bolder me-2">Neil Owen</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-file-earmark-pdf-fill fs-2 text-primary"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-6.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Olivia Wild</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-7.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Sean Bean</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-chat-dots-fill fs-2 text-blue"></i></a>
                            <a href="#"><i class="bi bi-volume-down-fill fs-2hx text-warning"></i></a>
                            <a href="#"><i class="bi bi-file-earmark-pdf-fill fs-2 text-primary"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>
            <div class="card py-lg-3 py-2 shadow-xs px-lg-8 px-4 mb-4">
                <div class="d-flex justify-content-between align-items-center flex-md-row flex-column">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-40px me-5">
                            <img src="/assets/media/avatars/300-13.jpg" class="h-40 align-self-center rounded-pill"
                                alt="">
                        </div>
                        <div class="text-gray-800 text-hover-primary fs-4 fw-bolder me-2">Neil Owen</div>
                    </div>
                    <div class="d-flex align-items-center flex-sm-row flex-column">
                        <div class="d-flex gap-3 align-items-center my-sm-0 my-3">
                            <a href="#"><i class="bi bi-volume-down-fill fs-2hx text-warning"></i></a>
                            <a href="#"><i class="bi bi-record-circle fs-2 ms-1 text-danger"></i></a>
                        </div>
                        <div class="text-gray-600 fs-4 fw-semibold mx-6 me  -0">Nov 12, 2023 | 12:30 AM - 2:00 AM</div>
                    </div>
                </div>
            </div>


        </div>

    </div>
@endsection


@section('customjs')
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>

    <script>
        $(".call_history").addClass("active");
    </script>
@endsection
