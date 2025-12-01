<?php

use App\Http\Controllers\admin\adminCredentialsController;
use App\Http\Controllers\admin\AdminRedirects;
use App\Http\Controllers\admin\pptxController;
use App\Http\Controllers\admin\ShiftsCreateController;
use App\Http\Controllers\admin\siteInformationController;
use App\Http\Controllers\ConferenceController;
use App\Http\Controllers\CornJobController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\PayPalSendController;
use App\Http\Controllers\PayPalTransferController;
use App\Http\Controllers\userpanel\BasicPagesController;
use App\Http\Controllers\userpanel\kidsController;
use App\Http\Controllers\userpanel\MessagingController;
use App\Http\Controllers\userpanel\SignUpLoginUserController;
use App\Http\Controllers\userpanel\studentController;
use App\Http\Controllers\userpanel\TutorWorks;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;



Route::get('/', [BasicPagesController::class, 'homePage']);

Route::get('/business', [BasicPagesController::class, 'businessPage']);

Route::get('/kids', [BasicPagesController::class, 'kidsPage']);

Route::get('/terms-conditions', [BasicPagesController::class, 'termsPage']);

Route::post('/fillup-contact-form', [BasicPagesController::class, 'submitContactForm']);

Route::get('/all-payment-plans', [BasicPagesController::class, 'allPaymentPlansInSinglePage']);

Route::get('/frequently-asked-questions', [BasicPagesController::class, 'faqsShowingPage']);



// must loggedin user
Route::get('/chat', [MessagingController::class, 'chatPage']);

Route::get('/chat-{chat_id}', [MessagingController::class, 'chatSpecific']);

Route::post('/add-text-to-chats', [MessagingController::class, 'sendMessage']);

Route::post('/fetch-chats-with-user', [MessagingController::class, 'fetchMessages']);
// must loggedin user



Route::get('/course', [BasicPagesController::class, 'coursePage']);

Route::get('/notifications', [BasicPagesController::class, 'notificationsPage']);

Route::get('/video-call/{schedule_token}', [BasicPagesController::class, 'videocallPage']);

Route::get('/end-meeting/{schedule_token}', [BasicPagesController::class, 'videocallEnd']);





//video conference
Route::get('/conference/{schedule_token}', [ConferenceController::class, 'startConference']);

Route::get('/end-conference/{schedule_token}', [ConferenceController::class, 'endConference']);

Route::get('/automatic-ending-conference/{schedule_token}', [ConferenceController::class, 'automaticEndConference']);

Route::get('/action', [ConferenceController::class, 'actionsPage']);

Route::get('/fetch-presentation/{presentationSerial}', [ConferenceController::class, 'fetchPresentation']);

Route::get('/fetch-presentation-titles/{categoryName}', [ConferenceController::class, 'fetchPresentationTitles']);








Route::get('/call-history', [BasicPagesController::class, 'callhistoryPage']);

Route::get('/call-schedule-tutors', [BasicPagesController::class, 'callscheduletutorsPage'])->middleware('studentLogin'); // student part

Route::get('/direct-call-payment', [BasicPagesController::class, 'directcallpaymentPage']);

Route::get('/notification', [BasicPagesController::class, 'notificationPage']);




Route::get('/fetch-package-details/{subsription_name}', [BasicPagesController::class, 'fetchPackageDetails']);

Route::get('/fetch-specific-package-details/{package_type}/{renewal_option}', [BasicPagesController::class, 'fetchSpecPackageDetails']);

Route::get('/subscription-plans/{subsription_type}/{subsription_name}', [BasicPagesController::class, 'subscriptionPlans']);

Route::get('/choosen-subscribe-plan', [BasicPagesController::class, 'redirectToPaymentRoute']);

Route::get('/subscribe-plan/{subsription_type}/{subsription_name}', [PayPalSendController::class, 'pay'])->name('payment')->middleware('studentOrKidsLogin');

Route::get('/payment-success/{subsription_type}/{subsription_name}', [PayPalSendController::class, 'success'])->name('payment_success');

Route::get('/payment-error', [PayPalSendController::class, 'error'])->name('payment_error');


