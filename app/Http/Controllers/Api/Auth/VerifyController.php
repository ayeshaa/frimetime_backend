<?php

namespace App\Http\Controllers\Api\Auth;

use App\Mail\VerifyMail;
use App\Mail\ForgetMail;
use App\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Exception;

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
  public function send(Request $request)
  {
    $validator = Validator::make($request->all(),[
      'user' => 'required',
    ]);
    if($validator->fails()){
      return response()->json([
        'code' => 400,
        'error'=>$validator->errors(),
      ]);
    }else{
      $user = User::where(['username'=>$request->user])->get()->first();
      if (empty($user)){
        $user = User::where(['email'=>$request->user])->get()->first();
      }
      if(empty($user)){
        return response()->json([
          'code'  => 422,
          'error' => [
             'msg' => 'This user is not registered.'
          ]
        ]);
      }else{
        $verify = $this->verify($user);
        if($verify == 200){
          return response()->json([
            'code'   => 200,
            'success'=>[
                 'msg' => 'We sent email. If you can\'t see email, please check on junk box.'
            ]
          ]);
        }else{
          return response()->json([
            'code' => 422,
            'error' => [
              'msg' => 'Not valid email. try again with other.'
            ]
          ]);
        }
      }
    }
  }
//email send
  public function verify(User $user)
  {
    try{
      $code = $this->create_verify_code();
      $user->verify_token = $code;
      $user->save();
      Mail::to($user->email)->send(new VerifyMail($user));
      return 200;
    }catch (Exception $e){
      return 401;
    }
  }
//Web verify
  public function web_verify(Request $request)
  {
    $data = $request->validate([
      'g-recaptcha-response' => 'required|captcha',
      'user' => 'required'
    ]);
    $user = User::where(['email'=>$data['user']])->get()->first();
    if (empty($user)){
      $user = User::where(['username'=>$data['user']])->get()->first();
      if(empty($user)){
        return Redirect::back()->withErrors(['user'=>['This user not registered. please try another email.']]);
      }
    }
    $email = $this->verify($user);
    if ($email == 200){
      $user->save();
      $notification = [
        'type' => 'success',
        'header' => 'Successfully sent.',
        'msg'  => 'We sent email to your email account. If you can\'t find, please see on junk box.'
      ];
      return view('frontend.subscribe', compact('notification'));
    }else{
      $notification = [
        'type'   => 'error',
        'header' => 'Not valid email.',
        'msg'    => 'Your email address is not valid.'
      ];
      return Redirect::back()->withErrors(['user'=>['This user email is not not correct or Server problem. please try with another email.']]);
    }
  }
//forget send
  public function forget_send(Request $request)
  {
    $validator = Validator::make($request->all(),[
      'user' => 'required',
    ]);
    if($validator->fails()){
      return response()->json([
        'error'=>$validator->errors(),
      ]);
    }else{
      $user = User::where(['username'=>$request->user])->get()->first();
      if (empty($user)){
        $user = User::where(['email'=>$request->user])->get()->first();
      }
      if(empty($user)){
        return response()->json([
          'code'  => 422,
          "error" => [
            'msg' => 'This user is not registered.'
          ]
        ]);
      }else{
        $forget = $this->forget($user);
        if($forget == 200){
          return response()->json([
            'code'     => 200,
            'success'  =>[
                 'msg' => 'We sent email. If you can\'t see email, please check on junk box.'
            ]
          ]);
        }else{
          return response()->json([
            'code' => 422,
            'error' => [
              'msg' => 'Not valid email. try again with other.'
            ]
          ]);
        }
      }
    }
  }
//forget email send
  public function forget(User $user)
  {
    try{
      $code = $this->create_verify_code();
      $user->verify_token = $code;
      $user->save();
      Mail::to($user->email)->send(new ForgetMail($user));
      return 200;
    }catch (Exception $e){
      dd($e);
      return 500;
    }
  }
  //Web forget
  public function web_forget(Request $request)
  {
    $data = $request->validate([
      'g-recaptcha-response' => 'required|captcha',
      'user' => 'required'
    ]);
    $user = User::where(['username'=>$data['user']])->get()->first();
    if (empty($user)){
      $user = User::where(['email'=>$data['user']])->get()->first();
    }
    if (empty($user)){
      return Redirect::back()->withErrors(['email'=>['This user not registered. please try another email.']]);
    }
    $email = $this->forget($user);
    if ($email == 200){
      $notification = [
        'type' => 'success',
        'header' => 'Successfully sent.',
        'msg'  => 'We sent email to your email account. If you can\'t find, please see on junk box.'
      ];
      return view('frontend.subscribe', compact('notification'));
    }else{
      return Redirect::back()->withErrors(['user'=>['This user email is not not correct or Server problem. please try with another email.']]);
    }
  }
}
