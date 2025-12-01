function addUniversityDetails(passedThis) {
    $(".qualification_form").toggleClass("d-none");
}





function showImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            $(input).parent().children(".profile_image").attr("src", e.target.result);
        };
        reader.readAsDataURL(input.files[0]);
    }
}


function showCourseImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            $(input).parent().children("label").children(".profile_image").attr("src", e.target.result);
        };
        reader.readAsDataURL(input.files[0]);
    }
}




function addNewShift(passedThis) {
    let htmlElement = '<div class="col-lg-3 col-md-6 my-2 col-sm-12"><div class="input-group timepicker"><input class="form-control" type="time" name="shift_time[]" required></div></div>';
    $(".shift_time").append(htmlElement);
}



function popupAddCourse(passedThis) {
    $("#add_new_course").modal("show");
}


function updateCourse(passedValue) {
    $(".course_serial").val(passedValue);
    // ajax request 
    $.ajax({
        type: "GET",
        url: "/tutor/get-specific-course-data/" + passedValue,
        cache: false,
        success: function (data) {
            $(".update_course_image").attr('src', data[0].image);
            $(".update_course_title").val(data[0].title);
            $(".update_course_overview").val(data[0].overview);
            $(".update_course_syllabus").val(data[0].syllabus);
            $(".update_course_short_desc").val(data[0].short_desc);
            $("#update_course").modal("show");
        }
    });
}




function showSheduleFormPopup(passedId) {
    $(".lesson_serial").val(passedId);

    $.ajax({
        type: "GET",
        url: "/fetch-shedule-data/" + passedId,
        cache: false,
        success: function (data) {
            $(".shedule_title").html("Shedule Title: " + data[0].title);
            $(".shedule_topic").html("Shedule Topic: " + data[0].topic);
            $(".shedule_duration").html("Lesson Duration: " + data[0].lesson_time + " Minutes");
            $(".duration").val(data[0].lesson_time);
            $("#shedulepoup").modal("show");
        }
    });
}









function showSchedules(passedThis) {
    $(".schedule_main_tab").removeClass("activated");
    $(passedThis).addClass("activated");

    let thisDataId = $(passedThis).attr("data-id");
    $(".event-container").removeClass("active");
    $("#" + thisDataId).addClass("active");
}







function rateTutor(passedThis) {
    var filled_stars = '';
    var unfilled_stars = '';
    for (let index = 0; index < passedThis; index++) {
        filled_stars += '<i class="bi bi-star-fill text-warning fs-1" onclick="rateTutor(' + (index + 1) + ')"></i>';
    }
    for (let j = passedThis; j < 5; j++) {
        unfilled_stars += '<i class="bi bi-star text-warning fs-1" onclick="rateTutor(' + (j + 1) + ')"></i>';
    }
    $(".rate_tutor").html(filled_stars + unfilled_stars);
    $(".star_num").html(passedThis + ".0");
    $(".tot_rating").val(passedThis);
}





function badgeSelect(passedThis) {
    $(".badge").removeClass("selected");
    $(passedThis).addClass("selected");

    let paramVal = $(passedThis).attr("data-id");
    $(".badge_type").val(paramVal);
}




function checkPaypalUserName(passedValue) {
    let value = $(passedValue).val();
    $.ajax({
        type: "GET",
        url: "/tutor/fetch-paypal-user-availibility/" + value,
        cache: false,
        success: function (data) {
            if (data == 1) {
                $(passedValue).parent().children(".warning").html("Username not available!");
                $(passedValue).parent().children(".proceed").html("");
                $(".paypal_edit").attr("disabled", true);
            } else {
                $(passedValue).parent().children(".warning").html("");
                $(passedValue).parent().children(".proceed").html("Username available!");
                $(".paypal_edit").attr("disabled", false);
            }
        }
    });
}