Route::get('/corn-job', [CornJobController::class, 'sendPayment'])->name('corn_payment');
// Route::get('/payment-success', [CornJobController::class, 'successPayment'])->name('payment.success');
// Route::get('/payment-cancel', [CornJobController::class, 'cancelPayment'])->name('payment.cancel');
// Route::get('/transfer-money', [CornJobController::class, 'sendPayment']);
// Route::get('/paypal', [PayPalController::class, 'store'])->name('paypal.store');

















Route::get('/student/private-call-history', [BasicPagesController::class, 'privatecallhistoryPage'])->middleware('studentLogin'); // student part

// student profiles 
Route::get('/student/profile', [studentController::class, 'studentprivateprofilePage'])->middleware('studentLogin'); // student part

Route::post('/student/update-profile-about', [studentController::class, 'updateAbout'])->middleware('studentLogin'); // student part

Route::post('/student/update-profile-picture', [studentController::class, 'updateProfilePicture'])->middleware('studentLogin'); // student part

Route::get('/schedule-tutors/{tutor_id}/{tutor_fname}', [studentController::class, 'scheduletutorsPage'])->middleware('studentLogin'); // student part

Route::get('/student/book-lesson', [studentController::class, 'bookLessons'])->middleware('studentOrKidsLogin'); // student part

Route::get('/fetch-all-tutor-shifts/{choosenShift}/{choosenDate}', [studentController::class, 'fetchShiftData'])->middleware('studentOrKidsLogin'); // student part

Route::get('/setting', [studentController::class, 'settingPage'])->middleware('studentLogin'); // student part

Route::post('/student/update-settings-info', [studentController::class, 'updateTutorSettings'])->middleware('studentLogin'); // student part

Route::post('/student/update-profile-details', [studentController::class, 'updateTutorProfileDetails'])->middleware('studentLogin'); // student part

Route::post('/student/update-email', [studentController::class, 'updateTutorEmail'])->middleware('studentLogin'); // student part

Route::post('/student/update-user-password', [studentController::class, 'updateTutorPasswords'])->middleware('studentLogin'); // student part


Route::get('/book-available-shedule/{shedule_serial}/{shedule_title}', [studentController::class, 'bookAvailableShedule'])->middleware('studentLogin'); // student part

Route::get('/student/schedule-requests', [studentController::class, 'studentSceduleRequests'])->middleware('studentOrKidsLogin'); // student part

Route::get('/student/remove-my-shedule/{cancelling_id}', [studentController::class, 'cancelScedule'])->middleware('studentOrKidsLogin'); // student part

Route::get('/student/bookings', [studentController::class, 'myBookings'])->middleware('studentOrKidsLogin'); // student part

Route::get('/student/review-tutor/{tutor_id}/{booking_id}', [BasicPagesController::class, 'ratingPage'])->middleware('studentOrKidsLogin'); // student part

Route::get('/student/favouritelists', [BasicPagesController::class, 'studentsFavList'])->middleware('studentOrKidsLogin'); // student part

Route::get('/student/mark-tutor-favourite/{tutorid}', [BasicPagesController::class, 'makeTutorFavourite'])->middleware('studentOrKidsLogin'); // student part

Route::get('/student/blocklists', [BasicPagesController::class, 'studentsblockList'])->middleware('studentOrKidsLogin'); // student part

Route::get('/student/block-tutor/{blocktoid}', [BasicPagesController::class, 'blockTutor'])->middleware('studentOrKidsLogin'); // student part


Route::post('/submit-rating-form', [studentController::class, 'submitRatingForm'])->middleware('studentOrKidsLogin'); // student part






// common routes 
Route::get('/explore-all-courses', [studentController::class, 'exploreAllCourses']);

Route::get('/view-all-tutors', [studentController::class, 'allTutorsProfiles']);

Route::get('/student/enroll-particular-course/{course_id}', [studentController::class, 'enrollParticularCourse']);





//profile showing
Route::get('/visit-tutor-profile/{tutor_id}/{tutor_fname}', [BasicPagesController::class, 'showTutorPublicProfile']); // student or anyone's part

Route::get('/fetch-tutors-schedules/{date_value}/{tutor_id}', [BasicPagesController::class, 'fetchTutorsSchedules']); // student or anyone's part

