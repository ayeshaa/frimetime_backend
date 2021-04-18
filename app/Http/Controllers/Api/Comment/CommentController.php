<?php

namespace App\Http\Controllers\Api\Comment;

use App\Frime;
use App\Http\Controllers\Controller;
use App\Invite;
use App\User;
use App\Notification;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Comment;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
//create comment
    public function create(Request $request)
    {
        $user = Auth::user();
        $user_id = $user['id'];
        $validator = Validator::make($request->all(), [
            'frime_id' => 'required',
            'content' => 'required',
            'parent_id' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'code' => 400,
                'error' => $validator->errors()
            ]);
        }
//guest frime check
        $frime = Frime::where(['id' => $request['frime_id']])->get()->first();
        if ($frime['user_id'] !== $user_id) {
            $guest = Invite::where(['guest_id' => $user_id, 'frime_id' => $request->frime_id])->get()->first();
            if (empty($guest)) {
                return response()->json([
                    'code' => 422,
                    'error' => [
                        'msg' => 'You can\'t add comment.'
                    ]
                ]);
            }
        }
        if ($request['parent_id'] == 0) {
            $status = 0;
        } else {
            $status = 1;
        }
        try {
            if ($request['parent_id'] != 0) {
                $parent_comment = Comment::where(['id' => $request['parent_id']])->get()->first();
                if (empty($parent_comment)) {
                    return response()->json([
                        'code' => 422,
                        'error' => [
                            'parent_id' => 'parent_id is not correct'
                        ]
                    ]);
                }
                $parent_comment->status = 1;
                $parent_comment->save();
            }
            Comment::create([
                'frime_id' => $request['frime_id'],
                'guest_id' => $user_id,
                'parent_id' => $request['parent_id'],
                'content' => $request['content'],
                 'likes' => 0,
                'status' => $status,
            ]);

            $frime = Frime::where(['id' => $request['frime_id']])->get()->first();
            if($frime->user_id != $user_id)
            {
             $to = User::where(['id' => $frime->user_id])->get()->first()->deviceKey;
                $bodyData=['content' => $request['content'], 'from' => $user['username'], 'frime'=>$frime->title ];
                $data = [
                    'title' => "new_message",
                    'body' => $bodyData, 
                    'icon' => asset($user['image'])
                ];
                 $pushdata = [
                    'title' => "You have received a new message from ".$user['username']." on your frime ".$frime->title,
                    'body' =>  $request['content'], 
                    'icon' => asset($user['image']),
                     "click_action" => 'https://app.frimetime.com/app/groups',
                ];
                $this->send_push($to, $pushdata);
                $touserID =  User::where(['id' => $frime->user_id])->get()->first()->id;
            $dataString = json_encode($data);
                 Notification::create([
                    'todeviceKey' =>  $to,
                    'toUserID' => $touserID,
                    'message' => $dataString  
                ]);
                }
            $invites = Invite::where(['frime_id' => $frime->id])->get();
            foreach ($invites as $invite) {
            if($invite->guest_id != $user_id)
            {
                $to = User::where(['id' => $invite->guest_id])->get()->first()->deviceKey;
                $bodyData=['content' => $request['content'], 'from' => $user['username'] ];
                $data = [
                    'title' => "new_message",
                    'body' => $bodyData, 
                    'icon' => asset($user['image']),

                ];
                 $pushdata = [
                    'title' => "You have received a new message from ".$user['username'],
                    'body' =>  $request['content'], 
                    'icon' => asset($user['image']),
                     "click_action" => 'https://app.frimetime.com/app/groups',
                ];
                $this->send_push($to, $pushdata);
                $touserID =  User::where(['id' => $invite->guest_id])->get()->first()->id;
            $dataString = json_encode($data);
                 Notification::create([
                    'todeviceKey' =>  $to,
                    'toUserID' => $touserID,
                    'message' => $dataString  
                ]);
                }
            }
            return response()->json([
                'code' => 200,
                'success' => [
                    'msg' => 'Success.'
                ]
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'code' => 500,
                'error' => [
                    'msg' => 'Server error.'.$e
                ],
            ]);
        }
    }

//get comments
    public function comments(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'frime_id' => 'required'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'code' => 400,
                'error' => $validator->errors()
            ]);
        }

        $frime_id = $request['frime_id'];
        $comments = Comment::where(['frime_id' => $frime_id, 'parent_id' => 0])->orderBy('updated_at', 'desc')->get();
        foreach ($comments as $comment) {
            $like = $comment->likes;
            $likes = explode(',', $like);
            $comment->likes = $likes;
            $replies = Comment::where(['parent_id' => $comment->id,])->orderBy('updated_at', 'desc')->get();
            $comment->replies = $replies;
        }
        return response()->json([
            'code' => 200,
            'success' => [
                'msg' => 'Success.'
            ],
            'data' => $comments
        ]);

    }

