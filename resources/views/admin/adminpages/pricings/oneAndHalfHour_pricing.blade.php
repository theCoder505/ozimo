<div class="add_posts_form package3 mb-5 d-none">

    <div class="row">
        <div class="col">
            <h2 class="mb-2 mb-md-4 text-center title">
                Manage Pricing Plans For 1 hour & 30 Minutes Lessons/Week
            </h2>
        </div>
    </div>


    <div class="package_div">
        @forelse ($monthly_1AndHalfhrs_packages_details as $lite)
            <form action="/admin/update-package" method="post">
                @csrf

                <h3>Monthly Package</h3>
                <div class="row mt-4">
                    <input type="hidden" name="pacakage_type" value="{{ $lite->pacakage_type }}">
                    <input type="hidden" name="package_name" value="{{ $lite->package_name }}">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="text" class="form-control" required
                                placeholder="Package Amount (In €)" name="amount"
                                value="{{ $lite->package_amount }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="text" class="form-control" required
                                placeholder="Package Description" name="desc"
                                value="{{ $lite->package_description }}">
                        </div>
                    </div>
                </div>




                <div class="all_services">

                    @forelse ($monthly_1AndHalfhrs_packages as $package_list)
                        <div class="service_line">
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <input type="hidden" name="service_id[]"
                                        value="{{ $package_list->sno }}">
                                    <input type="text" class="form-control" required
                                        placeholder="Service Text" name="service_text[]"
                                        value="{{ $package_list->service_text }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <select name="service_option[]" id="" class="form-control">
                                        <option @if ($package_list->availibility == '1') selected @else @endif
                                            value="1">Available</option>
                                        <option @if ($package_list->availibility == '0') selected @else @endif
                                            value="0">Not Available</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <center>
                                        <a href="/admin/delete-package-service/{{ $package_list->sno }}"
                                            class="btn btn-sm btn-danger">
                                            Delete Service
                                        </a>
                                    </center>
                                </div>
                            </div>
                        </div>

                    @empty
                    @endforelse


                </div>

                <div class="btn btn-sm btn-primary mb-4 px-5" onclick="addservice(this)">Add Service
                </div>

                <center>
                    <button class="btn btn-dark px-5 mt-2 btn-lg">Update Package</button>
                </center>

            </form>

        @empty
        @endforelse
    </div>


    

    <div class="package_div">
        @forelse ($quarterly_1AndHalfhrs_packages_details as $lite)
            <form action="/admin/update-package" method="post">
                @csrf

                <h3>Quarterly Package</h3>
                <div class="row mt-4">
                    <input type="hidden" name="pacakage_type" value="{{ $lite->pacakage_type }}">
                    <input type="hidden" name="package_name" value="{{ $lite->package_name }}">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="text" class="form-control" required
                                placeholder="Package Amount (In €)" name="amount"
                                value="{{ $lite->package_amount }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="text" class="form-control" required
                                placeholder="Package Description" name="desc"
                                value="{{ $lite->package_description }}">
                        </div>
                    </div>
                </div>




                <div class="all_services">

                    @forelse ($quarterly_1AndHalfhrs_packages as $package_list)
                        <div class="service_line">
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <input type="hidden" name="service_id[]"
                                        value="{{ $package_list->sno }}">
                                    <input type="text" class="form-control" required
                                        placeholder="Service Text" name="service_text[]"
                                        value="{{ $package_list->service_text }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <select name="service_option[]" id="" class="form-control">
                                        <option @if ($package_list->availibility == '1') selected @else @endif
                                            value="1">Available</option>
                                        <option @if ($package_list->availibility == '0') selected @else @endif
                                            value="0">Not Available</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <center>
                                        <a href="/admin/delete-package-service/{{ $package_list->sno }}"
                                            class="btn btn-sm btn-danger">
                                            Delete Service
                                        </a>
                                    </center>
                                </div>
                            </div>
                        </div>

                    @empty
                    @endforelse


                </div>

                <div class="btn btn-sm btn-primary mb-4 px-5" onclick="addservice(this)">Add Service
                </div>

                <center>
                    <button class="btn btn-dark px-5 mt-2 btn-lg">Update Package</button>
                </center>

            </form>

        @empty
        @endforelse
    </div>




    <div class="package_div">
        @forelse ($yearly_1AndHalfhrs_packages_details as $lite)
            <form action="/admin/update-package" method="post">
                @csrf

                <h3>Yearly Package</h3>
                <div class="row mt-4">
                    <input type="hidden" name="pacakage_type" value="{{ $lite->pacakage_type }}">
                    <input type="hidden" name="package_name" value="{{ $lite->package_name }}">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="text" class="form-control" required
                                placeholder="Package Amount (In €)" name="amount"
                                value="{{ $lite->package_amount }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="text" class="form-control" required
                                placeholder="Package Description" name="desc"
                                value="{{ $lite->package_description }}">
                        </div>
                    </div>
                </div>




                <div class="all_services">

                    @forelse ($yearly_1AndHalfhrs_packages as $package_list)
                        <div class="service_line">
                            <div class="row">
                                <div class="form-group col-md-4">
                                    <input type="hidden" name="service_id[]"
                                        value="{{ $package_list->sno }}">
                                    <input type="text" class="form-control" required
                                        placeholder="Service Text" name="service_text[]"
                                        value="{{ $package_list->service_text }}">
                                </div>
                                <div class="form-group col-md-4">
                                    <select name="service_option[]" id="" class="form-control">
                                        <option @if ($package_list->availibility == '1') selected @else @endif
                                            value="1">Available</option>
                                        <option @if ($package_list->availibility == '0') selected @else @endif
                                            value="0">Not Available</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <center>
                                        <a href="/admin/delete-package-service/{{ $package_list->sno }}"
                                            class="btn btn-sm btn-danger">
                                            Delete Service
                                        </a>
                                    </center>
                                </div>
                            </div>
                        </div>

                    @empty
                    @endforelse


                </div>

                <div class="btn btn-sm btn-primary mb-4 px-5" onclick="addservice(this)">Add Service
                </div>

                <center>
                    <button class="btn btn-dark px-5 mt-2 btn-lg">Update Package</button>
                </center>

            </form>

        @empty
        @endforelse
    </div>
</div>