Route::get('/fetch-tutors-specificday-shifts/{date_value}', [BasicPagesController::class, 'fetchTutorsSpecDayShifts']); // student or anyone's part

Route::get('/fetch-shedule-data/{shedule_serial}', [BasicPagesController::class, 'fetchSheduleData'])->middleware('studentLogin'); // student or anyone's part

Route::get('/call-atutor-now/{tutor_id}/{tutor_fname}', [ConferenceController::class, 'callATutorNow'])->middleware('studentLogin'); // student or anyone's part

Route::get('/recive-a-call/{userid}/{meetig_id}', [ConferenceController::class, 'receiveCall']); // student or anyone's part

Route::post('/book-shedule', [BasicPagesController::class, 'bookShedule'])->middleware('studentLogin'); // student or anyone's part

Route::post('/ask-for-shedule', [BasicPagesController::class, 'askNewShedule'])->middleware('studentOrKidsLogin'); // student or anyone's part







Route::get('/rating', [BasicPagesController::class, 'ratingPage']);

// Route::get('/view-course', [BasicPagesController::class, 'viewcoursePage']);

Route::get('/wallet', [BasicPagesController::class, 'walletPage']);

Route::get('/withdraw-money', [BasicPagesController::class, 'withdrawMoney'])->middleware('tutorLogin');

Route::get('/tutor/fetch-paypal-user-availibility/{passedValuie}', [BasicPagesController::class, 'checkPaypalUserName'])->middleware('tutorLogin');

Route::get('/tutor/fetch-paypal-email-availibility/{passedValuie}', [BasicPagesController::class, 'checkPaypalEmail'])->middleware('tutorLogin');

Route::post('/tutor/add-paypal-info', [TutorWorks::class, 'addPaypalInformation'])->middleware('tutorLogin');




Route::get('/student-alert-notice', [BasicPagesController::class, 'alertnoticePage']);

Route::get('/student-call-history', [BasicPagesController::class, 'tutorsCallhistoryPage']);

Route::get('/student-notification', [BasicPagesController::class, 'studentsNotificationPage']);

Route::get('/student-private-call-history', [BasicPagesController::class, 'studentprivatecallhistoryPage']);


Route::get('/student-public-profile', [BasicPagesController::class, 'studentpublicprofilePage']);

// Route::get('/student-rating', [BasicPagesController::class, 'studentratingPage']);

// Route::get('/student-schedule-tutors', [BasicPagesController::class, 'studentscheduletutorsPage']);

Route::get('/student-setting', [BasicPagesController::class, 'studentsettingPage']);

Route::get('/student-wallet', [BasicPagesController::class, 'studentwalletPage']);










// tutor works
Route::get('/tutor/dashboard', [TutorWorks::class, 'tutorsDashboard'])->middleware('tutorLogin'); // tutor page middleware

Route::get('/tutor/private-profile', [TutorWorks::class, 'privateprofilePage'])->middleware('tutorLogin'); // tutor page middleware

Route::get('/public-profile', [TutorWorks::class, 'publicprofilePage'])->middleware('tutorLogin'); // tutor page middleware

Route::post('/tutor/update-profile-picture', [TutorWorks::class, 'updateProfilePicture'])->middleware('tutorLogin'); // tutor page middleware

Route::post('/tutor/update-profile-about-videos', [TutorWorks::class, 'updateProfileAboutDemoVids'])->middleware('tutorLogin'); // tutor page middleware

Route::post('/tutor/add-new-qualification', [TutorWorks::class, 'addNewQualification'])->middleware('tutorLogin'); // tutor page middleware

Route::post('/tutor/update-qualification', [TutorWorks::class, 'updateQualification'])->middleware('tutorLogin'); // tutor page middleware

Route::get('/tutor/delete-qualification/{qualification_sno}', [TutorWorks::class, 'removeQualification'])->middleware('tutorLogin'); // tutor page middleware


Route::post('/tutor/add-new-course', [TutorWorks::class, 'addNewCourse'])->middleware('tutorLogin'); // tutor page middleware

