<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $appname }} Conference</title>
    <link rel="stylesheet" href="/conferenceassets/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="/conferenceassets/css/style.css">
    <link rel="icon" href="{{ asset($siteicon) }}" />
    <link rel="shortcut icon" href="{{ asset($siteicon) }}" />

    <script src="https://cdnjs.cloudflare.com/ajax/libs/socket.io/2.0.4/socket.io.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.6.0/css/font-awesome.css"
        integrity="sha512-CB+XYxRC7cXZqO/8cP3V+ve2+6g6ynOnvJD6p4E4y3+wwkScH9qEOla+BTHzcwB4xKgvWn816Iv0io5l3rAOBA=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script src="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js"></script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="/conferenceassets/js/app.js"></script>

    <script>
        $(function() {
            const urlParams = new URLSearchParams(window.location.search);
            var meeting_id = '{{ $schedule_token }}';
            var user_id = "{{ $username }}";
            var user_image = "{{ $userimage }}";

            if (!user_id || !meeting_id) {
                alert('User id or meeting id missing');
                history.back();
                return;
            }
            $("#meetingContainer").show();

            MyApp._init(user_id, meeting_id, user_image);
        })
    </script>

    <style>
        #locaVideoPlayer {
            /* background-image: url('{{ $userimage }}'); */
        }
    </style>
</head>

