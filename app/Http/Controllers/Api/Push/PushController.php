<?php

namespace App\Http\Controllers\Api\Push;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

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

    public function testPush(Request $request)
    {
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
