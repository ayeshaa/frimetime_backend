<?php

namespace App\Http\Controllers\Auth;

use App\User;
use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
class VerifyController extends Controller
{
  public function __construct()
  {

  }
  //create verify token
  public function create_verify_code()
  {
    $token = Str::random(60);
    $token = hash('sha256', $token);
    return $token;
  }
//verify send
  public function send()
  {
    return view('api.verify.verify_send');
  }
//verify view(button click)
  public function view($token)
  {
    $data = [
      'title' => 'EMAIL VERIFICATION',
      'msg'   => 'Please click on the link below to verify your account.',
      'verify_token'   => $token,
      'button'=> 'VERIFY NOW'
    ];
    return view('api.verify.verify',compact('data'));
  }
//check
  public function check(Request $request)
  {
    $validator = Validator::make($request->all(),[
      'token' => 'required|string',
      'g-recaptcha-response' => 'required|captcha',
    ]);
    if($validator->fails()){
      return response()->json([
        'type' => 'error',
        'key'  => 'request',
        'msg'  => $validator->errors(),
      ], 200);
    }
    $token = $request['token'];
    $user = User::where(['verify_token'=>$token])->get()->first();
    if (empty($user)){
      return response()->json([
        'type' => 'error',
        'key'  => 'token',
        'msg'  => 'This token was expired.'
      ],200);
    }else{
      if($user->verify_token == $token){
        $new_token = $this->create_verify_code();
        $user->verify_token = $new_token;
        $user->status       = "1";

        try{
          $user->save();
          return response()->json([
            'type' => 'success',
            'key'  => 'success',
            'msg'  => 'Successfully verified.',
          ],200);
        }catch (QueryException $e){
          return response()->json([
            'type' => 'error',
            'key'  => 'server',
            'msg'  => 'Server error. try again.'
          ],200);
        }
      }else{
        return response()->json([
          'type' => 'error',
          'key'  => 'token',
          'msg'  => 'Your url was expired. Please try again.'
        ],200);
      }
    }
  }
}