Route::post('/tutor/update-course', [TutorWorks::class, 'updateCourse'])->middleware('tutorLogin'); // tutor page middleware

Route::get('/tutor/get-specific-course-data/{course_sno}', [TutorWorks::class, 'fetchCourseData'])->middleware('tutorLogin');


Route::get('/tutor/setting', [TutorWorks::class, 'tutorSettingPage'])->middleware('tutorLogin'); // tutor part

Route::post('/tutor/update-settings-info', [TutorWorks::class, 'updateTutorSettings'])->middleware('tutorLogin'); // tutor part

Route::post('/tutor/update-shift-time', [TutorWorks::class, 'updateTutorShift'])->middleware('tutorLogin'); // tutor part

Route::post('/tutor/update-profile-details', [TutorWorks::class, 'updateTutorProfileDetails'])->middleware('tutorLogin'); // tutor part

Route::post('/tutor/update-email', [TutorWorks::class, 'updateTutorEmail'])->middleware('tutorLogin'); // tutor part

Route::post('/tutor/update-user-password', [TutorWorks::class, 'updateTutorPasswords'])->middleware('tutorLogin'); // tutor part


Route::post('/tutor/shedule-a-lesson', [TutorWorks::class, 'sheduleLesson'])->middleware('checkTutorApproval'); // inactive_by_admin_users_cant_see

Route::get('/tutor/schedules', [TutorWorks::class, 'allSchedulesPage'])->middleware('checkTutorApproval'); // inactive_by_admin_users_cant_see

Route::get('/tutor/schedule-requests', [TutorWorks::class, 'scheduleRequestsPage'])->middleware('checkTutorApproval'); // inactive_by_admin_users_cant_see

Route::get('/tutor/accept-shedule/{schedule_sno}', [TutorWorks::class, 'scheduleAccept'])->middleware('tutorLogin'); // tutor part

Route::get('/tutor/bookings', [TutorWorks::class, 'bookingsPage'])->middleware('checkTutorApproval'); // inactive_by_admin_users_cant_see

Route::get('/tutor/my-reviews', [TutorWorks::class, 'allReviewsPage'])->middleware('checkTutorApproval'); // inactive_by_admin_users_cant_see

Route::get('/tutor/shifts', [TutorWorks::class, 'tutorShiftsPage'])->middleware('checkTutorApproval'); // inactive_by_admin_users_cant_see

Route::post('/tutor/book-spec-day-shift', [TutorWorks::class, 'BookTutorShifts'])->middleware('checkTutorApproval'); // inactive_by_admin_users_cant_see



















// KIDS ROUTES 
Route::get('/kids-public-profile', [BasicPagesController::class, 'kidsPublicProfilePage']);

Route::get('/kids/dashboard', [kidsController::class, 'kidParentDashboard'])->middleware('kidsLogin');

Route::post('/kids/add-new-profile', [kidsController::class, 'addNewProfile'])->middleware('kidsLogin');

Route::get('/kids/profile', [kidsController::class, 'kidsProfilePage'])->middleware('kidsLogin');

Route::get('/kids/profile/details/{kid_profile_uid}', [kidsController::class, 'showKidsProfileBroadDetails'])->middleware('kidsLogin');

Route::get('//kids/profile/remove-profile/{kid_profile_uid}', [kidsController::class, 'removeProfile'])->middleware('kidsLogin');

Route::post('/kids/update-existing-profile', [kidsController::class, 'updateExistingProfile'])->middleware('kidsLogin');

Route::get('/kids/setting', [kidsController::class, 'kidsSettingPage'])->middleware('kidsLogin');

Route::post('/kids/update-settings-info', [kidsController::class, 'updateKidsSettings'])->middleware('kidsLogin');

Route::post('/kids/update-profile-details', [kidsController::class, 'updateKidsProfileDetails'])->middleware('kidsLogin');

Route::post('/kids/update-email', [kidsController::class, 'updateKidsEmail'])->middleware('kidsLogin');

Route::post('/kids/update-user-password', [kidsController::class, 'updateKidsPasswords'])->middleware('kidsLogin');

Route::post('/kids/update-profile-picture', [kidsController::class, 'updateProfilePicture'])->middleware('kidsLogin');

























