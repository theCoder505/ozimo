document.addEventListener("DOMContentLoaded", function () {
  const eventBody = document.getElementById('events-body');
  const eventContainer = document.createElement('div');
  eventContainer.classList.add('event-container');
  eventBody.appendChild(eventContainer);

  const events = {

    '2023-11-06': [
      `
        <h3 class="fw-bolder text-gray-600 mb-4">November 6th, 2023  |   3 available time(s)</h3>
		`,
      `
        <div class="card schedule-lesson-card mb-4 mb-xl-6">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
              <h4 class="text-dark fw-bolder">Private lesson with Anna</h4>
              <h5 class="m-0 text-primary">Book/Topic: Basic Conversation Topics  </h5>
            </div>
            <h4 class="text-gray-500 fw-normal">Nov 6, 2023    I   1:30 AM - 2:00 AM</h4>
          </div>
          <hr class="my-6 text-gray-400">
          <div class="d-flex justify-content-between align-items-center private-footer flex-wrap gap-4">
            <a href="#" class="teachers">
              <img src="../assets/media/avatars/300-3.jpg" class="h-40px rounded-pill" alt="">
            </a>
            <div class="d-flex gap-2">
              <a href="/video-call" class="btn btn-light-primary h-35px py-2">Join Now</a>
              <button class="btn btn-light h-35px py-2" data-bs-toggle="modal" data-bs-target="#kt_modal_new_card">Cancel</button>
            </div>
          </div>
          <div class="d-flex justify-content-between align-items-center public-footer">
            <div class="d-flex gap-3 align-items-center">
              <i class="bi bi-clock-fill fs-2"></i>
              <span class="fs-5 text-gray-600">Multiple times available</span>
            </div>
            <button class="btn btn-icon btn-light-primary h-40px w-40px rounded-pill" data-bs-toggle="modal" data-bs-target="#kt_schedule_available_time">
              <img src="../assets/media/svg/arr003-primary.svg" alt="">
            </button>
          </div>
        </div>
        `,
      `
        <div class="card schedule-lesson-card mb-4 mb-xl-6 group">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
              <h4 class="text-dark fw-bolder">Private lesson with Jame, Nayab, Sunil</h4>
              <h5 class="m-0 text-primary">Book/Topic: IELTS Speaking Part 1  </h5>
            </div>
            <h4 class="text-gray-500 fw-normal">Nov 6, 2023    I   12:30 AM - 1:00 AM</h4>
          </div>
          <hr class="my-6 text-gray-400">
          <div class="d-flex justify-content-between align-items-center private-footer flex-wrap gap-4">
            <div class="symbol-group symbol-hover flex-nowrap flex-grow-1 min-w-100px pe-2">
              <!--begin::User-->
              <a href="#" class="symbol symbol-circle symbol-40px">
                <img src="../assets/media/avatars/300-2.jpg" alt="img">
              </a>
              <!--end::User-->
              <!--begin::User-->
              <a href="#" class="symbol symbol-circle symbol-40px">
                <img src="../assets/media/avatars/300-14.jpg" alt="img">
              </a>
              <!--end::User-->
              <!--begin::User-->
              <a href="#" class="symbol symbol-circle symbol-40px">
                <div class="symbol-label fs-8 fw-semibold bg-primary text-inverse-primary">A</div>
              </a>
              <!--end::User-->
            </div>
            <div class="d-flex gap-2">
              <a href="/video-call" class="btn btn-light-primary h-35px py-2">Join Now</a>
              <button class="btn btn-light h-35px py-2" data-bs-toggle="modal" data-bs-target="#kt_modal_new_card">Cancel</button>
            </div>
          </div>
          <div class="d-flex justify-content-between align-items-center public-footer">
            <div class="d-flex gap-3 align-items-center">
              <i class="bi bi-clock-fill fs-2"></i>
              <span class="fs-5 text-gray-600">Multiple times available</span>
            </div>
            <button class="btn btn-icon btn-light-primary h-40px w-40px rounded-pill" data-bs-toggle="modal" data-bs-target="#kt_schedule_available_time">
              <img src="../assets/media/svg/arr003-primary.svg" alt="">
            </button>
          </div>
        </div>
        `
    ],
    '2023-11-07': [
      `
        <h3 class="fw-bolder text-gray-600 mb-4">November 7th, 2023  |   3 available time(s)</h3>
		`,
      `
        <div class="card schedule-lesson-card mb-4 mb-xl-6">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
              <h4 class="text-dark fw-bolder">Private lesson with Karina Clark</h4>
              <h5 class="m-0 text-primary">Book/Topic: Basic Conversation Topics  </h5>
            </div>
            <h4 class="text-gray-500 fw-normal">Nov 7, 2023    I   1:30 AM - 2:00 AM</h4>
          </div>
          <hr class="my-6 text-gray-400">
          <div class="d-flex justify-content-between align-items-center">
            <a href="#" class="teachers">
              <img src="../assets/media/avatars/300-2.jpg" class="h-40px rounded-pill" alt="">
            </a>
            <div class="d-flex gap-2">
              <a href="/video-call" class="btn btn-light-primary h-35px py-2">Join Now</a>
              <button class="btn btn-light h-35px py-2" data-bs-toggle="modal" data-bs-target="#kt_modal_new_card">Cancel</button>
            </div>
          </div>
        </div>
        `,
      `
        <div class="card schedule-lesson-card mb-4 mb-xl-6">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
              <h4 class="text-dark fw-bolder">Private lesson with Karina Clark</h4>
              <h5 class="m-0 text-primary">Book/Topic: Basic Conversation Topics  </h5>
            </div>
            <h4 class="text-gray-500 fw-normal">Nov 7, 2023    I   3:30 AM - 4:00 AM</h4>
          </div>
          <hr class="my-6 text-gray-400">
          <div class="d-flex justify-content-between align-items-center">
            <a href="#" class="teachers">
              <img src="../assets/media/avatars/300-2.jpg" class="h-40px rounded-pill" alt="">
            </a>
            <div class="d-flex gap-2">
              <a href="/video-call" class="btn btn-light-primary h-35px py-2">Join Now</a>
              <button class="btn btn-light h-35px py-2" data-bs-toggle="modal" data-bs-target="#kt_modal_new_card">Cancel</button>
            </div>
          </div>
        </div>
        `
    ],
    '2023-11-08': [
      `
        <h3 class="fw-bolder text-gray-600 mb-4">November 8th, 2023  |   3 available time(s)</h3>
		`,
      `
        <div class="card schedule-lesson-card mb-4 mb-xl-6">
          <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
              <h4 class="text-dark fw-bolder">Private lesson with Karina Clark</h4>
              <h5 class="m-0 text-primary">Book/Topic: Basic Conversation Topics  </h5>
            </div>
            <h4 class="text-gray-500 fw-normal">Nov 8, 2023    I   1:30 AM - 2:00 AM</h4>
          </div>
          <hr class="my-6 text-gray-400">
          <div class="d-flex justify-content-between align-items-center">
            <a href="#" class="teachers">
              <img src="../assets/media/avatars/300-2.jpg" class="h-40px rounded-pill" alt="">
            </a>
            <div class="d-flex gap-2">
              <a href="/video-call" class="btn btn-light-primary h-35px py-2">Join Now</a>
              <button class="btn btn-light h-35px py-2" data-bs-toggle="modal" data-bs-target="#kt_modal_new_card">Cancel</button>
            </div>
          </div>
        </div>
        `,
    ],
    // ... (other events)
  };


  function showAllEvents() {
    eventContainer.innerHTML = '';
    for (const dateString in events) {
      const eventList = events[dateString];
      eventContainer.innerHTML += eventList.join('');
    }
    eventContainer.classList.add('active');
  }


  seeAllTimesBtn.addEventListener('click', showAllEvents);


});