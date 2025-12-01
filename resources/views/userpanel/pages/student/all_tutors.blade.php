@extends('userpanel.layout.app')

@section('title')
    Our All Tutors | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
@endsection


@section('content')
    <div class="learning" id="tutor">
        <div class="container">
            <h1 class="font-weight-bold mb-3">Find a Tutor</h1>

            <input type="hidden" class="token" value="{{ csrf_token() }}">

            <div class="search_filter">
                <div class="row">
                    <div class="col-md-6">
                        <div class="search_input">
                            <i class="fa fa-search" onclick="submitSearch(this)"></i>
                            <input type="text" class="search_main_input tutor_name" placeholder="Search By tutor Name">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="search_input">
                            <i class="fa fa-search" onclick="submitSearch(this)"></i>
                            <input type="text" class="search_main_input tutor_accent" placeholder="Tutors Other Language">
                        </div>
                    </div>

                    <div class="col-md-6 interest_part">
                        <div class="interest_title" onclick="toggleInterst(this)">Choose Fields Of Interest</div>
                        <div class="accent_details fields_of_interest d-none">
                            <div class="row">
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Music" id="Music"
                                        name="interest[]">
                                    <label class="form-check-label" for="Music"> Music </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Cooking & Food" id="Cooking&Food"
                                        name="interest[]">
                                    <label class="form-check-label" for="Cooking&Food"> Cooking & Food </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Technology" id="Technology"
                                        name="interest[]">
                                    <label class="form-check-label" for="Technology"> Technology </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Health" id="Health"
                                        name="interest[]">
                                    <label class="form-check-label" for="Health"> Health </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Sport" id="Sport"
                                        name="interest[]">
                                    <label class="form-check-label" for="Sport"> Sport </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Philosophy" id="Philosophy"
                                        name="interest[]">
                                    <label class="form-check-label" for="Philosophy"> Philosophy </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Creative" id="Creative"
                                        name="interest[]">
                                    <label class="form-check-label" for="Creative"> Creative </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Science" id="Science"
                                        name="interest[]">
                                    <label class="form-check-label" for="Science"> Science </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Travel" id="Travel"
                                        name="interest[]">
                                    <label class="form-check-label" for="Travel"> Travel </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Documentaries"
                                        id="Documentaries" name="interest[]">
                                    <label class="form-check-label" for="Documentaries"> Documentaries </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Psychology" id="Psychology"
                                        name="interest[]">
                                    <label class="form-check-label" for="Psychology"> Psychology </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Movies and TV shows"
                                        id="MoviesandTVshows" name="interest[]">
                                    <label class="form-check-label" for="MoviesandTVshows"> Movies and TV shows </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Story telling and making"
                                        id="Storytellingandmaking" name="interest[]">
                                    <label class="form-check-label" for="Storytellingandmaking"> Story telling and making
                                    </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Anime and cartoons"
                                        id="Animeandcartoons" name="interest[]">
                                    <label class="form-check-label" for="Animeandcartoons"> Anime and cartoons </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Culture" id="Culture"
                                        name="interest[]">
                                    <label class="form-check-label" for="Culture"> Culture </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Geography" id="Geography"
                                        name="interest[]">
                                    <label class="form-check-label" for="Geography"> Geography </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="History" id="History"
                                        name="interest[]">
                                    <label class="form-check-label" for="History"> History </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Architect" id="Architect"
                                        name="interest[]">
                                    <label class="form-check-label" for="Architect"> Architect </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="AI" id="AI"
                                        name="interest[]">
                                    <label class="form-check-label" for="AI"> AI </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="other" id="other"
                                        name="interest[]">
                                    <label class="form-check-label" for="other"> other </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <div class="apply_interestes" onclick="submitSearch(this)">Apply</div>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-6 interest_part">
                        <div class="interest_title" onclick="toggleInterst(this)">Choose Accent</div>
                        <div class="accent_details fields_of_interest d-none">
                            <div class="row">
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="British" id="British"
                                        name="english_accent[]">
                                    <label class="form-check-label" for="British"> British </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="American" id="American"
                                        name="english_accent[]">
                                    <label class="form-check-label" for="American"> American </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Canadian" id="Canadian"
                                        name="english_accent[]">
                                    <label class="form-check-label" for="Canadian"> Canadian </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="USA" id="USA"
                                        name="english_accent[]">
                                    <label class="form-check-label" for="USA"> USA </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Scottish" id="Scottish"
                                        name="english_accent[]">
                                    <label class="form-check-label" for="Scottish"> Scottish </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Irish" id="Irish"
                                        name="english_accent[]">
                                    <label class="form-check-label" for="Irish"> Irish </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="South African"
                                        id="SouthAfrican" name="english_accent[]">
                                    <label class="form-check-label" for="SouthAfrican"> South African </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Australian/NZ"
                                        id="AustralianNZ" name="english_accent[]">
                                    <label class="form-check-label" for="AustralianNZ"> Australian/NZ </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <input class="form-check-input" type="checkbox" value="Other" id="Other"
                                        name="english_accent[]">
                                    <label class="form-check-label" for="Other"> Other </label>
                                </div>
                                <div class="col-6 col-md-4 form-check">
                                    <div class="apply_interestes" onclick="submitSearch(this)">Apply</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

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
                            @php
                                $engAccent = $item->eng_accent;
                                $cleanedData = trim($engAccent, '[]"');
                                $dataArray = explode('","', $cleanedData);
                            @endphp

                            <div class="info-content bg-white h-auto tutors_item">
                                <p class="text-dark fs-3 fw-bold mb-1">{{ $item->fname }} {{ $item->lname }}</p>
                                <p class="text-dark fs-5 fw-semibold mb-1">
                                    @foreach ($dataArray as $accentItem)
                                        {{ $accentItem }}
                                        @if (!$loop->last)
                                            ,
                                        @endif
                                    @endforeach
                                    Accents
                                </p>
                                <p class="text-gray-500 fs-5 fw-semibold">{{ substr($item->about, 0, 50) }}...</p>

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
@endsection


@section('customjs')
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>

    <script>
        $(".tutor").addClass('header-menu-active');
    </script>
@endsection