function checkPaypalEmail(passedValue) {
    let value = $(passedValue).val();
    $.ajax({
        type: "GET",
        url: "/tutor/fetch-paypal-email-availibility/" + value,
        cache: false,
        success: function (data) {
            if (data == 1) {
                $(passedValue).parent().children(".warning").html("Email not available!");
                $(passedValue).parent().children(".proceed").html("");
                $(".paypal_edit").attr("disabled", true);
            } else {
                $(passedValue).parent().children(".warning").html("");
                $(passedValue).parent().children(".proceed").html("Email available!");
                $(".paypal_edit").attr("disabled", false);
            }
        }
    });
}



function showSpecWeekData(passedThis) {
    let week_id = $(passedThis).attr("data-id");
    $(".week_name").removeClass("active_week");
    $(passedThis).addClass("active_week");
    $(".week").addClass("d-none");
    $("." + week_id).removeClass("d-none");
}




function showShiftsAndchedules(passedThis) {
    let dateValue = $(passedThis).attr("data-date");
    let tutorsId = $(passedThis).attr("data-tutid");
    $(".day_date").removeClass("activatedDate");
    $(passedThis).addClass("activatedDate");
    $(".date_span").html(dateValue);
    $(".available_times").html("0");
    $(".time_upto").html("");
    $(".available_shifts").html("");
    $(".typo").addClass("d-none");

    var currentDate = new Date();
    var currentMonth = currentDate.getMonth() + 1;
    var currentYear = currentDate.getFullYear();
    var formattedDate = currentYear + '-' + (currentMonth < 10 ? '0' : '') + currentMonth + '-' + dateValue;
    $(".shedule_date").val(formattedDate);



    $.ajax({
        type: "GET",
        url: "/fetch-tutors-schedules/" + dateValue + '/' + tutorsId,
        cache: false,
        success: function (data) {
            if (data != '') {
                let limit = (data.shifts_data.length);
                $(".available_times").html(limit);
                $(".time_upto").append(data.shifts_data[0]);
                $(".time_upto").append(' - ');

                var originalTime = data.shifts_data[limit - 1];
                var currentYear = new Date().getFullYear();
                var timeAsDate = new Date(currentYear + " " + originalTime);
                timeAsDate.setHours(timeAsDate.getHours() + 1);
                var newTime = timeAsDate.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit', hour12: true });
                $(".time_upto").append(newTime);

                for (let i = 0; i < data.shifts_data.length; i++) {
                    $(".available_shifts").append('<div class="shift_data" onclick="bookSchedule(\'' + data.shifts_data[i] + '\')">' + data.shifts_data[i] + '</div>');
                }
                $(".typo").removeClass("d-none");
                $(".typo").html(data.booking_type_data);
            }
        }
    });

    $(".schedule_results").removeClass("d-none");
}










function bookSchedule(passedValue) {
    $("#bookSchedule").modal("show");
    $(".book_typo").html($(".typo").html());
    $(".popup_typo").val($(".typo").html());
    $(".timezone").html($(".time_stamp").html());
    $("#select_time").html("");

    $(".shift_data").each(function () {
        var shiftValue = $(this).text().trim();
        if (passedValue == shiftValue) {
            $("#select_time").append('<option value="' + shiftValue + '" selected>' + shiftValue + '</option>');
        } else {
            $("#select_time").append('<option value="' + shiftValue + '">' + shiftValue + '</option>');
        }
    });
}



function cancelBooking(passedValue) {
    $("#bookSchedule").modal("hide");
}













function cancel_request(passedThis) {
    var userConfirmed = window.confirm("Are you sure you want to proceed?");
    if (userConfirmed) {
        let sendingURL = $(passedThis).attr("data-href");
        window.location.href = sendingURL;
    }
}