//like
    public function like(Request $request)
    {
        $user = Auth::user();
        $user_id = $user['id'];
        $comment_id = $request['comment_id'];
        if (empty($comment_id)) {
            return response()->json([
                'code' => 400,
                'error' => [
                    'comment_id' => [
                        'comment_id is required field.'
                    ]
                ]
            ]);
        }
        $comment = Comment::where(['id' => $comment_id])->get()->first();
        $like = $comment->likes;
        if ($like == '') {
            $comment->likes = strval($user_id);
            try {
                $comment->save();
                return \response()->json([
                    'code' => 200,
                    'success' => [
                        'msg' => 'Success'
                    ]
                ]);
            } catch (QueryException $e) {
                return \response()->json([
                    'code' => 500,
                    'error' => [
                        'msg' => 'Server error.'
                    ]
                ]);
            }
        } else {
            $likes = explode(',', $like);
            foreach ($likes as $li) {
                if ($li == $user_id) {
                    return \response()->json([
                        'code' => 422,
                        'error' => [
                            'msg' => 'You have already done.'
                        ],
                    ]);
                }
            }
            $comment->likes = $like . ',' . strval($user_id);
            try {
                $comment->save();
                return \response()->json([
                    'code' => 200,
                    'success' => [
                        'msg' => 'Success'
                    ],
                ]);
            } catch (QueryException $e) {
                return \response()->json([
                    'code' => 500,
                    'error' => [
                        'msg' => 'Server error.'
                    ]
                ]);
            }
        }
    }

//reply
    public function reply(Request $request)
    {
        $user = Auth::user();
        $user_id = $user['id'];
        $comment_id = $request['comment_id'];
        if (empty($comment_id)) {
            return response()->json([
                'code' => 400,
                'error' => [
                    'comment_id' => [
                        'comment id is required field.'
                    ]
                ]
            ]);
        }
        $comment = Comment::where(['id' => $comment_id])->get()->first();
        $likes = $comment->likes;
        $likes = explode(',', $likes);
        $restring = '';
        foreach ($likes as $li) {
            if ($li == strval($user_id)) {
                $index = array_search(strval($user_id), $likes);
                array_splice($likes, $index, 1);
            } else {
                if ($restring == '') {
                    $restring = $li;
                } else {
                    $restring = $restring . ',' . $li;
                }

            }

        }
        try {
            $comment->likes = $restring;
            $comment->save();
            return \response()->json([
                'code' => 200,
                'success' => [
                    'msg' => 'Success'
                ],
            ]);
        } catch (QueryException $e) {
            return \response()->json([
                'code' => 500,
                'error' => [
                    'msg' => 'Server error.'
                ]
            ]);
        }
    }

//delete comment
    public function delete(Request $request)
    {
        $user = Auth::user();
        $user_id = $user['id'];
        $comment_id = $request['comment_id'];
        if (empty($comment_id)) {
            return response()->json([
                'code' => 400,
                'error' => [
                    'comment_id' => [
                        'comment_id is required field.'
                    ]
                ]
            ]);
        }
        try {
            $comment = Comment::where(['id' => $comment_id, 'guest_id' => $user_id])->get()->first();
//      dd($comment);
            if (empty($comment)) {
                return response()->json([
                    'code' => 422,
                    'error' => [
                        'comment_id' => [
                            'comment_id is not correct. or You can\'t delete this.'
                        ]
                    ]
                ]);
            }
            if ($comment->parent_id != 0) {
                $parent_comment = Comment::where(['id' => $comment->parent_id])->get()->first();
                $parent_comment->status = 0;
                $parent_comment->save();
            }
            $result = $comment->delete();
            if ($result == 1) {
                return \response()->json([
                    'code' => 200,
                    'success' => [
                        'msg' => 'Success'
                    ]
                ]);
            } else {
                return \response()->json([
                    'code' => 422,
                    'error' => [
                        'msg' => 'no comment.'
                    ]
                ]);
            }
        } catch (QueryException $e) {
            return \response()->json([
                'code' => 500,
                'error' => [
                    'msg' => 'Server error.'
                ]
            ]);
        }
    }

    //send push notification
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
