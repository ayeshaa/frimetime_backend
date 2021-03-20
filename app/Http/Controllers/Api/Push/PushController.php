<?php

namespace App\Http\Controllers\Api\Push;

use App\Http\Controllers\Controller;
use App\User;
use App\Notification;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class PushController extends Controller
{
    public function __construct()
    {

    }
    public function deviceRegister(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'deviceKey' => 'required|unique:users|min:10',
        ]);
        if ($validator->fails()) {
            return response()->json([
                "code" => 400,
                "error" => $validator->errors()
            ]);
        }
        $credential = auth()->user();
        $user = User::where("id", $credential->id)->get()->first();
        $user->deviceKey = $request->deviceKey;
        try{
            $user->save();
            return response()->json([
                'code' => 200,
                'success' => [
                    'msg' => 'Success.'
                ]
            ]);
        }catch (QueryException $e){
            return response()->json([
                'code' => 500,
                'error' => [
                    'msg' => 'Server error.'
                ]
            ]);
        }
    }

    public function send_push($notification)
    {
        $user = auth()->user();
        $data = [
            "to" => $user->deviceKey,
            "notification" => $notification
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

//get notification list
    public function get_notifications(Request $request)
    {
    try
    {
        $user = Auth::user();
        $user_id = $user['id'];
        
         $notifications = Notification::where(['toUserID' => $user_id])->orderBy('updated_at', 'desc')->get();
         foreach ($notifications as $notif) {
         $notif->IsUnread=0;
         $notif->save();
         }
                return response()->json([
                    'code' => 200,
                    'success' => [
                        'msg' => "Success"
                    ],
                    'data' => [
                        'notifications' => $notifications,
                    ]
                ]);
    }
    catch (QueryException $e){
            return response()->json([
                'code' => 500,
                'error' => [
                    'msg' => 'Server error.'
                ]
            ]);
        }   
    }
    //get unread notifications
      public function get_unread_notifications(Request $request)
    {
        $user = Auth::user();
        $user_id = $user['id'];
        $isunread=false;
        
         $notifications = Notification::where(['toUserID' => $user_id, 'IsUnread' => 1])->orderBy('updated_at', 'desc')->get();
         $count = $notifications->count();
         if($count>0)
         $isunread=true;
                return response()->json([
                    'code' => 200,
                    'success' => [
                        'msg' => "Success"
                    ],
                    'data' => [
                     'unread' => $isunread,
                        'count' => $count,
                        'notifications' => $notifications,
                        
                    ]
                ]);
            
    }

    public function delete_notifications(Request $request)
    {
    $user = Auth::user();
        $user_id = $user['id'];
        $notification_id = $request['id'];
        if (empty($notification_id)) {
            return response()->json([
                'code' => 400,
                'error' => [
                    'notification_id' => [
                        'notification_id is required field.'
                    ]
                ]
            ]);
        }
          try {
            $notification = Notification::where(['id' => $notification_id])->get()->first();
            if (empty($notification)) {
                return response()->json([
                    'code' => 422,
                    'error' => [
                        'notification_id' => [
                            'notification_id is not correct. or You can\'t delete this.'
                        ]
                    ]
                ]);
            }
            $result = $notification->delete();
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
      public function delete_all_notifications(Request $request)
    {
    $user = Auth::user();
        $user_id = $user['id'];
          try {
            $notification = Notification::where(['toUserID' => $user_id])->get();
            if (empty($notification)) {
                return response()->json([
                    'code' => 422,
                    'error' => [
                        'notification_id' => [
                            'No notifications found or You can\'t delete this.'
                        ]
                    ]
                ]);
            }
            $result = Notification::where(['toUserID' => $user_id])->where('type' , '=', Null)->delete();
            if ($result >0) {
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
                        'msg' => 'no notifications found.'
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
    public function testPush(Request $request)
    {
    return "hah";
       $response = $this->send_push(
           [
               'title'=>$request->title,
               'body'=>$request->body,
               'icon'=>asset('favicon.ico')
           ]
       );
       return $response;
    }
}
