<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\User;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use GuzzleHttp\Client;

class AuthController extends Controller
{
  public function __construct()
  {
    $this->middleware('auth', ['except' => ['login', 'register', 'social_register', 'social_login' , 'refresh']]);
  }

/*===============================
          SOCIAL LOGIN
===============================*/
  public function social_login(Request $request)
  {
    // validate part
    $validator = Validator::make($request->all(),[
      'provider'      => 'required',
      'social_token'  => 'required',
      'user_id'       => 'required',
    ]);
    if ($validator->fails()){
      return response()->json([
        'code' => 400,
        'error' => $validator->errors()
      ]);
    }

    //login part
    if($request -> provider == 'google'){
      $credentials = ['google_id' => $request->user_id, 'google_token' => $request->social_token];
    }elseif($request -> provider == 'facebook'){
      $credentials = ['facebook_id' => $request->user_id, 'facebook_token' => $request->social_token];
    }else{
      return response()->json([
        'code'      => 422,
        'error'     => [
          'provider' => 'Not supported provider'
        ]
      ]);
    }
    $user = User::where($credentials)->get()->first();
    if($user == null){
      return response()->json([
        "code" => 401,
        'error' => 'Unauthorized'
      ]);
    }
    if (!$token = auth()->fromUser($user)){
      return response()->json([
        "code" => 401,
        'error' => 'Unauthorized'
      ]);
    }
    return $this->respondWithToken($token);

  }


/*===============================
            LOGIN
===============================*/
  public function login(Request $request)
  {

    $validator = Validator::make($request->all(), [
      'user' => 'required',
      'password' => 'required'
    ]);
    if ($validator->fails()) {
      return response()->json([
        "code" => 400,
        "error" => $validator->errors()
      ]);
    } else {
      $credentials = ['username' => $request->user, 'password' => $request->password];
  // return $token;
      if (!$token = auth()->attempt($credentials)) {
     //ss return "nana";//$token;
        $credentials = ['email' => $request->user, 'password' => $request->password];
        if (!$token = auth()->attempt($credentials)) {
          return response()->json([
            "code" => 401,
            'error' => 'Unauthorized'
          ]);
        }
      }
     
      $newtoken = $this->respondWithToken($token);
     $user = Auth::user();
       $user->CurrentToken=$token;
    $user->save();
    return $newtoken;
    }
  }


/*===============================
            LOG OUT
===============================*/
  public function logout()
  {
    Auth::guard('api')->logout();
    return response()->json([
      'code' => 200,
      'success' => [
        'msg' => 'Successfully logout.',
      ]
    ]);
  }


/*===============================
         SOCIAL REGISTER
===============================*/
  public function social_register(Request $request)
  {
//validate
    $validator = Validator::make($request->all(), [
      'email' => 'required|email|max:150',
      'username' => 'required',
      'provider' => 'required',
      'role' => 'required|string',
      'first_name' => 'required|string',
      'last_name' => 'required|string',
      'photo_url' => 'required|string',
      'user_id' => 'required',
      'social_token' => 'required|string'
    ]);
    if ($validator->fails()) {
      return response()->json([
        "code" => 400,
        "error" => $validator->errors()
      ]);
    } else {
//Register
      try {
        if ($request->provider == 'google') {
          User::create([
            'username'      => $request->username,
            'email'         => $request->email,
            'password'      => $request->social_token,
            'google_id'     => $request->user_id,
            'google_token'  => $request->social_token,
            'role'          => $request->role,
            'firstname'     => $request->first_name,
            'lastname'      => $request->last_name,
            'image'         => $request->photo_url,
            'status'        => '1'
          ]);
        } elseif ($request->provider == 'facebook') {
          User::create([
            'username'      => $request->username,
            'email'         => $request->email,
            'password'      => $request->social_token,
            'facebook_id'   => $request->user_id,
            'facebook_token' => $request->social_token,
            'role'          => $request->role,
            'firstname'     => $request->first_name,
            'lastname'      => $request->last_name,
            'image'         => $request->photo_url,
            'status'        => '1'
          ]);
        }else{
          return response()->json([
            'code' => 422,
            'error' => [
              'provider' => 'Not supported provider.'
            ]
          ]);
        }
        //Response
        $user = User::where(['email' => $request->email])->get()->first();
        if (!$token = auth()->fromUser($user)){
          return response()->json([
            "code" => 401,
            'error' => 'Unauthorized'
          ]);
        }
        return $this->respondWithToken($token);
      } catch (QueryException $e) {
        if($e->errorInfo[1] == 1062){
// Google
          if ($request->provider == 'google'){
            $credentials = ['google_id' => $request->user_id, 'google_token' => $request->social_token];
            $url = "https://www.googleapis.com/oauth2/v1/tokeninfo?access_token=".$credentials['google_token'];
            $client = new Client();
            try{
              $res = $client->request('GET',$url);
              if ($res->getStatusCode() == 200){
                $user = User::where(['email'=>$request['email']])->get()->first();
                $user->google_token = $request['social_token'];
                $user->google_id = $request['user_id'];
                $user->save();
              }else{
                return response()->json([
                  'code'  => 422,
                  'error' => [
                    'token' => 'Not valid token.'
                  ]
                ]);
              }
            }catch (RequestException $e){
              return response()->json([
                'code'  => 422,
                'error' => [
                  'token' => 'Not valid token.'
                ]
              ]);
            }
            if(!$token = auth()->fromUser($user)){
              return response()->json([
                "code"  => 401,
                'error' => 'Unauthorized'
              ]);
            }
            return $this->respondWithToken($token);
// FaceBook
          } elseif ($request->provider == 'facebook'){
            $credentials = ['facebook_id' => $request->user_id, 'facebook_token' => $request->social_token];
//            $client = new Client();
////            try{
////              $params = [
////                'client_id'     =>  $request->user_id,
////                'client_secret' =>  $request->social_token,
////                'grant_type'    =>  'client_credentials'
////              ];
////              $res = $client->request('GET', 'https://graph.facebook.com/oauth/access_token',$params);
////              dd($res);
////            }catch (RequestException $e){
////
////            }
            try{
              $user = User::where(['email' => $request->email])->get()->first();
              $user->facebook_token = $request['social_token'];
              $user->facebook_id = $request['user_id'];
              $user->save();

            } catch (QueryException $e){
              return response()->json([
                'code'  => 422,
                'error' => [
                  'token' => 'Not valid token. or Server error'
                ]
              ]);
            }
            if(!$token = auth()->fromUser($user)){
              return response()->json([
                "code"  => 401,
                'error' => 'Unauthorized'
              ]);
            }
            return $this->respondWithToken($token);
          }
//error
        }else{
          return response()->json([
            'code' => 500,
            'error' => [
              'msg' => 'Server error.'
            ]
          ]);
        }
      }
    }
  }


/*===============================
            REGISTER
===============================*/
  public function register(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'username' => 'required|unique:users|max:150',
      'email' => 'required|email|max:150',
      'country' => 'required|string',
      'password' => 'required|min:8',
      'role' => 'required|string'
    ]);

    if ($validator->fails()) {
      return response()->json([
        "code" => 400,
        "error" => $validator->errors()
      ]);
    } else {
      try {
        $result = User::create([
          'username' => $request->username,
          'email' => $request->email,
          'password' => $request->password,
          'role' => $request->role,
          'description' => $request->status,
          'firstname' => $request->firstname,
          'lastname' => $request->lastname,
          'country' => $request->country,
          'city' => $request->city,
          'birthday' => $request->birthday,
        ]);

        $user = User::where(['email' => $request->email])->get()->first();

        $valid_email = new VerifyController;
        $verify = $valid_email->verify($user);
        if ($verify == 200) {
          return response()->json([
            'code' => 200,
            'email_result' => 1,
            'success' => [
              'msg' => 'Successfully registered. We sent verify email. If you can\'t find email, please check junk mail box.',
            ]
          ]);
        } else {
          return response()->json([
            'code' => 200,
            'email_result' => 0,
            'success' => [
              'msg' => 'Successfully registered, please verify your account.'
            ]
          ]);
        }
      } catch (QueryException $e) {
        if ($e->errorInfo[1] == 1062) {
          return response()->json([
            'code' => 422,
            'error' => [
              'msg' => 'This user already registered.'
            ]
          ]);
        } else if ($e->errorInfo[1] == 1265) {
          return response()->json([
            'code' => 422,
            'error' => [
              'msg' => 'Role have to be one in male, female, other, company'
            ]
          ]);
        } else {
          return response()->json([
            'code' => 500,
            'error' => [
              'msg' => $e->errorInfo,
            ]
          ]);
        }
      }
    }
  }


