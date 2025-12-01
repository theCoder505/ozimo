@extends('userpanel.layout.app')

@section('title')
    {{ $userfname }}
    {{-- On {{ $appname }} --}}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/css/messaging.css" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    <div class="main-container">
        <div class="chating_panel">
            <div class="left_chats @if ($chat_id == '') left_noselect_chat @endif">
                @forelse ($chat_bars as $chat_bars)
                    @if ($user_serial == $chat_bars->receiver_id)
                        @php
                            $compare_id = $chat_bars->sender_id;
                        @endphp
                    @else
                        @php
                            $compare_id = $chat_bars->receiver_id;
                        @endphp
                    @endif

                    @forelse ($all_users as $users)
                        @if ($compare_id == $users->id_check)
                            @php
                                $final_user_name = $users->fname;
                                $final_user_image = $users->user_image;
                                $final_user_serial = $users->id_check;
                            @endphp
                        @endif
                    @empty
                    @endforelse

                    @if ($chat_id != '')
                        <div class="chat_with_person @if ($chat_id == $final_user_serial) activated_chat @endif"
                            data-imgsrc="{{ $final_user_image }}" data-username="{{ $final_user_name }}"
                            data-userid="{{ $final_user_serial }}" onclick="activeChat(this)">
                            <div class="person_img">
                                <img src="{{ $final_user_image }}" alt="C" class="chat_person">
                                {{-- <div class="active_badge"></div> --}}
                            </div>
                            <div class="chat_shorts">
                                <div class="chat_user_name">{{ $final_user_name }}</div>
                                <div class="chat_details">
                                    {{ strlen($chat_bars->message) > 35 ? substr($chat_bars->message, 0, 35) . '...' : $chat_bars->message }}
                                </div>
                            </div>
                            <div class="chat_time">
                                {{ $formatted_datetime = date('h:i A d/m/y', strtotime($chat_bars->time)) }}
                            </div>
                        </div>
                    @endif


                    @if ($chat_id == '')
                        <div class="chat_with_person side_chat" data-sideuid="{{ $final_user_serial }}"
                            data-imgsrc="{{ $final_user_image }}" data-username="{{ $final_user_name }}"
                            data-userid="{{ $final_user_serial }}" onclick="activeChat(this)">
                            <div class="person_img">
                                <img src="{{ $final_user_image }}" alt="C" class="chat_person">
                            </div>
                            <div class="chat_shorts">
                                <div class="chat_user_name">{{ $final_user_name }}</div>
                                <div class="chat_details">
                                    {{ strlen($chat_bars->message) > 35 ? substr($chat_bars->message, 0, 35) . '...' : $chat_bars->message }}
                                </div>
                            </div>
                            <div class="chat_time">
                                {{ $formatted_datetime = date('h:i A d/m/y', strtotime($chat_bars->time)) }}
                            </div>
                        </div>
                    @endif
                @empty
                @endforelse




            </div>








            <div class="right_main_chat">
                <input type="hidden" class="mySerial" value="{{ $user_serial }}">
                <input type="hidden" class="my_img" value="{{ $userImg }}">
                <input type="hidden" class="user_fname" value="{{ $userfname }}">
                <div class="right_part @if ($chat_with == '') d-none @endif">
                    <div class="picked_user_details">
                        @if ($chat_with == '')
                            <div class="person_img">
                                <img src="" alt="{{ $appname }}" class="chat_person selected_person">
                                <div class="person_acc_badge active_badge"></div>
                            </div>
                            <div class="chat_shorts">
                                <div class="chat_user_name selected_name"></div>
                            </div>
                        @else
                            @forelse ($chat_with as $chat_with)
                                <div class="person_img">
                                    <img src="{{ $chat_with->user_image }}" alt="{{ $chat_with->fname }}"
                                        class="chat_person selected_person">
                                    <div class="person_acc_badge active_badge"></div>
                                </div>
                                <div class="chat_shorts">
                                    <div class="chat_user_name selected_name">{{ $chat_with->fname }}</div>
                                </div>
                            @empty
                            @endforelse
                        @endif
                        <div class="go_back" onclick="concludeChatting()">
                            <i class="fa fa-chevron-left"></i>
                        </div>
                    </div>


                    <div class="chat_box">
                        <div class="all_texts">
                            @forelse ($prev_chats as $chats)
                                @if ($chats->sender_id == $user_serial)
                                    <div class="own_person_chat">
                                        <div class="translate"><img src="/conferenceassets/images/translator.png"
                                                alt="" class="g_translate" onclick="translateText(this)"></div>
                                        <pre class="chatter_text">{{ $chats->message }}</pre>
                                    </div>
                                @else
                                    @if ($chats->receiver_id == $user_serial)
                                        <div class="other_person_chat">
                                            <div class="chatter_short_details">
                                                <img src="{{ $chat_with->user_image }}" alt="" class="chatter_img">
                                                <pre class="chatter_text">{{ $chats->message }}</pre>
                                                <div class="translate"><img src="/conferenceassets/images/translator.png"
                                                        alt="" class="g_translate" onclick="translateText(this)">
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            @empty
                            @endforelse
                        </div>
                    </div>



                    <div class="message_box">
                        <input type="hidden" class="_token" name="_token" value="{{ csrf_token() }}">
                        <input type="hidden" class="send_text_to" value="{{ $chat_id }}">
                        <textarea class="form-control form-control-flush ps-0 message_field" rows="1" data-kt-element="input"
                            placeholder="Type a message" id="messageTextarea"></textarea>
                        <button class="send_message">
                            <img src="assets/media/svg/send.svg" alt="" class="message_sending"
                                onclick="sendMessage(this)">
                        </button>
                        {{-- <div class="google_translator">
                            <div class="translate_text"> <i class="fa fa-globe" aria-hidden="true"></i></div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection



@section('customjs')
    <script src="/assets/js/messaging.js"></script>
@endsection