<body>
    <main class=" d-flex flex-column home-wrap">
        <div class="g-top text-light">
            <div class="top-remote-video-show-wrap d-flex">
                <div id="meetingContainer">
                    <input type="hidden" name="" class="meeting_id" value="{{ $schedule_token }}">
                    <input type="hidden" name="" class="logger_id" value="{{ Cookie::get('logger_sno') }}">
                    <div class="call-wrap" style="background-color: black;">
                        <div class="video-wrap" id="divUsers">

                            <div class="user_section_layout">
                                <div id="me" class="userbox my_video flex-column">
                                    <h2 class="centering_text"></h2>
                                    <!-- ......................HandRaise ...............-->
                                    <div class="display-center">
                                        <img class="handRaise" src="/conferenceassets/images/handRaise.png"
                                            style="position: absolute;height: 30px;top:8%; left: 3%;display: none;" />

                                        <!-- .....................HandRaise .................-->

                                        <img src="{{ $userimage }}" alt=""
                                            class="conference_user_img local_my_img">
                                        <video playsinline autoplay muted id="locaVideoPlayer" class="d-none"></video>
                                    </div>
                                </div>



                                <div id="otherTemplate" class="userbox display-center flex-column">
                                    <h2 class="other_person_name"></h2>
                                    <div class="display-center">
                                        <img class="handraiseimg" src="/conferenceassets/images/handRaise.png"
                                            style="position: absolute;height: 30px;top:8%; left: 3%;display: none;" />

                                        <img src="{{ $sitelogo }}" alt=""
                                            class="conference_user_img live_other_img" style="background: #f7f7f7">
                                        <video playsinline autoplay muted class="othersVideo d-none"></video>
                                        <audio autoplay controls class="othersAudio" style="display:none"></audio>
                                    </div>
                                </div>
                            </div>


                            <div class="pptxDocShow d-none">
                                @if ($logger_type == 'tutor')
                                    <div class="row p-2">
                                        <div class="col-6">
                                            <div class="form-group pptx_options">
                                                <select name="presenting_pptx_category" id=""
                                                    class="form-control" onchange="showPresentation(this)">
                                                    <option value="0" selected disabled>Choose Category</option>
                                                    @forelse ($all_ppt_categories as $category)
                                                        <option value='{{ $category->category_name }}'>
                                                            {{ $category->category_name }}
                                                        </option>
                                                    @empty
                                                    @endforelse
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group pptx_options">
                                                <select name="presenting_pptx" id=""
                                                    class="form-control presentation_titles" onchange="showFrame(this)">
                                                    <option value="0" selected disabled> Choose Presentation Title
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="controls d-none">
                                        <div class="prev_next">
                                            <div class="prev_next_btns prev disabled" onclick="activateSlides('prev')"
                                                aria-disabled="true">
                                                <i class="fa fa-chevron-left"></i>
                                            </div>
                                            <div class="slide_number"></div>
                                            <div class="prev_next_btns next" onclick="activateSlides('next')">
                                                <i class="fa fa-chevron-right"></i>
                                            </div>
                                        </div>

                                        <div class="pen_control">
                                            <input type="range" name="range_input" class="range_input" value="16"
                                                min="5" max="60" onchange="changePenSize(this)">
                                            <div class="eraser_btn" onclick="chooseEraser(this)">
                                                <i class="fa fa-eraser"></i>
                                            </div>
                                            <div class="color_btn focused_btn" onclick="chooseColor(this)"
                                                data-color="#000" style="background: #000">
                                            </div>
                                            <div class="color_btn" onclick="chooseColor(this)" data-color="#8A2BE2"
                                                style="background: #8A2BE2"></div>
                                            <!-- Indigo -->
                                            <div class="color_btn" onclick="chooseColor(this)" data-color="#0000FF"
                                                style="background: #0000FF"></div>
                                            <!-- Blue -->
                                            <div class="color_btn" onclick="chooseColor(this)" data-color="#008000"
                                                style="background: #008000"></div>
                                            <!-- Green -->
                                            <div class="color_btn" onclick="chooseColor(this)" data-color="#FFFF00"
                                                style="background: #FFFF00"></div>
                                            <!-- Yellow -->
                                            <div class="color_btn" onclick="chooseColor(this)" data-color="#FF0000"
                                                style="background: #FF0000"></div>
                                            <!-- Red -->
                                        </div>
                                    </div>
                                @endif


                                <div class="powerpointSlides">
                                    <div class="all_slides"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="g-right-details-wrap bg-light text-secondary h-100"
                    style="flex-basis: 25%;  z-index: 1; display: none;">
                    <div class="meeting-heading-wrap d-flex justify-content-between align-items-center pr-3 pl-3"
                        style="height: 10vh;">
                        <div class="meeting-heading font-weight-bold ">Continue Chatting</div>
                        <div class="meeting-heading-cross display-center cursor-pointer">
                            <span class="material-icons">clear</span>
                        </div>
                    </div>
                    <div class="in-call-chat-wrap mr-3 ml-3 pl-3 pr-3"
                        style="font-size: 14px; height: 78vh; overflow-y: scroll;">
                        <div class="in-call-wrap-up" style="display: none !important;">
                            <div class="in-call-wrap d-flex justify-content-between align-items-center mb-3">
                                <div class="participant-img-name-wrap display-center cursor-pointer">
                                    <div class="participant-img">
                                        <img src="/conferenceassets/images/other.jpg" alt=""
                                            class="border border-secondary"
                                            style="height: 40px;width: 40px;border-radius: 50%;">
                                    </div>
                                    <div class="participant-name ml-2">You</div>
                                </div>
                                <div class="participant-action-wrap display-center">
                                    <div class="participant-action-dot display-center mr-2 cursor-pointer"
                                        style="display: none">
                                        <span class="material-icons">
                                            more_vert
                                        </span>
                                    </div>
                                    <div class="participant-action-pin display-center mr-2 cursor-pointer">
                                        <span class="material-icons">
                                            push_pin
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="chat-show-wrap text-secondary  flex-column justify-content-between h-100"
                            style="font-size: 14px; display: flex;">
                            <div class="chat-message-show" id="messages"></div>
                            <div class="chat-message-sent d-flex justify-content-between align-items-center"
                                style="margin-bottom:35px">
                                <div class="chat-message-sent-input" style="width: 85%;">
                                    <input type="text" name="" class="chat-message-sent-input-field w-100"
                                        id="msgbox" placeholder="Send a message to everyone"
                                        style="border-bottom: 1px solid teal; border: none;">
                                </div>
                                <div class="chat-message-sent-action display-center" id="btnsend"
                                    style="color: teal; cursor:pointer;">
                                    <span class="material-icons">send</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>


            </div>
            <div
                class="g-top-left bg-light text-secondary w-25 d-flex align-items-center justify-content-between pl-2 pr-2">
                <div class="top-left-chat-wrap pt-2 cursor-pointer">
                    <span class="material-icons">message</span>
                </div>
                <div class="top-left-time-wrap"></div>
            </div>
        </div>
        <div class="g-bottom bg-light m-0 d-flex justify-content-between align-items-center">
            <div class="bottom-left d-flex" style="height:10vh">
                <div class="g-details border border-success mb-2" style="display: none;min-height: 19.5vh;">
                    <div
                        class="g-details-heading d-flex justify-content-between align-items-center border-bottom pb-1">
                        <div class="g-details-heading-detail d-flex align-items-center cursor-pointer">
                            <span class="material-icons">error</span style="margin-top:-5px">Details<span></span>
                        </div>
                        <div class="g-details-heading-attachment d-flex align-items-center cursor-pointer">
                            <span class="material-icons">attachment</span
                                style="margin-top:-5px">Attachment<span></span>
                        </div>
                    </div>
                    <div class="g-details-heading-show-wrap">
                        <div class="g-details-heading-show">
                            <div style="font-weight: 600;color:gray">Joining Info</div>
                            <div class="meeting_url" style="padding: 5px 0;" data-toggle="tooltip"
                                data-placement="top"></div>
                            <div style="cursor: pointer;">
                                <span class="material-icons" style="font-size: 14px;">content_copy</span>
                                <span class="copy_info font-weight-bold">Copy Joining Info <span
                                        style="display: none;background-color: aquamarine; border-radius: 5px;"
                                        class="link-conf font-weight-bold p-1">Link Copied</span></span>
                            </div>
                        </div>
                        <div class="g-details-heading-show-attachment" style="display: none;position: relative;">
                            <div class="show-attach-file"></div>
                            <div class="upload-attach-file">
                                <form enctype="multipart/form-data" ref="uploadForm" class="display-center"
                                    id="uploadForm" style="justify-content: space-between;">
                                    <div class="custom-file" style="flex-basis:79%">
                                        <input type="file" class="custom-file-input" id="customFile"
                                            name="imagefile">
                                        <label for="customFile" class="custom-file-label">Choose File</label>
                                    </div>
                                    <div class="share-button-wrap">
                                        <button class="btn btn-primary btn-sm share-attach"
                                            style="flex-basis:19%;padding: 6px 20px;">Share</button>
                                    </div>
                                </form>
                            </div>


                        </div>
                    </div>
                </div>
                <input type="hidden" class="participant-count">
                <div id="timer"><span class="timer_val">{{ $formatted_remaining_time }}</span> Minutes</div>
            </div>
            <div class="bottom-middle d-flex just-content-center align-items-center" style="height: 10vh;">
                <div class="mic-toggle-wrap action-icon-style display-center mr-2 cursor-pointer" id="miceMuteUnmute">
                    <span class="material-icons" style="width: 100%;">mic_off</span>
                </div>
                <div class="end-call-wrap action-icon-style display-center mr-2 cursor-pointer">
                    <span class="material-icons text-danger">call</span>
                </div>
                <div class="video-toggle-wrap action-icon-style display-center cursor-pointer" id="videoCamOnOff">
                    <span class="material-icons" style="width: 100%;">videocam_off</span>
                </div>
                <!-- .....................HandRaise .................-->
                <div class="handRaiseAction display-center cursor-pointer" id="handRaiseAction"
                    style="margin-left: 5px; display: none;"><Img src="/conferenceassets/images/handRaiseBlack.png"
                        style="height: 30px;width: 30px;" /></div>
                <!-- .....................HandRaise .................-->
            </div>
            <div class="bottom-right d-flex just-content-center align-items-center mr-md-3" id="screenShare-wrap"
                style="height: 10vh;">

                @if ($logger_type == 'tutor')
                    <div class="show_slides" onclick="togglePPTX()">
                        <i class="fa fa-file-powerpoint-o" aria-hidden="true"></i>
                    </div>
                    <div class="present-now-wrap d-flex just-content-center flex-column align-items-center mr-md-5 cursor-pointer"
                        id="ScreenShareOnOf">
                        <span class="material-icons">present_to_all</span>
                    </div>
                @endif

                <div class="option-wrap cursor-pointer display-center" style="height: 10vh; position:relative;">
                    <div class="recording-show">
                        <button class="btn btn-dark text-danger start-record">Start Recording</button>
                    </div>
                    <div class="option-icon" style="display: none;">
                        <span class="material-icons">more_vert</span>
                    </div>
                </div>
            </div>
        </div>



        <div class="top-box-show" style="display: none;"></div>








    </main>


    <script>
        var endingUrl = '/end-conference/{{ $schedule_token }}';


        function sendToBooking() {
            window.location.href = endingUrl;
        }


        var startTimeSeconds = 0;
        setInterval(() => {
            startTimeSeconds = (startTimeSeconds + 1);
            $(".othersVideo").each(function() {
                var backgroundImage = $(this).css('background-image');
                if (backgroundImage === 'none') {
                    if (startTimeSeconds == '{{ $seconds }}') {
                        window.location.href = '/automatic-ending-conference/{{ $schedule_token }}'
                    }
                }
            });
        }, 420000);





        var timer_val = $(".timer_val").html();
        var minutes = parseInt(timer_val.split(":")[0]);
        var seconds = parseInt(timer_val.split(":")[1]);
        var totalSeconds = minutes * 60 + seconds;

        function updateTimer() {
            minutes = Math.floor(totalSeconds / 60);
            seconds = totalSeconds % 60;
            $(".timer_val").html(minutes.toString().padStart(2, "0") + ":" + seconds.toString().padStart(2, "0"));
            totalSeconds--;
            if (totalSeconds < 0) {
                clearInterval(timerInterval);
            }
        }
        updateTimer();
        var timerInterval = setInterval(updateTimer, 1000);


        setInterval(() => {
            if ($(".timer_val").html() == '00:00') {
                window.location.href = endingUrl;
            }
        }, 1000);
    </script>





    <script>
        var conference_id = '{{ $schedule_token }}';


        // pptx part js codes 
        const socket = io('http://localhost:3000');
        // const socket = io('https://ozimo.co.uk:3000',{withCredential:true});
        var penSize = 16;
        var penColor = '#000';

        function showFrame(passedVal) {
            let frameSerial = $(passedVal).val();
            socket.emit('passPptxSerial', {
                frameSerial,
                conference_id
            });
        }


        socket.on('showPptx', ({
            frameSerial,
            reciver_meet_id
        }) => {
            if (conference_id == reciver_meet_id) {
                fetchAndShowSlide(frameSerial);
            }
        });



        function fetchAndShowSlide(frameSerial) {
            $.ajax({
                type: "GET",
                url: "/fetch-presentation/" + frameSerial,
                cache: false,
                success: function(response) {
                    $(".controls").removeClass('d-none');
                    $(".all_slides").html('');
                    let ppt_slide_data = response[0].ppt_slide_images;
                    let dataArray = JSON.parse(ppt_slide_data);
                    let pptLength = dataArray.length;

                    dataArray.forEach(function(img_url, index) {
                        let appendingElement;
                        if (index == 0) {
                            appendingElement = '<div class="slide activeslide"' +
                                'style="background-image: url(/' + img_url + ')">' +
                                '<canvas id="canvas-' + index + '"></canvas>' +
                                '</div>';
                        } else {
                            appendingElement = '<div class="slide"' +
                                'style="background-image: url(/' + img_url + ')">' +
                                '<canvas id="canvas-' + index + '"></canvas>' +
                                '</div>';
                        }
                        $(".all_slides").append(appendingElement);

                        let slide = document.querySelector('.slide');
                        let slideWidth = slide.offsetWidth;
                        let slideHeight = slide.offsetHeight;
                        let canvasId = 'canvas-' + index;
                        let canvas = document.getElementById(canvasId);
                        canvas.width = slideWidth;
                        canvas.height = slideHeight;

                        let context = canvas.getContext('2d');
                        let isDrawing = false;
                        let lastX = 0;
                        let lastY = 0;

                        canvas.addEventListener('mousedown', (e) => {
                            isDrawing = true;
                            [lastX, lastY] = [e.offsetX, e.offsetY];
                        });

                        canvas.addEventListener('mousemove', draw);

                        canvas.addEventListener('mouseup', () => {
                            isDrawing = false;
                            [lastX, lastY] = [0, 0];
                        });
                        canvas.addEventListener('mouseout', () => {
                            isDrawing = false;
                            [lastX, lastY] = [0, 0];
                        });






                        // for mobile 
                        function getTouchPos(canvasDom, touchEvent) {
                            var rect = canvasDom.getBoundingClientRect();
                            return {
                                x: touchEvent.touches[0].clientX - rect.left,
                                y: touchEvent.touches[0].clientY - rect.top
                            };
                        }


                        canvas.addEventListener('touchstart', (e) => {
                            e.preventDefault();
                            isDrawing = true;
                            let touchPos = getTouchPos(canvas, e);
                            [lastX, lastY] = [touchPos.x, touchPos.y];
                        });

                        canvas.addEventListener('touchmove', (e) => {
                            e.preventDefault();
                            if (!isDrawing) return;
                            let touchPos = getTouchPos(canvas, e);
                            draw({
                                offsetX: touchPos.x,
                                offsetY: touchPos.y
                            });
                        });

                        canvas.addEventListener('touchend', () => {
                            isDrawing = false;
                            [lastX, lastY] = [0, 0];
                        });

                        canvas.addEventListener('touchcancel', () => {
                            isDrawing = false;
                            [lastX, lastY] = [0, 0];
                        });








                        function draw(e) {
                            if (!isDrawing) return;
                            const currentX = e.offsetX;
                            const currentY = e.offsetY;
                            context.beginPath();
                            context.moveTo(lastX, lastY);
                            context.lineTo(currentX, currentY);
                            context.strokeStyle = penColor;
                            context.lineWidth = penSize;
                            context.lineCap = 'round';
                            context.stroke();

                            socket.emit('draw', {
                                lastX,
                                lastY,
                                currentX,
                                currentY,
                                canvasId,
                                conference_id
                            });

                            [lastX, lastY] = [currentX, currentY];
                        }
                    });
                    $(".slide_number").html('1/' + pptLength);
                }
            });
        }










        socket.on('newDrawing', ({
            lastX,
            lastY,
            currentX,
            currentY,
            canvasId,
            reciver_meet_id
        }) => {
            if (conference_id == reciver_meet_id) {
                const canvas = document.getElementById(canvasId);
                const context = canvas.getContext('2d');
                context.beginPath();
                context.moveTo(lastX, lastY);
                context.lineTo(currentX, currentY);
                context.strokeStyle = penColor;
                context.lineWidth = penSize;
                context.lineCap = 'round';
                context.stroke();
            }
        });












        function changePenSize(passedThis) {
            let currSize = $(passedThis).val();
            penSize = currSize;
            socket.emit('changePenSize', {
                currSize,
                conference_id
            });
        }

        // Function to choose pen color
        function chooseColor(passedThis) {
            let passedColor = $(passedThis).attr("data-color");
            $(".eraser_btn").removeClass("focused_btn");
            $(".color_btn").removeClass("focused_btn");
            $(passedThis).addClass("focused_btn");
            penColor = passedColor;
            socket.emit('changePenColor', {
                passedColor,
                conference_id
            });

            // Disable eraser for all canvases
            let canvases = document.querySelectorAll('canvas');
            canvases.forEach(function(canvas) {
                disableEraser(canvas);
            });
        }

        // Function to choose eraser
        function chooseEraser(passedThis) {
            $(".color_btn").removeClass("focused_btn");
            $(passedThis).addClass("focused_btn");

            socket.emit('enableEraser', conference_id);
            let canvases = document.querySelectorAll('canvas');
            canvases.forEach(function(canvas) {
                enableEraser(canvas);
            });
        }

        // Function to enable eraser
        function enableEraser(canvas) {
            let context = canvas.getContext('2d');
            context.globalCompositeOperation = 'destination-out';

            context.lineWidth = penSize;
            context.strokeStyle = 'rgba(0,0,0,0)';

            let isErasing = false;
            let lastX = 0;
            let lastY = 0;

            canvas.addEventListener('mousedown', startErasing);
            canvas.addEventListener('mousemove', erase);
            canvas.addEventListener('mouseup', stopErasing);
            canvas.addEventListener('mouseout', stopErasing);

            function startErasing(e) {
                isErasing = true;
                [lastX, lastY] = [e.offsetX, e.offsetY];
            }

            function erase(e) {
                if (!isErasing) return;
                context.beginPath();
                context.moveTo(lastX, lastY);
                context.lineTo(e.offsetX, e.offsetY);
                context.stroke();
                [lastX, lastY] = [e.offsetX, e.offsetY];
            }

            function stopErasing() {
                isErasing = false;
            }

            // Function to disable eraser
            function disableEraser() {
                context.globalCompositeOperation = 'source-over';
                canvas.removeEventListener('mousedown', startErasing);
                canvas.removeEventListener('mousemove', erase);
                canvas.removeEventListener('mouseup', stopErasing);
                canvas.removeEventListener('mouseout', stopErasing);
            }

            return disableEraser;
        }

        // Function to disable eraser for a canvas
        function disableEraser(canvas) {
            let disableFunc = enableEraser(canvas);
            disableFunc();
        }






        socket.on('changePenSize', ({
            newSize,
            reciver_meet_id
        }) => {
            if (conference_id == reciver_meet_id) {
                $(".range_input").val(newSize);
                penSize = newSize;
            }
        });


        socket.on('changePenColor', ({
            newColor,
            reciver_meet_id
        }) => {
            if (conference_id == reciver_meet_id) {
                let passedColor = $(newColor).attr("data-color");
                $(".eraser_btn").removeClass("focused_btn");
                $(".color_btn").removeClass("focused_btn");
                $(".color_btn[data-color='" + newColor + "']").addClass("focused_btn");
                penColor = newColor;
                let canvases = document.querySelectorAll('canvas');
                canvases.forEach(function(canvas) {
                    disableEraser(canvas);
                });
            }
        });



        socket.on('enableEraser', ({
            reciver_meet_id
        }) => {
            if (conference_id == reciver_meet_id) {
                let canvases = document.querySelectorAll('canvas');
                canvases.forEach(function(canvas) {
                    enableEraser(canvas);
                });
                $(".color_btn").removeClass("focused_btn");
                $(".eraser_btn").addClass("focused_btn");
            }
        });










        var currSlide = 1;

        function activateSlides(passedType) {
            socket.emit('nextPrevSlide', {
                passedType,
                conference_id
            });
        }


        socket.on('fetchSlideShow', ({
            passedSlideNumber,
            reciver_meet_id
        }) => {
            if (conference_id == reciver_meet_id) {
                let slideLength = $(".all_slides .slide").length;
                if (passedSlideNumber == 'prev') {
                    if (currSlide > 1) {
                        currSlide = (currSlide - 1);
                        $(".slide").removeClass("activeslide");
                        $(".slide:nth-child(" + currSlide + ")").addClass('activeslide');
                        $(".prev_next_btns.next").removeClass("disabled");
                    }
                    if (currSlide == 1) {
                        $(".prev_next_btns.prev").addClass("disabled");
                    }
                } else {
                    if (currSlide < slideLength) {
                        currSlide = (currSlide + 1);
                        $(".slide").removeClass("activeslide");
                        $(".slide:nth-child(" + currSlide + ")").addClass('activeslide');
                        $(".prev_next_btns.prev").removeClass("disabled");
                    }

                    if (currSlide == slideLength) {
                        $(".prev_next_btns.next").addClass("disabled");
                    }
                }
                $(".slide_number").html(currSlide + '/' + slideLength);
            }
        });























        function showPresentation(passedThis) {
            let selectedCat = $(passedThis).val();
            $(".presentation_titles").html('<option value="0" selected disabled>Choose Presentation Title </option>');

            $.ajax({
                type: "GET",
                url: "/fetch-presentation-titles/" + selectedCat,
                cache: false,
                success: function(response) {
                    for (let i = 0; i < response.length; i++) {
                        $(".presentation_titles").append('<option value="' + response[i].sno + '"> ' + response[
                            i].ppt_title + ' </option>');
                    }
                }
            });
        }








        socket.on("showBackground", (yesOrNo) => {
            if (yesOrNo == 'y') {
                $(".othersVideo").removeClass("unsetBG");
            } else {
                $(".othersVideo").addClass("unsetBG");
            }
        });








        let pptxToggled = false;

        function togglePPTX() {
            $(".pptxDocShow").toggleClass("d-none");
            $(".user_section_layout").toggleClass("grid_layout");
            pptxToggled = !pptxToggled;
            socket.emit('togglePPTX', {
                user_meet_id: conference_id,
                toggled: pptxToggled,
            });
        }

        socket.on('togglePPTX', ({
            reciver_meet_id,
            toggled,
        }) => {
            if (conference_id == reciver_meet_id) {
                if (toggled !== pptxToggled) {
                    togglePPTX();
                }
            }
        });
    </script>
</body>

</html>
