<?php

namespace App\Http\Controllers\Api\Friend;

use App\FriendsList;
use App\Frime;
use App\Invite;
use App\Http\Controllers\Controller;
use App\User;
use App\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FriendController extends Controller
{
    public function __construct()
    {

    }

//get users
    public function all_users(Request $request)
    {
        $users = User::where(['status' => '1']);

        if (!empty($request->country)) {
            $users->where('country', 'like', '%' . $request->country . '%');
        }
        if (!empty($request->city)) {
            $users->where('city', 'like', '%' . $request->city . '%');
        }
        if (!empty($request->keyword)) {
            $users->where('username', 'like', '%' . $request->keyword . '%');
        }
        $results = $users->select('id', 'image', 'username', 'description')->get();
        return response()->json([
            'code' => 200,
            'success' => [
                'msg' => "Success"
            ],
            'data' => $results
        ]);
    }

//invite friend
    public function invite(Request $request)
    {
        $user = Auth::user();
        $user_id = $user['id'];
        $friend_id = (int)$request['friend_id'];
        if (empty($friend_id)) {
            return response()->json([
                'code' => 400,
                'error' => [
                    'friend_id' => ['friend_id is required field.']
                ]
            ]);
        }
        $check = FriendsList::where(['user_1' => $user_id, 'user_2' => $friend_id])->get()->first();
        $check2 = FriendsList::where(['user_2' => $user_id, 'user_1' => $friend_id])->get()->first();
        if ($user_id == $friend_id || !empty($check) || !empty($check2)) {
            return response()->json([
                'code' => 422,
                'error' => [
                    'msg' => 'Invite info is not correct.'
                ],
                'data' => [
                    $check,
                    $check2
                ]
            ]);
        } else {
            try {
                FriendsList::create([
                    'user_1' => $user_id,
                    'user_2' => $friend_id,
                ]);
                $friend_list = FriendsList::where([
                    'user_1' => $user_id,
                    'user_2' => $friend_id
                ])->get()->first();

                $friend = User::where(['id' => $friend_id])->get()->first();
                $BodyData=['request_id' => $friend_list->id, 'from' =>  $user['username']];
                $data = [
                    'title' => "friend_request",
                    'body' => $BodyData, //"{'request_id': '" . $friend_list->id . "', 'from':'" . $user['username'] . "'}",
                    'icon' => asset($user['image'])
                ];
                  $pushdata = [
                    'title' => "Friend Request",
                    'body' => $user['username']."wants to be your Friend!", //"{'request_id': '" . $friend_list->id . "', 'from':'" . $user['username'] . "'}",
                    'icon' => asset($user['image']),
                     "click_action" => 'https://app.frimetime.com/app/groups',
                ];
                $response = $this->send_push($friend['deviceKey'], $pushdata);
                $touserID =  User::where(['id' => $friend_id])->get()->first()->id;
            $dataString = json_encode($data);
                 Notification::create([
                    'todeviceKey' =>  $friend['deviceKey'],
                    'toUserID' => $touserID,
                    'message' => $dataString,
                    'type' => "Request"
                ]);
                
                return response()->json([
                    'code' => 200,
                    'success' => [
                        'msg' => 'Success',
                    ],
                    'data' => [
                        'invite_id' => $friend_list->id
                    ]
                ]);
            } catch (QueryException $e) {
                if ($e->errorInfo[1] == 1452) {
                    return response()->json([
                        'code' => 422,
                        'error' => [
                            'msg' => 'Invite info is not correct.',
                        ],
                    ]);
                }
                return response()->json([
                    'code' => 500,
                    'error' => [
                        'msg' => 'Server error.',
                    ],
                    'data' => $e
                ]);
            }
        }
    }

//invite friend accept
    public function accept_invite(Request $request)
    {
        $user = Auth::user();
        $user_id = $user['id'];
        $validator = Validator::make($request->all(), [
            'invite_id' => 'required',
            'accept' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json([
                "code" => 400,
                "error" => $validator->errors()
            ]);
        }
        $invite = FriendsList::where(['id' => $request['invite_id'], 'user_2' => $user_id])->get()->first();
        if (empty($invite)) {
            return response()->json([
                'code' => 422,
                'error' => [
                    'msg' => 'invite_id is not correct. Or you are not allowed',
                ],
            ]);
        }
        if ((int)$invite->status == '1') {
            return response()->json([
                'code' => 422,
                'error' => [
                    'msg' => 'Already accepted',
                ],
            ]);
        }
        if ($request->accept == 'yes') {
            $invite->status = "1";
        } else if ($request->accept == 'no') {
            $invite->status = "2";
        } else {
            return \response()->json([
                'code' => '422',
                'error' => [
                    'msg' => 'accept have to be yes or no'
                ],
            ]);
        }
        try {
            $invite->save();
            if($invite->status == "1")
            {
                $to = User::where(['id' => $invite->user_1])->get()->first()->deviceKey;
                $bodyData=['result' => $invite->status, 'from' => $user['username'] ];
                $data = [
                    'title' => "accepted_friend_request",
                    'body' => $bodyData, // "{'result':'" . $invite->status . "', 'from':'".$user['username']."'}",
                    'icon' => asset($user['image'])
                ];
                 $pushdata = [
                    'title' => "Request accepted",
                    'body' => $user['username']."accepted your friend request!", 
                    'icon' => asset($user['image']),
                     "click_action" => 'https://app.frimetime.com/app/groups',
                ];
                $response = $this->send_push($to, $pushdata);
                $touserID =  User::where(['id' => $invite->user_1])->get()->first()->id;
                $dataString = json_encode($data);
                     Notification::create([
                        'todeviceKey' =>  $to,
                        'toUserID' => $touserID,
                        'message' => $dataString,
                    ]);
            }
            else
            {
                 $invite->delete();
            }
            return \response()->json([
                'code' => 200,
                'success' => [
                    'msg' => 'Success',
                ],
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'code' => 500,
                'error' => [
                    'msg' => 'Server error.',
                ],
                'data' => $e
            ]);
        }
    }

//get friends
    public function get_friends(Request $request)
    {
        $user = Auth::user();
        $user_id = (int)$user['id'];
        if (!empty($request->condition)) {
            //get invited all users
            if ($request->condition == 2) {
                $friends = FriendsList::where(['user_1' => $user_id]);
                $friends = $friends->where('status', '0')->get();
                //get invited users
            } else if ($request->condition == 1) {
                $friends = FriendsList::where(['user_2' => $user_id]);
                $friends = $friends->where('status', '0')->get();
            }
        } else {
            $friendsAddedbyMe = FriendsList::where(['user_1' => $user_id]); 
            $friendsAddedbyMe = $friendsAddedbyMe->where('status', '1')->get();
             $acceptedfriends = FriendsList::where(['user_2' => $user_id]); 
            $acceptedfriends = $acceptedfriends->where('status', '1')->get();
        }
        $friend_list = [];
        foreach ($acceptedfriends as $friend) {
            if ($friend->user_1 == $user_id) {
                $friend = User::where(['id' => $friend->user_2])->select('id', 'image', 'username')->get()->first();
                array_push($friend_list, $friend);
            } else {
                $friend = User::where(['id' => $friend->user_1])->select('id', 'image', 'username')->get()->first();
                array_push($friend_list, $friend);
            }
        }
        foreach ($friendsAddedbyMe as $friend) {
            if ($friend->user_1 == $user_id) {
                $friend = User::where(['id' => $friend->user_2])->select('id', 'image', 'username')->get()->first();
                array_push($friend_list, $friend);
            } else {
                $friend = User::where(['id' => $friend->user_1])->select('id', 'image', 'username')->get()->first();
                array_push($friend_list, $friend);
            }
        }
        return response()->json([
            'code' => 200,
            'success' => [
                'msg' => 'Success'
            ],
            'data' => $friend_list
        ]);
    }
    //get friends profile
    public function get_friend_profile(Request $request)
    {
        $user = Auth::user();
        $user_id = (int)$user['id'];
           $friend_id = (int)$request['friend_id'];
        if (empty($friend_id)) {
            return response()->json([
                'code' => 400,
                'error' => [
                    'friend_id' => ['friend_id is required field.']
                ]
            ]);
        }
        $friend = User::where(['id' => $friend_id])->get()->first();
        $frimes = Frime::where(['user_id' => $friend_id])->orderBy('updated_at', 'desc')->get();
            foreach ($frimes as $frime){
                $members = Invite::where(['frime_id'=>$frime->id])->get();
                $frime->member = $members;
                 $start_dateTime= $frime->created_at->toDateString().' '.$frime->start_at;
                $frime->start_at = $start_dateTime;
            }
        return response()->json([
            'code' => 200,
            'success' => [
                'msg' => 'Success'
            ],
            'data' => $friend,
            'frimes' => $frimes
        ]);
    }

//block friend
    public function block(Request $request)
    {
        $block_id = $request->block_id;
        if (empty($block_id)) {
            return response()->json([
                'code' => 400,
                'error' => [
                    'block_id' => ['block_id is required field.']
                ]
            ]);
        }
        $user = Auth::user();
        $user_id = $user['id'];
        $invite = FriendsList::where(['id' => $block_id, 'status' => '1'])->get()->first();
        if (empty($invite)) {
            return response()->json([
                'code' => 422,
                'error' => [
                    'msg' => 'You are not allowed.'
                ],
            ]);
        } else {
            if ($invite->user_1 == $user_id) {
                $invite->status = '2';
            } else if ($invite->user_2 == $user_id) {
                $invite->status = '3';
            } else {
                return response()->json([
                    'code' => 422,
                    'error' => [
                        'msg' => 'block_id is not correct or you can\'t do this.'
                    ]
                ]);
            }
            try {
                $invite->save();
                return response()->json([
                    'code' => 200,
                    'success' => [
                        'msg' => 'Success'
                    ]
                ]);
            } catch (QueryException $e) {
                return response()->json([
                    'code' => 500,
                    'error' => [
                        'msg' => 'Server error.'
                    ]
                ]);
            }

        }
    }

//unblock friend
    public function unblock(Request $request)
    {
        $block_id = $request->block_id;
        if (empty($block_id)) {
            return response()->json([
                'code' => 400,
                'error' => [
                    'block_id' => ['block_id is required field.']
                ]
            ]);
        }
        $user = Auth::user();
        $user_id = $user['id'];
        $block = FriendsList::where(['id' => $block_id])->get()->first();
        if ($block->user_1 == $user_id && $block->status == '2') {
            $block->status = '1';
        } elseif ($block->user_2 == $user_id && $block->status == '3') {
            $block->status = '1';
        } else {
            return response()->json([
                'code' => 422,
                'error' => [
                    'msg' => 'You are not allowed.'
                ]
            ]);
        }

        try {
            $block->save();
            return response()->json([
                'code' => 200,
                'success' => [
                    'msg' => 'Success',
                ],
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'code' => 500,
                'error' => [
                    'msg' => 'Server error.'
                ],
            ]);
        }
    }

//delete friend
    public function delete(Request $request)
    {
        $user = Auth::user();
        $user_id = $user['id'];
        if (empty($request['friend_id'])) {
            return response()->json([
                'code' => 422,
                'error' => [
                    'friend_id' => 'friend_id is required field.'
                ]
            ]);
        }
        $friend_list = FriendsList::where(['user_1' => $request['friend_id'], 'user_2' => $user_id])->get()->first();
        if (empty($friend_list)) {
            $friend_list = FriendsList::where(['user_2' => $request['friend_id'], 'user_1' => $user_id])->get()->first();
        }
        if (empty($friend_list)) {
            return response()->json([
                'code' => 422,
                'error' => [
                    'msg' => 'This friend was deleted, or no invited.'
                ]
            ]);
        }
        try {
            $friend_list->delete();
            return response()->json([
                'code' => 200,
                'success' => [
                    'msg' => "Success",
                ]
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'code' => 500,
                'error' => [
                    'msg' => 'Server error.',
                ]
            ]);
        }
    }

//send push
    public function send_push($to, $notification)
    {
        $user = auth()->user();
        $data = [
            "to" => $to,
             "data" =>  [
            "notification" => $notification
        ],
        "notification" => $notification,
        ];
        $dataString = json_encode($data);

        $header = [
            'Authorization: key=' . env("FIREBASE_SERVERKEY"),
            'Content-Type: application/json',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);
        $response = curl_exec($ch);

        return $response;
    }

}