/*===============================
           RESPONSE TOKEN
===============================*/
  public function respondWithToken($token)
  {
    $user = auth()->user();
    return response()->json([
      'code' => 200,
      'token' => $token,
      'expire' => auth()->factory()->getTTL() * 60,
      'data' => $user
    ]);
  }




/*===============================
          RESET PASSWORD
===============================*/
  public function reset(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'password' => 'required|confirmed|min:8'
    ]);
    if ($validator->fails()) {
      return response()->json([
        'code' => 400,
        'error' => $validator->errors()
      ]);
    }
    $user = Auth::user();
    try {
      $user->password = $request['password'];
      $user->save();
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
          'msg' => 'Server error.'
        ]
      ]);
    }

  }


/*===============================
          REFRESH TOKEN
===============================*/
  public function refresh(Request $request)
  {
   try {
      $token= $request->token;
      $currentUser = User::where(['CurrentToken' => $token])->get()->first();
      if($currentUser!=null)
      {
          if($currentUser->CurrentToken == $token)
          {
          
           $credentials = ['username' => $currentUser->username, 'password' => $currentUser->password];
          if (!$rtoken = auth()->attempt($credentials)) {
            $credentials = ['email' => $currentUser->email, 'password' => $currentUser->password];
           // if (!$rtoken = auth()->attempt($credentials)) {
           // return $rtoken;
             // return response()->json([
              //  "code" => 401,
              //  'error' => 'Unauthorized'
              //]);
            //}
          }
          $refreshToken= $this->respondWithToken(Auth::guard('api')->refresh());
          $retrieverefreshToken = json_decode(json_encode($refreshToken),TRUE);
          $freshTokken=$retrieverefreshToken['original'];
          $currentUser->CurrentToken=$freshTokken['token'];
          $currentUser->save();
          
          return $refreshToken;
          }
            return response()->json([
                'code' => 400,
                'error' => [
                  'msg' => 'Old Token is incorrect'
                ]
              ]);
           }
           else {
	return response()->json([
                'code' => 400,
                'error' => [
                  'msg' => 'No User found with this token'
                ]
              ]);
}

    }
 catch (QueryException $e) {
      return response()->json([
        'code' => 500,
        'error' => [
          'msg' => 'Server error.'
        ]
      ]);
    }
}
}
