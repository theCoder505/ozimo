<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">


    <link rel="canonical" href="https://preview.keenthemes.com/metronic8" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.css"
        integrity="sha512-EaaldggZt4DPKMYBa143vxXQqLq5LE29DG/0OoVenoyxDrAScYrcYcHIuxYO9YNTIQMgD8c8gIUU8FQw7WpXSQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="icon" href="{{ asset($siteicon) }}" />
    <link rel="shortcut icon" href="{{ asset($siteicon) }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/media.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css"
        integrity="sha512-6S2HWzVFxruDlZxI3sXOZZ4/eJ8AcxkQH1+JjSe/ONCEqR9L4Ysq5JdT5ipqtzU7WHalNwzwBv+iE51gNHJNqQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/socket.io/2.0.4/socket.io.js"></script>

    @yield('customcss')

    <title>@yield('title')</title>

    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({
                pageLanguage: 'en',
                autoDisplay: false,
                layout: google.translate.TranslateElement.InlineLayout.VERTICAL
            }, 'google_element');
        }
    </script>
</head>

<body>

    @include('userpanel.layout.header')

    <div class="main_content">
        @yield('content')
    </div>
    @include('userpanel.layout.footer')





    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    <script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>

    <script type="text/javascript" src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="https://code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.slick/1.4.1/slick.min.js"></script>


    <script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
    </script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"
        integrity="sha512-lbwH47l/tPXJYG9AcFNoJaTMhGvYWhVM9YI43CT+uteTRRaiLCui8snIgyAN8XWgNjNhCqlAUdzZptso6OCoFQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    @if (Session::has('alertType'))
        @if (Session::get('alertType') == 'success')
            <script>
                toastr.success("{{ Session::get('alertMsg') }}");
            </script>
        @endif
        @if (Session::get('alertType') == 'error')
            <script>
                toastr.error("{{ Session::get('alertMsg') }}");
            </script>
        @endif
    @endif





    <script>
        const socket = io('http://localhost:3000');
        // const socket = io('https://ozimo.co.uk:3000',{withCredential:true});


        var loggerSno = "{{ Cookie::get('logger_sno') }}";


        socket.on("notifyMsg", ({
            sender_id,
            send_text_to,
            user_fname
        }) => {
            if (send_text_to == loggerSno) {
                if (!($(".chat").hasClass("header-menu-active"))) {
                    var audio = new Audio('/tingtong.mp3');
                    audio.play();
                    toastr.success(user_fname + ' sent you a text! <a href="/chat-' + sender_id + '">Check Now</a>',
                        '', {
                            onclick: function() {
                                window.location.href = "/chat-" + sender_id;
                            }
                        });
                }
            }
        });




        socket.on("ringACall", ({
            callto,
            callingBySerial,
            callername,
            conference_id
        }) => {
            if (callto == loggerSno) {
                var audio = new Audio('/call_ring.mp3');
                audio.play();
                setInterval(() => {
                    var audio = new Audio('/call_ring.mp3');
                    audio.play();
                }, 5000);
                $(".ringingCall").removeClass("d-none");
                $(".recive_call").attr("href", '/recive-a-call/' + callingBySerial + '/' + conference_id);
                setTimeout(() => {
                    $(".ringingCall").addClass("d-none");
                }, 60000);
            }
        });
    </script>

    @yield('customjs')

</body>

</html>