Route::get('/sign-in', [BasicPagesController::class, 'signinPage']);

Route::post('/login-specific-user', [SignUpLoginUserController::class, 'loginSpecificUser']);

Route::get('/sign-up-kids', [BasicPagesController::class, 'signupkidsPage']);

Route::get('/sign-up-student', [BasicPagesController::class, 'signupstudentPage']);

Route::get('/sign-up-tutor', [BasicPagesController::class, 'signuptutorPage']);

Route::get('/student-step', [BasicPagesController::class, 'studentstepPage']);

Route::get('/talk-to-tutor', [BasicPagesController::class, 'talktotutorPage']);

Route::get('/tutor-step', [BasicPagesController::class, 'tutorstepPage']); // tutor page.

Route::get('/logout', [SignUpLoginUserController::class, 'logoutUser']);




Route::post('/signup-new-parent-profile', [SignUpLoginUserController::class, 'parentSignUpForKids']);

Route::post('/signup-new-student', [SignUpLoginUserController::class, 'studentSigningUp']);

Route::post('/update-student-steps', [SignUpLoginUserController::class, 'studentUpdateSteps']);

Route::post('/signup-new-tutor', [SignUpLoginUserController::class, 'teacherSigningUp']);

Route::post('/update-tutor-steps', [SignUpLoginUserController::class, 'tutorUpdateSteps']);


















// adminpanel routes 
Route::get('/admin/login', [adminCredentialsController::class, 'showLoginPage']);

Route::get('/admin/forget-password', [adminCredentialsController::class, 'showForgetPwdPage']);

Route::get('/admin/logout', [adminCredentialsController::class, 'logoutAdmin']);

Route::post('/check-admin-credential', [adminCredentialsController::class, 'checkCredentials']);

Route::post('/check-forgetting-mail', [adminCredentialsController::class, 'checkMail']);

Route::post('/check-admin-otp', [adminCredentialsController::class, 'checkOTP']);

Route::post('/set-new-password', [adminCredentialsController::class, 'setNewPwd']);

Route::post('/check-admin-old-mail-pass', [adminCredentialsController::class, 'checkOldMailPass']);

Route::post('/set-new-admin-mail', [adminCredentialsController::class, 'setNewAdminMail']);

Route::get('/admin/change-admin-email', [AdminRedirects::class, 'mailChangeManagement']);

Route::get('/admin/change-admin-password', [AdminRedirects::class, 'passChangeManagement']);





Route::get('/admin/admindashboard', [AdminRedirects::class, 'showDashBoard'])->middleware('admincheck');

Route::get('/admin/manage-faqs', [AdminRedirects::class, 'manageFaqs'])->middleware('admincheck');

Route::post('/admin/add-new-faq', [AdminRedirects::class, 'addNewFaq'])->middleware('admincheck');

Route::get('/admin/manage-reviews', [AdminRedirects::class, 'managereviews'])->middleware('admincheck');

Route::get('/admin/publish-testimonial/{item_sno}', [AdminRedirects::class, 'publishReviews'])->middleware('admincheck');

Route::get('/admin/unpublish-testimonial/{item_sno}', [AdminRedirects::class, 'unPublishReviews'])->middleware('admincheck');

Route::post('/admin/update-faq', [AdminRedirects::class, 'updateFaq'])->middleware('admincheck');

Route::get('/admin/delete-faq/{faq_sno}', [AdminRedirects::class, 'deletefaq'])->middleware('admincheck');


// manage pricing 
Route::get('/admin/manage-pricings', [AdminRedirects::class, 'managePricings'])->middleware('admincheck');

Route::post('/admin/add-new-package', [AdminRedirects::class, 'addNewPackage'])->middleware('admincheck');

Route::post('/admin/update-package', [AdminRedirects::class, 'updatePackage'])->middleware('admincheck');


// Route::post('/admin/update-weekly-package', [AdminRedirects::class, 'updateweeklyPackage'])->middleware('admincheck');

// Route::post('/admin/update-monthly-package', [AdminRedirects::class, 'updatemonthlyPackage'])->middleware('admincheck');

// Route::post('/admin/update-yearly-package', [AdminRedirects::class, 'updateyearlyPackage'])->middleware('admincheck');