function fetchSpecificShifts(passedThis) {
    let passedVal = $(passedThis).val();
    $(".select_shift_times").html("");
    $.ajax({
        type: "GET",
        url: "/fetch-tutors-specificday-shifts/" + passedVal,
        cache: false,
        success: function (data) {
            for (let i = 0; i < data.length; i++) {
                $(".select_shift_times").append('<div class="col-md-4 form-check shifting_time"><input type="checkbox" name="shift_time[]" id="' + data[i] + '" class="form-check-input" value="' + data[i] + '" checked=""><label for="' + data[i] + '" class="shift_select px-2">' + data[i] + '</label></div>');
            }
            if (data.length < 1) {
                $(".create_schedule").attr("disabled", true);
            } else {
                $(".create_schedule").attr("disabled", false);
            }
        }
    });
}







var tutorFindingAPIDate = '';

function openBookingPopup(passedThis) {
    let dateValue = $(passedThis).attr("data-date");
    $(".book_day_date").removeClass("book_activatedDate");
    $(passedThis).addClass("book_activatedDate");


    var currentDate = new Date();
    var currentMonth = currentDate.getMonth() + 1;
    var currentYear = currentDate.getFullYear();
    var formattedDate = currentYear + '-' + (currentMonth < 10 ? '0' : '') + currentMonth + '-' + dateValue;
    var mdyearformat = (currentMonth < 10 ? '0' : '') + currentMonth + '/' + dateValue + '/' + currentYear;
    tutorFindingAPIDate = formattedDate;





    var dateObject = new Date(formattedDate);
    var monthNames = [
        "January", "February", "March", "April", "May", "June",
        "July", "August", "September", "October", "November", "December"
    ];
    var month = monthNames[dateObject.getMonth()];
    var day = dateObject.getDate();
    var year = dateObject.getFullYear();
    var formattedDateString = month + ' ' + (day < 10 ? '0' : '') + day + ', ' + year;



    $("#bookSchedule").modal("show");
    $(".shedule_date").val(mdyearformat);
    $(".popup_typo").val($(".book_typo").html());
    $(".timezone").html(formattedDateString);



    // $.ajax({
    //     type: "GET",
    //     url: "/fetch-tutors-schedules/" + dateValue + '/' + tutorsId,
    //     cache: false,
    //     success: function (data) {
    //         if (data != '') {

    //         }
    //     }
    // });

}












function triggerFile(passedThis) {
    $(passedThis).parent().children('.select_user_profile_img').click();
}


function showKidsImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            $(input).parent().children('.add_user_img').attr("src", e.target.result);
        };
        reader.readAsDataURL(input.files[0]);
    }
}






function addAProfile(passedThis) {
    $(passedThis).parent().remove();
    $(".create_profile_first_step").removeClass("d-none");
}


function nextStep(passedThis) {
    let create_profile_input_val = $(".create_profile_input").val();
    let age_range_val = $(".age_range").val();
    let select_user_profile_img = $(".select_user_profile_img").val();

    console.log(select_user_profile_img);
    if (create_profile_input_val == '' || age_range_val == '') {
        alert("All fields are required!");
    } else {
        $(".create_profile_first_step").addClass("d-none");
        $(".create_profile_second_step").removeClass("d-none");
    }
}



function chooseLevel(passedThis) {
    $(".english_levels").removeClass("choosed_level");
    $(passedThis).addClass("choosed_level");
    let tutorId = $(passedThis).attr("data-level");
    $(".eng_level").val(tutorId);
}






function addAccents(passedThis) {
    $(passedThis).parent().children(".accent_details").toggleClass("d-none");
}






function selectTutor(passedThis) {
    $(".tutor_item").removeClass("selected_tutor");
    $(passedThis).addClass("selected_tutor");
    let tutorId = $(passedThis).attr("data-tutorid");
    $(".final_tutor_id").val(tutorId);
    $(".reserve_btn").attr("disabled", false);
}




function selectProfile(passedThis) {
    $(".profile_item").removeClass("selected_tutor");
    $(passedThis).addClass("selected_tutor");
    let profileuid = $(passedThis).attr("data-profileuid");
    $(".final_profile_uid").val(profileuid);
}


