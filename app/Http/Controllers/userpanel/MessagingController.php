<?php

namespace App\Http\Controllers\userpanel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class MessagingController extends Controller
{



    public function chatPage()
    {
        $data = [];
        $chat_id = '';
        $all_users = DB::table('users')->get();
        $chat_with = '';
        $user_serial = Cookie::get('logger_sno');
        $prev_chats = [];
        $userfname = DB::table('users')->where('id_check', $user_serial)->value('fname');
        $userImg = DB::table('users')->where('id_check', $user_serial)->value('user_image');


        $chat_bars = DB::table('chats')
            ->where('receiver_id', $user_serial)
            ->orWhere('sender_id', $user_serial)->get();

        return view('userpanel.pages.messaging', compact('data', 'chat_with', 'chat_id', 'user_serial', 'prev_chats', 'chat_bars', 'all_users', 'userfname', 'userImg'));
    }










    public function chatSpecific($chat_id)
    {
        $data = [];
        $all_users = DB::table('users')->get();
        $chat_with = DB::table('users')->where('id_check', $chat_id)->get();
        $user_serial = Cookie::get('logger_sno');

        $userfname = DB::table('users')->where('id_check', $user_serial)->value('fname');
        $userImg = DB::table('users')->where('id_check', $user_serial)->value('user_image');

        $prev_chats = DB::table('chats')
            ->where(function ($query) use ($chat_id, $user_serial) {
                $query->where('receiver_id', $chat_id)
                    ->where('sender_id', $user_serial);
            })
            ->orWhere(function ($query) use ($chat_id, $user_serial) {
                $query->where('receiver_id', $user_serial)
                    ->where('sender_id', $chat_id);
            })
            ->get();


        $chat_bars = DB::table('chats')
            ->where('receiver_id', $user_serial)
            ->orWhere('sender_id', $user_serial)
            ->orderByDesc('sno')
            ->get();

        $chat_bars = collect($chat_bars)->groupBy(function ($item) {
            return min($item->receiver_id, $item->sender_id) . '-' . max($item->receiver_id, $item->sender_id);
        })->map(function ($group) {
            return $group->first();
        })->values();



        return view('userpanel.pages.messaging', compact('data', 'chat_with', 'chat_id', 'user_serial', 'prev_chats', 'chat_bars', 'all_users', 'userfname', 'userImg'));
    }









    public function fetchMessages(Request $request)
    {
        $chat_id = $request['picked_user'];
        $user_serial = Cookie::get('logger_sno');

        $prev_chats = DB::table('chats')
            ->where(function ($query) use ($chat_id, $user_serial) {
                $query->where('receiver_id', $chat_id)
                    ->where('sender_id', $user_serial);
            })
            ->orWhere(function ($query) use ($chat_id, $user_serial) {
                $query->where('receiver_id', $user_serial)
                    ->where('sender_id', $chat_id);
            })
            ->get();

        return $prev_chats;
    }













    public function sendMessage(Request $request)
    {
        $user_serial = Cookie::get('logger_sno');
        $req_receiverId = $request['receiverId'];
        $req_message = $request['message'];

        $insert = DB::table('chats')->insert([
            'sender_id' => $user_serial,
            'receiver_id' => $req_receiverId,
            'message' => $req_message,
        ]);

        if ($insert) {
            return 'success';
        } else {
            return 'error';
        }
    }


















    //
}
