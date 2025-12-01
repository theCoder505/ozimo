  @extends('userpanel.layout.app')

  @section('title')
      Our All Courses | {{ $appname }}
  @endsection


  @section('content')
      <div class="main-container">
          <img src="assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">
          <img src="assets/media/shape/sign-2.svg" class="sign-bg-2" alt="">
          <img src="assets/media/shape/sign-3.svg" class="sign-bg-3" alt="">

          <div class="container py-10">
              <div class="w-100 h-300px rounded-2 overflow-hidden mt-3">
                  <img src="/assets/media/course-detail/bg.webp" class="w-100 image-fit" alt="">
              </div>
              <h1 class="text-dark text-center mt-10" style="font-size: 40px;">Suports</h1>
              <h3 class="fs-2 text-center text-primary fw-semibold">Beginner Level</h3>

              <div class="row mt-4">
                  <div class="mt-7 col-lg-4">
                      <div class="h-350px bg-primary d-flex align-items-center rounded-2 justify-content-center">
                          <h1 class="text-white la-500px" style="font-size: 40px;">
                              Learning <br />
                              Objectives
                          </h1>
                      </div>
                  </div>
                  <div class="mt-7 col-lg-8 ps-10">
                      <ul class="fs-1 text-gray-700">
                          <li class="my-3 fw-semibold">Vocabulary: learn words related to sports</li>
                          <li class="my-3 fw-semibold">Grammar practice</li>
                          <li class="my-3 fw-semibold">Pronunciation</li>
                          <li class="my-3 fw-semibold">Vocabulary expansion</li>
                          <li class="my-3 fw-semibold">Discussion</li>
                          <li class="my-3 fw-semibold">Role-Play</li>
                          <li class="my-3 fw-semibold">Conversation practice</li>
                          <li class="my-3 fw-semibold">Challenge</li>
                      </ul>
                  </div>
              </div>


              <div class="mt-10 fs-1 fw-bold text-black">
                  Read out the following words, your tutor will help
                  you pronounce them if you find any difficult
              </div>
              <div class="row mt-8">
                  <div class="col-lg-3 mt-8">
                      <img src="/assets/media/course-detail/football.webp" class="img-fluid rounded-2" alt="">
                      <h1 class="text-center my-5">Basketball</h1>
                  </div>
                  <div class="col-lg-3 mt-8">
                      <img src="/assets/media/course-detail/football.webp" class="img-fluid rounded-2" alt="">
                      <h1 class="text-center my-5">Football</h1>
                  </div>
                  <div class="col-lg-3 mt-8">
                      <img src="/assets/media/course-detail/football.webp" class="img-fluid rounded-2" alt="">
                      <h1 class="text-center my-5">Tennis</h1>
                  </div>
                  <div class="col-lg-3 mt-8">
                      <img src="/assets/media/course-detail/football.webp" class="img-fluid rounded-2" alt="">
                      <h1 class="text-center my-5">Cycling</h1>
                  </div>
                  <div class="col-lg-3 mt-8">
                      <img src="/assets/media/course-detail/football.webp" class="img-fluid rounded-2" alt="">
                      <h1 class="text-center my-5">Gym</h1>
                  </div>
                  <div class="col-lg-3 mt-8">
                      <img src="/assets/media/course-detail/football.webp" class="img-fluid rounded-2" alt="">
                      <h1 class="text-center my-5">Yoga</h1>
                  </div>
                  <div class="col-lg-3 mt-8">
                      <img src="/assets/media/course-detail/football.webp" class="img-fluid rounded-2" alt="">
                      <h1 class="text-center my-5">Boxing</h1>
                  </div>
              </div>


              <div class="card mt-10">
                  <div class="card-body">
                      <h1 class="text-primary" style="font-size: 40px;">Grammar – the simple present tense</h1>
                      <p class="fs-3 mt-7">The simple present tense is used to describe actions or states that
                          are habitual, regular or general facts. It is one of the basic tenses in
                          English and is often used to talk about routines, habits and timeless
                          truths. In other words, the simple present tense is used to express
                          actions, habits or situations that are regular, routine or generally
                          true</p>
                      <h1 class="mt-8">Breakdown<span class="text-danger">: Subject</span> + <span
                              class="text-success">Verb</span> + <span class="text-warning">Object</span> +
                          <span class="text-blue">Time expression</span> = simple
                          present tense sentence
                      </h1>

                      <h1 class="mt-5">Example:<span class="text-danger"> She </span>
                          <span class="text-success">plays</span>
                          <span class="text-warning">tennis </span>
                          <span class="text-blue">every Saturday.</span>
                      </h1>
                  </div>
              </div>


              <div class=" card card-body bg-primary mt-10 py-5">
                  <h1 class="text-white text-center" style="font-size: 40px;">Grammar practice</h1>
              </div>

              <div class="card card-body mt-10 p-10">
                  <h1>Can you put the sentences in the correct order using the simple present tense? </h1>
                  <div class="row">
                      <div class="col-lg-8">
                          <ul class="fs-3 rounded-1 fw-bold text-gray-700 ps-5 mt-5" style="list-style: auto;">
                              <li class="my-3">plays he basketball weekend every</li>
                              <li class="my-3">Basketball games TV she on watches</li>
                              <li class="my-3">play they school after basketball.</li>
                          </ul>
                          <p class="fs-3 rounded-1 text-dark fw-semibold">Fill out the missing word to complete the
                              sentences using the words in the box.</p>
                          <div class="bg-warning py-3 px-5 d-flex w-lg-75 gap-9 justify-content-center">
                              <h1>play</h1>
                              <h1>she</h1>
                              <h1>8:00AM</h1>
                              <h1>wear</h1>
                              <h1>to</h1>
                          </div>
                          <ul class="fs-3 rounded-1 fw-bold text-gray-700 ps-5" style="list-style: auto;">
                              <li class="my-3">My favourite sport to play is football.</li>
                              <li class="my-3">I go to the gym at _______ every day</li>
                              <li class="my-3">He doesn't like tennis; he _______ soccer.</li>
                              <li class="my-3">We often _______ rugby in the park.</li>
                              <li class="my-3">______ goes cycling to work every morning.</li>
                              <li class="my-3">We always _______ joggers to the gym.</li>
                          </ul>
                      </div>
                      <div class="col-lg-4 d-flex align-items-center">
                          <div class="bg-blue p-6 w-100 rounded-4 fs-3 text-white text-center">
                              Challenge:
                              Can you create 3 sentences
                              using the simple present
                              tense?
                          </div>
                      </div>
                  </div>
              </div>




              <div class=" card card-body bg-primary mt-10 py-5">
                  <h1 class="text-white text-center" style="font-size: 40px;">Pronunciation practice - minimal pairs</h1>
              </div>

              <div class="card card-body mt-10 p-10">
                  <h1 class="fs-3 my-2">
                      position and length within the word. The purpose of using minimal pairs today is to help improve
                      pronunciation and to highlight the importance of specific sounds and allow you to understand the
                      difference between them.</h1>
                  <h1 class="fs-3 my-2">Example: Sheep – Ship </h1>
                  <h1 class="fs-3 my-2">Activity: Repeat the words below after your tutor to ensure you have correct
                      pronunciation. Can
                      you explain the definition of each word?</h1>
                  <div class="row mt-10">
                      <div class="col-lg-8">
                          <div class="row">
                              <div class="col-lg-6">
                                  <h1 class="fs-3 my-2">Pitch – Peach</h1>
                              </div>
                              <div class="col-lg-6">
                                  <h1 class="fs-3 my-2">Bat - Bet</h1>
                              </div>
                              <div class="col-lg-6">
                                  <h1 class="fs-3 my-2">Racket – Bracket</h1>
                              </div>
                              <div class="col-lg-6">
                                  <h1 class="fs-3 my-2">Ball - Bowl</h1>
                              </div>
                              <div class="col-lg-6">
                                  <h1 class="fs-3 my-2">Track – Trek</h1>
                              </div>
                              <div class="col-lg-6">
                                  <h1 class="fs-3 my-2">Swim - Slim</h1>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-4 d-flex align-items-center">
                          <div class="bg-blue p-6 w-100 rounded-4 fs-3 text-white text-center">
                              Challenge:
                              Can you think of some
                              of your own minimal
                              pairs?
                          </div>
                      </div>
                  </div>
              </div>




              <div class=" card card-body bg-primary mt-10 py-5">
                  <h1 class="text-white text-center" style="font-size: 40px;">Vocabulary expansion:</h1>
              </div>

              <div class="card card-body mt-10 p-10">
                  <h1 class="fs-3 my-2">
                      Review the words below with your tutor, can you give a
                      definition for each word? (hint: they are all related to sports!)</h1>
                  <div class="row mt-10">
                      <div class="col-lg-8">
                          <div class="row">
                              <div class="col-lg-6">
                                  <h1 class="fs-3 my-2">- Teamwork</h1>
                              </div>
                              <div class="col-lg-6">
                                  <h1 class="fs-3 my-2">- Warm-up</h1>
                              </div>
                              <div class="col-lg-6">
                                  <h1 class="fs-3 my-2">- Marathon</h1>
                              </div>
                              <div class="col-lg-6">
                                  <h1 class="fs-3 my-2">- Cool down</h1>
                              </div>
                              <div class="col-lg-6">
                                  <h1 class="fs-3 my-2">- Goal</h1>
                              </div>
                              <div class="col-lg-6">
                                  <h1 class="fs-3 my-2">- Race</h1>
                              </div>
                              <div class="col-lg-6">
                                  <h1 class="fs-3 my-2">- Defend</h1>
                              </div>
                              <div class="col-lg-6">
                                  <h1 class="fs-3 my-2">- Dribble</h1>
                              </div>
                          </div>
                      </div>
                      <div class="col-lg-4 d-flex align-items-center">
                          <div class="bg-blue p-6 w-100 rounded-4 fs-3 text-white text-center">
                              Challenge:
                              Can you think of some
                              of your own minimal
                              pairs?
                          </div>
                      </div>
                  </div>
              </div>





              <div class=" card card-body bg-primary mt-10 py-5">
                  <h1 class="text-white text-center" style="font-size: 40px;">Lets talk!</h1>
              </div>

              <div class="row mt-10">
                  <div class="col-lg-4 px-lg-0">
                      <div class="bg-success p-8 rounded-4">
                          <h1 class="text-white text-center fw-normal" style="font-size: 30px;">
                              Discuss the following
                              questions with your
                              tutor. Take turns in
                              answering, try your
                              best to expand your
                              sentence and give
                              reasons using
                              conjunctions
                              (because, so etc.)
                          </h1>
                      </div>
                  </div>
                  <div class="col-lg-8 px-lg-0 d-flex align-items-center ">
                      <div class="bg-light-success p-8 rounded-4 ps-15 rounded-start-0 ">
                          <h1 class="fw-normal" style="font-size: 30px;">
                              • Questions:
                          </h1>
                          <h1 class="fw-normal ps-10" style="font-size: 30px;">
                              1. Do you play any sports? What is
                              your favourite sport? Why/why not?<br>
                              2. What do you think are some
                              benefits of sports?<br>
                              3. How are sports viewed or
                              celebrated in your culture?
                          </h1>
                      </div>
                  </div>
              </div>




              <div class=" card card-body bg-primary mt-10 py-5">
                  <h1 class="text-white text-center" style="font-size: 40px;">Continued..</h1>
              </div>
              <div class="card card-body p-10 mt-7">
                  <ul class="fs-2 rounded-1 fw-bold text-gray-700 ps-5 mt-5" style="list-style: auto;">
                      <li class="my-3">Is there any traditional or unique sport played in
                          your country?</li>
                      <li class="my-3">Why do you think teamwork is important in sports?
                          Please explain your answer.</li>
                      <li class="my-3">Do you think it is important for students to take
                          part in sports as part of their education? Please
                          explain your answer.
                      </li>
                  </ul>

              </div>


              <div class="row mt-14">
                  <div class="px-lg-0 col-lg-7">
                      <div
                          class="bg-light-primary rounded-2 p-10 h-500px d-flex flex-column align-items-center justify-content-center rounded-end-0">
                          <h1 class="text-gray-700 text-center fw-light mb-10" style="font-size: 35px;">Almost there!</h1>
                          <h1 class="text-gray-700 text-center fw-light" style="font-size: 35px;">Any questions so far
                              about what you
                              have learnt?
                          </h1>
                      </div>
                  </div>
                  <div class="px-lg-0 col-lg-5">
                      <div class="d-flex h-100 justify-content-center align-items-center bg-white rounded-start-0">
                          <img src="/assets/media/svg/person-walking.svg" class="h-200px" alt="">
                      </div>
                  </div>
              </div>



              <div class="row mt-14">
                  <div class="px-lg-0 col-lg-4">
                      <div
                          class="bg-primary rounded-2 p-10 h-100 d-flex flex-column align-items-center justify-content-center rounded-end-0">
                          <h1 class="text-white fw-light mb-10" style="font-size: 40px;">Conversation
                              practice:</h1>
                      </div>
                  </div>
                  <div class="px-lg-0 col-lg-8">
                      <div class="h-100 bg-white rounded-start-0 p-10">
                          <h1 class="my-17">Put yourself in this scenario:</h1>
                          <h1 class="my-10">Pretend that you are a teacher at a school and your
                              tutor is a student. You are both discussing a Sports
                              Day event. Discuss which sports activities you will
                              include at the event and why, then discuss what time
                              the sports day will start, when the activities will take
                              place and what time the event will finish. A dialogue
                              starter example has been done for you below:</h1>
                          <h1 class="mt-17">Teacher (you): We have decided to have a Sports Day
                              event on…</h1>
                          <h1 class="mt-4 mb-10">Student (tutor): Great! Which sports…
                          </h1>
                      </div>
                  </div>
              </div>


              <div class="card bg-primary p-4 mt-10">
                  <h1 class="text-white text-center" style="font-size: 40px;">
                      Further conversation practice!
                  </h1>
              </div>


              <div class="row mt-10">
                  <div class="col-lg-3 d-flex flex-column justify-content-start align-items-center gap-6 mt-5">
                      <img src="/assets/media/course-detail/1.png" class="h-100px" alt="">
                      <p class="fs-3 text-center">
                          Choose a scenario below
                          and start a conversation
                          with your tutor,
                          pretending you are in
                          that role! Make it as
                          adventurous as you like!
                      </p>
                  </div>
                  <div class="col-lg-3 d-flex flex-column justify-content-start align-items-center gap-6 mt-5">
                      <img src="/assets/media/course-detail/2.png" class="h-100px" alt="">
                      <p class="fs-3 text-center">
                          Describing a sports
                          game where your
                          favourite team lost.
                      </p>
                  </div>
                  <div class="col-lg-3 d-flex flex-column justify-content-start align-items-center gap-6 mt-5">
                      <img src="/assets/media/course-detail/3.png" class="h-100px" alt="">
                      <p class="fs-3 text-center">
                          Interviewing a sports
                          coach (tutor will be the
                          coach).
                      </p>
                  </div>
                  <div class="col-lg-3 d-flex flex-column justify-content-start align-items-center gap-6 mt-5">
                      <img src="/assets/media/course-detail/4.png" class="h-100px" alt="">
                      <p class="fs-3 text-center">
                          Arranging a friendly
                          match (you and your
                          tutor are both captains
                          of a team and you need
                          to have a conversation
                          to arrange a match)
                      </p>
                  </div>
              </div>
              <h1 class="mt-15" style="font-size: 40px;">
                  Extra grammar practice
              </h1>
              <p class="fs-3 mt-10">Earlier, we practiced creating sentences in the simple present tense. Here is some
                  expanded practice:</p>
              <p class="fs-3 mt-5">For most verbs, the simple present tense is formed by using the base form of the
                  verb. However, for the third person singular (he, she, it) an –s is added to the base
                  form.</p>
              <p class="fs-3 mt-10">Example: I play basketball (no –s because it is a first person singular sentence)
                  You play basketball (no –s because it is a second person singular sentence)
                  He/She/It plays basketball (-s added to the verb, because it is a third person singular)
                  We play basketball (no –s because it is a first person plural sentence)
                  You play basketball. (no –s because it is a second person plural sentence)
                  they play basketball (no –s because it is a second person plural sentence</p>



              <h1 class="mt-15" style="font-size: 40px;">
                  Activity: can you correct the grammar for each
                  sentence, using the correct form of verb?
              </h1>
              <ul class="fs-3 mt-10">
                  <li class="my-5">She wear a sweatshirt for football</li>
                  <li class="my-5">I wears a pair of shorts when I go for a run</li>
                  <li class="my-5">They plays tennis after work every Thursday.</li>
                  <li class="my-5">We thinks Arsenal is the best football team.</li>
                  <li class="my-5">You travels by train to get to work.</li>
              </ul>



          </div>

      </div>
  @endsection



  @section('customjs')
      <script src="/assets/plugins/global/plugins.bundle.js"></script>
      <script src="/assets/js/scripts.bundle.js"></script>
  @endsection