function selectCourse(passedThis) {
    $(".course_item").removeClass("selected_tutor");
    $(passedThis).addClass("selected_tutor");

    let course_serial = $(passedThis).attr("data-course_serial");
    $(".final_course_sno").val(course_serial);
}








function fetchSchedule(passedThis) {
    let choosenShift = $(passedThis).val();
    $(".select_from_tutors").html("");

    $.ajax({
        type: "GET",
        url: "/fetch-all-tutor-shifts/" + choosenShift + '/' + tutorFindingAPIDate,
        cache: false,
        success: function (data) {
            if (data != '') {
                for (let i = 0; i <= data.length; i++) {
                    $(".select_from_tutors").append('<div class="tutor_item" data-tutorid="' + data[i].tutorid + '" onclick="selectTutor(this)"><img src="' + data[i].tutorimg + '" alt="" class="tut_img"><div class="tutor_name">' + data[i].tutorfullname + '</div></div>');
                }
            }
        }
    });
}







function selectPackage(passedThis) {
    $(".form_check_input").removeClass("selected_radio");
    $(passedThis).parent().addClass("selected_radio");


    let checkedVal = $(passedThis).val();

    $.ajax({
        type: "GET",
        url: "/fetch-package-details/" + checkedVal,
        cache: false,
        success: function (data) {
            $(".monthly_price").html(data.monthly[0].package_amount);
            $(".quartely_price").html(data.quarterly[0].package_amount);
            $(".yearly_price").html(data.yearly[0].package_amount);
        }
    });
}


function selectRenewal(passedThis) {
    $(".plan_option_30 .form-group").removeClass("selected_radio");
    $(passedThis).addClass("selected_radio");
}







function checkDetails(passedThis) {
    let price = $(passedThis).parent().children(".amount_data").children("span").html();

    let per_hour_per_week_val = $("input[name='per_hour_per_week']:checked").val();
    let reniwel_type_val = $(passedThis).attr("data-id");
    console.log(reniwel_type_val);

    $(".package_details").html("");
    $(".max_time_a_week").html(per_hour_per_week_val);
    $(".main_price").html(price + "€");

    $.ajax({
        type: "GET",
        url: "/fetch-specific-package-details/" + reniwel_type_val + "/" + per_hour_per_week_val,
        cache: false,
        success: function (data) {
            var appendingData = '';
            for (let i = 0; i < data.length; i++) {
                appendingData = appendingData + `<div class="package_detail">
                <div class="tick_box">
                <i class="fa fa-check"></i>
                </div>
                <div class="service_text"> ${data[0].package_description} </div>
                </div>`;
            }
            $(".package_details").append(appendingData);
            $("#paymentDetails").modal("show");
        }
    });
}







function detectVideoLength(input) {
    if (input.files && input.files[0]) {
        var file = input.files[0];
        var video = document.createElement('video');
        var url = URL.createObjectURL(file);
        video.addEventListener('loadedmetadata', function () {
            URL.revokeObjectURL(url);
            var duration = video.duration;
            if (duration > 120 && duration <= 300) {
                console.log('Video duration is valid:', duration, 'seconds');
            } else {
                console.log('Video duration is not valid:', duration, 'seconds');
                input.value = '';
                alert('Please select a video between 2 to 5 minutes long.');
            }
        });
        video.src = url;
    }
}




function toggleInterst(passedThis){
    $(passedThis).parent().children(".fields_of_interest").toggleClass("d-none");
}



function submitSearch(passedThis) {
    let tutor_name = $(".tutor_name").val().trim();
    let tutor_accent = $(".tutor_accent").val().trim();

    let interest = $("input[name='interest[]']:checked").map(function(){
        return $(this).val();
    }).get();
    
    let english_accent = $("input[name='english_accent[]']:checked").map(function(){
        return $(this).val();
    }).get();

    console.log("Interest:", interest);
    console.log("English Accent:", english_accent);
}



