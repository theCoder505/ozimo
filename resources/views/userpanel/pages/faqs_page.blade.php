@extends('userpanel.layout.app')

@section('title')
    Frequently Asked Questions | {{ $appname }}
@endsection


@section('content')
    <div class="landing-container mt-10">


        <div class="container">
            <div class="how_works_title text-center mt-5"> Frequently Asked Questions </div>


            <div class="questions_container">
                @forelse ($all_faqs as $item)
                    <div class="question_line" onclick="toggleFaq(this)">
                        <div class="question_title">
                            <div class="main_q_title">{{ $item->question }}</div>
                            <div class="bottom_arrow">
                                <i class="fa fa-chevron-down"></i>
                            </div>
                        </div>
                        <div class="question_reply d-none">
                            {{ $item->answer }}
                        </div>
                    </div>
                @empty
                    <h2 class="text-center font-weight-bold text-danger">No FAQs Yet!</h2>
                @endforelse


            </div>

        </div>

    </div>
@endsection



@section('customjs')
    <script>
        $(".faqs").addClass("header-menu-active");

        function toggleFaq(passedThis) {
            $(".question_reply").not($(passedThis).children(".question_reply")).addClass("d-none");
            $(".question_line").removeClass("upArrow");
            $(passedThis).addClass("upArrow");
            $(passedThis).children(".question_reply").toggleClass("d-none");
        }
    </script>
@endsection
