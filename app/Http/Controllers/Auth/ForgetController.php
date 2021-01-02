<?php

namespace App\Http\Controllers\Auth;

use App\User;
use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;

class ForgetController extends Controller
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
//forget send
  public function send()
  {
    return view('api.verify.forget_send');
  }
//forget view(button click)
  public function view($token)
  {
    $data = [
      'title' => 'RESET PASSWORD',
      'msg'   => 'Please click on the link below to reset your password.',
      'verify_token'   => $token,
      'button'=> 'RESET NOW'
    ];
    return view('api.verify.forget',compact('data'));
  }
//forget check
  public function check(Request $request)
  {
    $data = $request->validate([
      'token' => 'required|string',
      'password' => 'required|confirmed|min:8',
      'g-recaptcha-response' => 'required|captcha',
    ]);
    $token = $data['token'];
    $user = User::where(['verify_token'=>$token])->get()->first();
    if (empty($user)){
      $notification = [
        'type'   => 'error',
        'header' => 'Verify url Expired',
        'msg'    => 'Your url was expired. Please try again'
      ];
      return view('api.verify.forget_send',compact('notification'));
    }else{
      $user->password = $data['password'];
      $new_token = $this->create_verify_code();
      $user->verify_token = $new_token;
      try{
        $user->save();
        $notification = [
          'type'   => 'success',
          'header' => 'Success!',
          'msg'    => 'Successfully changed your password. You can login with new password now.'
        ];
        return view('frontend.subscribe', compact('notification'));
      }catch (QueryException $e){
        return Redirect::back()->withErrors(['server'=>['Some problem with server. try again after 2 minutes.']]);
      }
    }
  }
}