Route::get('/admin/delete-package-service/{deletingid}', [AdminRedirects::class, 'DeletePackageService'])->middleware('admincheck');



Route::get('/admin/site-information-setup', [siteInformationController::class, 'showPage'])->middleware('admincheck');

Route::post('/admin/edit-site-information', [siteInformationController::class, 'editInformation'])->middleware('admincheck');


Route::get('/admin/all-users', [AdminRedirects::class, 'showAllUsers'])->middleware('admincheck');

Route::get('/admin/remove-user/{user_id}', [AdminRedirects::class, 'removeUser'])->middleware('admincheck');

Route::get('/show-details-of-user-{user_id}', [AdminRedirects::class, 'showUsersProfileData'])->middleware('admincheck');

Route::post('/admin/update-users-approval', [AdminRedirects::class, 'updateUserType'])->middleware('admincheck');

Route::get('/admin/all-reviews', [AdminRedirects::class, 'showAllReviews'])->middleware('admincheck');

Route::get('/admin/remove-review/{deleting_sno}', [AdminRedirects::class, 'deleteReview'])->middleware('admincheck');

Route::get('/admin/all-schedules', [AdminRedirects::class, 'showAllSchedules'])->middleware('admincheck');

Route::get('/admin/remove-schedule/{deleting_sno}', [AdminRedirects::class, 'deleteSchedule'])->middleware('admincheck');

Route::get('/admin/all-bookings', [AdminRedirects::class, 'showAllBookings'])->middleware('admincheck');

Route::get('/admin/remove-booking/{deleting_sno}', [AdminRedirects::class, 'deleteBooking'])->middleware('admincheck');

Route::get('/admin/all-courses', [AdminRedirects::class, 'showAllCourses'])->middleware('admincheck');

Route::get('/admin/remove-course/{deleting_sno}', [AdminRedirects::class, 'deleteCourse'])->middleware('admincheck');

Route::get('/admin/payments', [AdminRedirects::class, 'showPaymentPage'])->middleware('admincheck');

Route::get('/admin/release-funds/{releasing_serial}', [AdminRedirects::class, 'releasePayment'])->middleware('admincheck');



Route::get('/admin/manage-frequently-asked-questions', [AdminRedirects::class, 'showFaqPage'])->middleware('admincheck');

Route::post('/admin/add-new-faq', [AdminRedirects::class, 'addNewFaquestion'])->middleware('admincheck');

Route::post('/admin/update-faq', [AdminRedirects::class, 'updateFaquestion'])->middleware('admincheck');

Route::get('/admin/remove-faq/{faq_serial}', [AdminRedirects::class, 'removeFaq'])->middleware('admincheck');



// admin schedule fixes 
Route::get('/admin/fix-shifts', [ShiftsCreateController::class, 'ShiftsCreatePage'])->middleware('admincheck');

Route::post('/admin/spec-day-shift', [ShiftsCreateController::class, 'UploadSpecDayShifts'])->middleware('admincheck');

Route::get('/admin/show-powerpoints', [pptxController::class, 'showPPTXPage'])->middleware('admincheck');

Route::post('/admin/add-new-pptx-file', [pptxController::class, 'addNewPptx'])->middleware('admincheck');

Route::post('/admin/update-pptx-data', [pptxController::class, 'UpdateExistingPptx'])->middleware('admincheck');

Route::get('/admin/fetch-pptx-details/{ppt_serial}', [pptxController::class, 'showPPTData'])->middleware('admincheck');

Route::get('/admin/remove-powerpoint/{removing_sno}', [pptxController::class, 'removePptx'])->middleware('admincheck');

Route::post('/admin/add-new-category', [pptxController::class, 'addNewPPTCategory'])->middleware('admincheck');

Route::post('/admin/update-ppt-category', [pptxController::class, 'updatePPTCategory'])->middleware('admincheck');

Route::get('/admin/remove-category/{serial}', [pptxController::class, 'removePPTCategory'])->middleware('admincheck');




















Route::get('/clear', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('config:cache');
    Artisan::call('view:clear');
    Artisan::call('optimize');
    return "Cleared!";
});
