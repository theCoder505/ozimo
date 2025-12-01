$(".chat").addClass("header-menu-active");

$("footer").remove();
$(".chat_box").scrollTop($(".chat_box")[0].scrollHeight);

function activeChat(passedThis) {
    $(".chat_with_person").removeClass("activated_chat");
    $(passedThis).addClass("activated_chat");
    $(passedThis).children('.chat_shorts').children(".chat_details").removeClass("unread");


    let imgSrc = $(passedThis).attr("data-imgsrc");
    let selected_name = $(passedThis).attr("data-username");
    let SendTextTo = $(passedThis).attr("data-userid");
    $(".selected_person").attr("src", imgSrc);
    $(".selected_name").html(selected_name);

    $(".all_texts").html('');

    $(".right_part").removeClass("d-none");
    $(".person_acc_badge").removeClass("d-none");
    $(".send_text_to").val(SendTextTo);



    let mySerial = $(".mySerial").val();
    let tokenVal = $("._token").val();
    $.post('/fetch-chats-with-user',
        {
            _token: tokenVal,
            picked_user: SendTextTo,
        }).done(function (response) {
            for (let i = 0; i < response.length; i++) {
                var messageBox = '';
                if (response[i].sender_id == mySerial) {
                    messageBox = '<div class="own_person_chat">' +
                        '<div class="translate"><img src="/conferenceassets/images/translator.png" alt="" class="g_translate" onclick="translateText(this)"></div>' +
                        '<pre class="chatter_text">' + response[i].message + '</pre></div>';
                } else {
                    if (response[i].receiver_id == mySerial) {
                        messageBox = '<div class="other_person_chat">' +
                            '<div class="chatter_short_details">' +
                            '<img src="' + imgSrc + '" alt="" class="chatter_img">' +
                            '<pre class="chatter_text">' + response[i].message + '</pre>' +
                            '<div class="translate"><img src="/conferenceassets/images/translator.png" alt="" class="g_translate" onclick="translateText(this)"></div>' +
                            '</div>' +
                            '</div>';
                    }
                }
                $(".all_texts").append(messageBox);
            }
            $(".chat_box").scrollTop($(".chat_box")[0].scrollHeight);
        });
}


function concludeChatting() {
    $(".chat_with_person").removeClass("activated_chat");
    $(".right_part").addClass("d-none");
}



function sendMessage() {
    let user_fname = $(".user_fname").val();
    let sender_img = $(".my_img").val();
    let sender_id = $(".mySerial").val();
    let send_text_to = $(".send_text_to").val();
    let message_Val = $(".message_field").val().trim();
    if (message_Val !== "") {
        let message_Val_to_show_side = message_Val.substring(0, 35);
        let new_text = '<div class="own_person_chat">' +
            '<div class="translate"><img src="/conferenceassets/images/translator.png" alt="" class="g_translate" onclick="translateText(this)"></div>' +
            '<pre class="chatter_text">' + message_Val + '</pre>' +
            '</div>';
        $(".all_texts").append(new_text);
        $(".message_field").val('');
        $(".chat_box").scrollTop($(".chat_box")[0].scrollHeight);


        let tokenVal = $("._token").val();
        $.post('/add-text-to-chats',
            {
                _token: tokenVal,
                receiverId: send_text_to,
                message: message_Val,
            }).done(function (response) {
                if (response == 'success') {
                    socket.emit('sendText', { message_Val, sender_id, send_text_to, sender_img, user_fname });
                    $(".chat_with_person[data-userid='" + send_text_to + "'] .chat_shorts .chat_details").html(message_Val_to_show_side);
                    var $element = $(".chat_with_person[data-userid='" + send_text_to + "']");
                    $(".left_chats").prepend($element);
                } else {
                    console.log('Error!');
                }
            });
    } else {
        alert("First write something!");
    }
}




socket.on('showMessage', ({ message_Val, sender_id, send_text_to, sender_img, user_fname }) => {
    let send_reply_to = $(".send_text_to").val();
    let mySerial = $(".mySerial").val();

    var now = new Date();
    var hours = now.getHours();
    var minutes = now.getMinutes();
    var ampm = hours >= 12 ? 'PM' : 'AM';
    hours = hours % 12;
    hours = hours ? hours : 12; 
    minutes = minutes < 10 ? '0' + minutes : minutes;
    var formattedTime = hours + ':' + minutes + ' ' + ampm + ' ' + (now.getMonth() + 1) + '/' + now.getDate() + '/' + now.getFullYear().toString().substr(-2);

    if (mySerial == send_text_to) {

        if (send_reply_to == sender_id) {
            let chating_with_img_src = $(".selected_person").attr('src');
            let new_message = '<div class="other_person_chat">' +
                '<div class="chatter_short_details">' +
                '<img src="' + chating_with_img_src + '" alt="" class="chatter_img">' +
                '<pre class="chatter_text">' + message_Val + '</pre>' +
                '<div class="translate"><img src="/conferenceassets/images/translator.png" alt="" class="g_translate" onclick="translateText(this)"></div>' +
                '</div>' +
                '</div>';
            $(".all_texts").append(new_message);
            $(".chat_box").scrollTop($(".chat_box")[0].scrollHeight);
        }

        $(".chat_with_person[data-userid='" + sender_id + "']").remove();

        let person_ill_text = $(".send_text_to").val();
        let activate_class = '';
        let message_Val_to_show_side = message_Val.substring(0, 35);
        if (person_ill_text == sender_id) {
            activate_class = 'activated_chat';
        }
        $(".left_chats").prepend('<div class="chat_with_person ' + activate_class + '" data-imgsrc="' + sender_img + '" data-username="' + user_fname + '" data-userid="' + sender_id + '" onclick="activeChat(this)"><div class="person_img"><img src="' + sender_img + '" alt="C" class="chat_person"></div><div class="chat_shorts"><div class="chat_user_name">' + user_fname + '</div><div class="chat_details unread">' + message_Val_to_show_side + '</div></div><div class="chat_time">' + formattedTime + '</div></div>');
    }

});





function translateText(passedThis) {
    let textToTranslate = $(passedThis).parent().parent().children(".chatter_text").html();
    let encodedText = encodeURIComponent(textToTranslate);
    window.open("https://translate.google.com/?text=" + encodedText, "_blank");
}





const messageTextarea = document.getElementById('messageTextarea');
messageTextarea.addEventListener('keydown', function (event) {
    if (event.key === 'Enter' && !event.shiftKey) {
        event.preventDefault();
        sendMessage();
    }
});
















$(document).ready(function () {
    var lastItems = {};
    $('.side_chat').each(function () {
        var userId = $(this).data('sideuid');
        if (lastItems[userId]) {
            lastItems[userId].addClass('should_removed');
        }
        lastItems[userId] = $(this);
    });
    $('.side_chat').not('.should_removed').removeClass('should_removed');
    $(".should_removed").remove();


    var leftChatsContainer = $('.left_noselect_chat');
    var sideChats = leftChatsContainer.children('.side_chat').get().reverse();
    leftChatsContainer.empty().append(sideChats);
});


