@extends('userpanel.layout.app')

@section('title')
    Wallet | {{ $appname }}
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
            <div class="d-flex justify-content-end mb-6">
                <button class="btn btn-primary">Advance</button>
            </div>

            <div class="card mb-4 mb-xl-6">
                <div class="card-header card-header-stretch pb-0">
                    <div class="card-title">
                        <h3 class="m-0">Payment Methods</h3>
                    </div>
                    <div class="card-toolbar m-0">
                        <ul class="nav nav-stretch nav-line-tabs border-transparent" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a id="kt_billing_creditcard_tab" class="nav-link fs-5 fw-bold me-5 active"
                                    data-bs-toggle="tab" role="tab" href="#kt_billing_creditcard">Credit / Debit
                                    Card</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a id="kt_billing_paypal_tab" class="nav-link fs-5 fw-bold" data-bs-toggle="tab"
                                    role="tab" href="#kt_billing_paypal">Paypal</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div id="kt_billing_payment_tab_content" class="card-body tab-content">
                    <div id="kt_billing_creditcard" class="tab-pane fade show active" role="tabpanel">
                        <div class="row gx-9 gy-6">
                            <div class="col-xl-12">
                                <div class="card card-dashed h-xl-100 flex-row flex-stack flex-wrap p-6">
                                    <div class="d-flex flex-column py-2">
                                        <div class="d-flex align-items-center fs-4 fw-bold mb-5">Marcus Morris
                                            <span class="badge badge-light-success fs-7 ms-2">Primary</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <img src="/assets/media/svg/card-logos/visa.svg" alt=""
                                                class="me-4" />
                                            <div>
                                                <div class="fs-4 fw-bold">Visa **** 1679</div>
                                                <div class="fs-6 fw-semibold text-gray-400">Card expires at 09/24</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center py-2">
                                        <button type="reset"
                                            class="btn btn-sm btn-light btn-active-light-primary me-3">Delete</button>
                                        <button class="btn btn-sm btn-light btn-active-light-primary"
                                            data-bs-toggle="modal" data-bs-target="#kt_modal_new_card">Edit</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="card card-dashed h-xl-100 flex-row flex-stack flex-wrap p-6">
                                    <div class="d-flex flex-column py-2">
                                        <div class="d-flex align-items-center fs-4 fw-bold mb-5">Jhon Larson</div>
                                        <div class="d-flex align-items-center">
                                            <img src="/assets/media/svg/card-logos/mastercard.svg" alt=""
                                                class="me-4" />
                                            <div>
                                                <div class="fs-4 fw-bold">Mastercard **** 1290</div>
                                                <div class="fs-6 fw-semibold text-gray-400">Card expires at 03/23</div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center py-2">
                                        <button type="reset"
                                            class="btn btn-sm btn-light btn-active-light-primary me-3">Delete</button>
                                        <button class="btn btn-sm btn-light btn-active-light-primary"
                                            data-bs-toggle="modal" data-bs-target="#kt_modal_new_card">Edit</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-10 d-flex justify-content-between flex-wrap gap-2">
                            <div>
                                <h3 class="mb-3">You have 2 active cards. <span
                                        class="fw-semibold text-gray-600">Another 3 are inactive</span></h3>
                            </div>
                            <a href="#" class="btn btn-primary px-6 align-self-center text-nowrap"
                                data-bs-toggle="modal" data-bs-target="#kt_modal_new_card">Add New Card</a>
                        </div>
                    </div>
                    <div id="kt_billing_paypal" class="tab-pane fade" role="tabpanel"
                        aria-labelledby="kt_billing_paypal_tab">
                        <h3 class="mb-5">My Paypal</h3>
                        <div class="text-gray-600 fs-6 fw-semibold mb-5">To use PayPal as your payment method, you will
                            need to make pre-payments each month before your bill is due.</div>
                        <form class="form">
                            <div class="mb-7 mw-350px">
                                <select name="timezone" data-control="select2" data-placeholder="Select an option"
                                    data-hide-search="true"
                                    class="form-select form-select-solid form-select-lg fw-semibold fs-6 text-gray-700">
                                    <option>Select an option</option>
                                    <option value="25">US $25.00</option>
                                    <option value="50">US $50.00</option>
                                    <option value="100">US $100.00</option>
                                    <option value="125">US $125.00</option>
                                    <option value="150">US $150.00</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Pay with Paypal</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card mb-4 mb-xl-6">
                <div class="card-header">
                    <div class="card-title">
                        <h3>Billing Address</h3>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row gx-9 gy-6">
                        <div class="col-xl-12">
                            <div class="card card-dashed h-xl-100 flex-row flex-stack flex-wrap p-6">
                                <div class="d-flex flex-column py-2">
                                    <div class="d-flex align-items-center fs-5 fw-bold mb-5">Address 1
                                        <span class="badge badge-light-success fs-7 ms-2">Primary</span>
                                    </div>
                                    <div class="fs-6 fw-semibold text-gray-600">Ap #285-7193 Ullamcorper Avenue
                                        <br />Amesbury HI 93373
                                        <br />US
                                    </div>
                                </div>
                                <div class="d-flex align-items-center py-2">
                                    <button type="reset"
                                        class="btn btn-sm btn-light btn-active-light-primary me-3">Delete</button>
                                    <button class="btn btn-sm btn-light btn-active-light-primary" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_new_address">Edit</button>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="card card-dashed h-xl-100 flex-row flex-stack flex-wrap p-6">
                                <div class="d-flex flex-column py-2">
                                    <div class="d-flex align-items-center fs-5 fw-bold mb-3">Address 2</div>
                                    <div class="fs-6 fw-semibold text-gray-600">Ap #285-7193 Ullamcorper Avenue
                                        <br />Amesbury HI 93373
                                        <br />US
                                    </div>
                                </div>
                                <div class="d-flex align-items-center py-2">
                                    <button type="reset"
                                        class="btn btn-sm btn-light btn-active-light-primary me-3">Delete</button>
                                    <button class="btn btn-sm btn-light btn-active-light-primary" data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_new_address">Edit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-10 d-flex justify-content-between flex-wrap gap-4">
                        <div>
                            <h3 class="mb-3">Tax Location</h3>
                            <div class="fw-semibold text-gray-600 fs-6">United States - 10% VAT</div>
                        </div>
                        <a href="#" class="btn btn-primary px-6 align-self-center text-nowrap"
                            data-bs-toggle="modal" data-bs-target="#kt_modal_new_address">Add New Address</a>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header card-header-stretch border-bottom border-gray-200">
                    <div class="card-title">
                        <h3 class="fw-bold m-0">Billing History</h3>
                    </div>
                    <div class="card-toolbar m-0">
                        <ul class="nav nav-stretch nav-line-tabs border-transparent" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a id="kt_billing_6months_tab" class="nav-link fs-5 fw-semibold me-3 active"
                                    data-bs-toggle="tab" role="tab" href="#kt_billing_months">Month</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a id="kt_billing_1year_tab" class="nav-link fs-5 fw-semibold me-3" data-bs-toggle="tab"
                                    role="tab" href="#kt_billing_year">Year</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a id="kt_billing_alltime_tab" class="nav-link fs-5 fw-semibold" data-bs-toggle="tab"
                                    role="tab" href="#kt_billing_all">All Time</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="tab-content">
                    <div id="kt_billing_months" class="card-body p-0 tab-pane fade show active" role="tabpanel"
                        aria-labelledby="kt_billing_months">
                        <div class="table-responsive">
                            <table class="table table-row-bordered align-middle gy-4 gs-9">
                                <thead
                                    class="border-bottom border-gray-200 fs-6 text-gray-600 fw-bold bg-light bg-opacity-75">
                                    <tr>
                                        <td class="min-w-150px">Date</td>
                                        <td class="min-w-250px">Description</td>
                                        <td class="min-w-150px">Amount</td>
                                        <td class="min-w-150px">Invoice</td>
                                        <td></td>
                                    </tr>
                                </thead>
                                <tbody class="fw-semibold text-gray-600">
                                    <tr>
                                        <td>Nov 01, 2020</td>
                                        <td>
                                            <a href="#">Invoice for Ocrober 2022</a>
                                        </td>
                                        <td>$123.79</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Oct 08, 2020</td>
                                        <td>
                                            <a href="#">Invoice for September 2022</a>
                                        </td>
                                        <td>$98.03</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Aug 24, 2020</td>
                                        <td>Paypal</td>
                                        <td>$35.07</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Aug 01, 2020</td>
                                        <td>
                                            <a href="#">Invoice for July 2022</a>
                                        </td>
                                        <td>$142.80</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Jul 01, 2020</td>
                                        <td>
                                            <a href="#">Invoice for June 2022</a>
                                        </td>
                                        <td>$123.79</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Jun 17, 2020</td>
                                        <td>Paypal</td>
                                        <td>$523.09</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Jun 01, 2020</td>
                                        <td>
                                            <a href="#">Invoice for May 2022</a>
                                        </td>
                                        <td>$123.79</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div id="kt_billing_year" class="card-body p-0 tab-pane fade" role="tabpanel"
                        aria-labelledby="kt_billing_year">
                        <div class="table-responsive">
                            <table class="table table-row-bordered align-middle gy-4 gs-9">
                                <thead
                                    class="border-bottom border-gray-200 fs-6 text-gray-600 fw-bold bg-light bg-opacity-75">
                                    <tr>
                                        <td class="min-w-150px">Date</td>
                                        <td class="min-w-250px">Description</td>
                                        <td class="min-w-150px">Amount</td>
                                        <td class="min-w-150px">Invoice</td>
                                        <td></td>
                                    </tr>
                                </thead>
                                <tbody class="fw-semibold text-gray-600">
                                    <tr>
                                        <td>Dec 01, 2021</td>
                                        <td>
                                            <a href="#">Billing for Ocrober 2022</a>
                                        </td>
                                        <td>$250.79</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Oct 08, 2021</td>
                                        <td>
                                            <a href="#">Statements for September 2022</a>
                                        </td>
                                        <td>$98.03</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Aug 24, 2021</td>
                                        <td>Paypal</td>
                                        <td>$35.07</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Aug 01, 2021</td>
                                        <td>
                                            <a href="#">Invoice for July 2022</a>
                                        </td>
                                        <td>$142.80</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Jul 01, 2021</td>
                                        <td>
                                            <a href="#">Statements for June 2022</a>
                                        </td>
                                        <td>$123.79</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Jun 17, 2021</td>
                                        <td>Paypal</td>
                                        <td>$23.09</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div id="kt_billing_all" class="card-body p-0 tab-pane fade" role="tabpanel"
                        aria-labelledby="kt_billing_all">
                        <div class="table-responsive">
                            <table class="table table-row-bordered align-middle gy-4 gs-9">
                                <thead
                                    class="border-bottom border-gray-200 fs-6 text-gray-600 fw-bold bg-light bg-opacity-75">
                                    <tr>
                                        <td class="min-w-150px">Date</td>
                                        <td class="min-w-250px">Description</td>
                                        <td class="min-w-150px">Amount</td>
                                        <td class="min-w-150px">Invoice</td>
                                        <td></td>
                                    </tr>
                                </thead>
                                <tbody class="fw-semibold text-gray-600">
                                    <tr>
                                        <td>Nov 01, 2021</td>
                                        <td>
                                            <a href="#">Billing for Ocrober 2022</a>
                                        </td>
                                        <td>$123.79</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Aug 10, 2021</td>
                                        <td>Paypal</td>
                                        <td>$35.07</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Aug 01, 2021</td>
                                        <td>
                                            <a href="#">Invoice for July 2022</a>
                                        </td>
                                        <td>$142.80</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Jul 20, 2021</td>
                                        <td>
                                            <a href="#">Statements for June 2022</a>
                                        </td>
                                        <td>$123.79</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Jun 17, 2021</td>
                                        <td>Paypal</td>
                                        <td>$23.09</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Jun 01, 2021</td>
                                        <td>
                                            <a href="#">Invoice for May 2022</a>
                                        </td>
                                        <td>$123.79</td>
                                        <td>
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">PDF</a>
                                        </td>
                                        <td class="text-right">
                                            <a href="#"
                                                class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>


	@include('userpanel.pages.student.wallet_modals')


@endsection


@section('customjs')
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>

    <script src="/assets/js/custom/utilities/modals/new-card.js"></script>
    <script src="/assets/js/custom/utilities/modals/new-address.js"></script>
@endsection
