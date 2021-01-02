<?php

namespace App\Http\Controllers\Api\Frime;

use App\FriendsList;
use App\Frime;
use App\Http\Controllers\Controller;
use App\Invite;
use App\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\In;

class FrimeController extends Controller
{
//create frime
  public function create(Request $request)
  {
    $validator = Validator::make($request->all(),[
      'title'       => 'required',
      'description' => 'required',
      'startTime'   => 'required',
      'startDate'   => 'required',
    ]);
    if ($validator->fails()){
      return response()->json([
        'code'  => 400,
        'error' => $validator->errors()
      ]);
    }

    $start_at = explode('T', $request['startDate'])[0]
      .' '.explode('.',explode('T', $request['startTime'])[1])[0];

    $user = Auth::user();
    try{
      Frime::create([
        'user_id'     => $user['id'],
        'title'       => $request['title'],
        'description' => $request['description'],
        'start_at'    => $start_at,
        'max'         => $request['max'],
      ]);
      $frime = Frime::where([
        'user_id'     => $user['id'],
        'title'       => $request['title'],
        'description' => $request['description'],
        'start_at'    => $start_at,
        'max'         => $request['max'],
      ])->orderBy('updated_at', 'desc')->get()->first();
      return response()->json([

        'code'    => 200,
        'success' => [
          'msg'     => 'Success'
        ],
        'data'    => $frime,
      ]);
    }catch (QueryException $e){
      return response()->json([
        'code'   =>500,
        'error'  => [
          'msg'   => $e
        ],
      ]);
    }
  }
//update frime
  public function update(Request $request)
  {
    if (empty($request->frime_id)){
      return response()->json([
        'code'  => 400,
        'error' => [
          'msg' => 'frime_id is required field.'
        ]
      ]);
    }

    $user = Auth::user();
    $user_id = $user['id'];

    $frime = Frime::where(['id' => $request['frime_id'],'user_id'=>$user_id])->get()->first();

    if (empty($frime)){
      return response()->json([
        'code'  => 422,
        'error' => [
          'msg' => 'request is wrong.'
        ],
      ]);
    }

    if(!empty($request->title)){
      $frime->title = $request->title;
    }
    if(!empty($request->description)){
      $frime->description = $request->description;
    }
    if(!empty($request->startDate && $request->startTime)){
      $start_at = explode('T', $request['startDate'])[0]
        .' '.explode('.',explode('T', $request['startTime'])[1])[0];
      $frime->start_at = $start_at;
    }
    if(!empty($request->max)){
      $frime->max = $request->max;
    }

    try{
      $frime->save();
      return response()->json([
        'code'    => 200,
        'success' => [
          'msg'   => 'Success'
        ],
        'data'    => $frime
      ]);
    }catch (QueryException $e){
      return response()->json([
        'code'  => 500,
        'error' => [
          'msg' => 'Server error.'
        ]
      ]);
    }
  }
//get frimes
  public function frimes(Request $request)
  {
    $user = Auth::user();
    $user_id = $user['id'];
    if(!empty($request['friend_id'])){
      $frimes = Frime::where(['user_id'=>$request['friend_id']])->orderBy('updated_at','desc')->get();
      return \response()->json([
        'code' => 200,
        'success' =>[
          'msg' => 'Success',
        ],
        'data' => $frimes
        ]);
    }
    if ($request['friends'] == 'true'){
      $friends = $this->get_friends_list($user_id);
      foreach($friends as $friend){
        $frimes = Frime::where(['user_id'=>$friend['id']])->orderBy('updated_at','desc')->get();
        $friend->frimes = $frimes;
      }

      return \response()->json([
        'code'   => 200,
        'success' => [
          'msg'  =>'Success'
        ],
        'data'   => $friends
      ]);
    }
    $frimes = Frime::where(['user_id'=>$user_id])->orderBy('updated_at', 'desc');
    if (!empty($request->keyword)){
      $frimes = $frimes->where('title','like','%'.$request->keyword.'%');
    }
    if (!empty($request->status)){
      $frimes = $frimes->where(['status' => $request->status]);
    }
    if (!empty($request->frime_id)){
      $frimes = $frimes->where(['id' => $request->frime_id]);
    }
    $frimes = $frimes->get();

    return response()->json([
      'code'    => 200,
      'success' => [
        'msg'   => 'Success'
      ],
      'data'    => $frimes
    ]);
  }
//invite friend to frime
  public function invite(Request $request)
  {
    $user = Auth::user();
    $user_id = $user['id'];
    $validator = Validator::make($request->all(),[
      'frime_id' => 'required',
      'friend_id'  => 'required',
    ]);
    if ($validator->fails()){
      return response()->json([
        "code"  => 400,
        "error" => $validator->errors()
      ]);
    }
    $frime = Frime::where(['id'=>$request->frime_id,'user_id'=>$user_id])->get()->first();
    $guest = User::where(['id'=>$request->friend_id])->get()->first();
    $friend = FriendsList::where(['user_1'=>$user_id,'user_2'=>$request->friend_id])
      ->orWhere(['user_2'=>$user_id,'user_1'=>$request->friend_id])->get()->first();
    $invites = Invite::where([
      'frime_id' => $request->frime_id,
    ])->get()->first();
    foreach($invites as $invite){
      if (!empty($invite)){
        return response()->json([
          'code'  => 422,
          'error' => [
            'msg' => 'This invite is already in here.'
          ]
        ]);
      }
    }
    if (empty($frime)){
      return response()->json([
        'code'  => 422,
        'error' => [
          'msg' => 'frime_id is wrong.'
        ]
      ]);
    }
    if ($request->friend_id == $user_id){
      return \response()->json([
        'code'  => 422,
        'error' => [
          'msg' => 'You can\'t invite you.'
        ]
      ]);
    }
    if (empty($guest))
    {
      return response()->json([
        'code'  => 422,
        'error' => [
          'msg' => 'friend_id is wrong.'
        ]
      ]);
    }
    if (empty($friend)){
      return response()->json([
        'code'  => 422,
        'error' => [
          'msg' => 'this friend_id is not correct.'
        ],
      ]);
    }

    try{
      Invite::create([
        'frime_id' => $request->frime_id,
        'guest_id' => $request->friend_id,
        'status'   => '1',
      ]);
      return response()->json([
        'code'    => 200,
        'success' => [
          'msg'   => 'Success'
        ],
      ]);
    }catch (QueryException $e){
      return response()->json([
        'code'    => 500,
        'error'   => [
          'error' => 'Server error.'
        ],
        'data'    => $e
      ]);
    }
  }
//invited guest block
  public function block(Request $request)
  {
    $user = Auth::user();
    $user_id = $user['id'];
    $validator = Validator::make($request->all(),[
      'frime_id' => 'required',
      'friend_id'  => 'required',
    ]);
    if ($validator->fails()){
      return response()->json([
        "code"  => 400,
        "error" => $validator->errors()
      ]);
    }
    $invite = Invite::where([
      'frime_id'  => $request->frime_id,
      'guest_id'  => $request->friend_id,
    ])->get()->first();

    $frime = Frime::where(['id'=>$request->frime_id])->get()->first();
    if ($frime->user_id != $user_id){
      return \response()->json([
        'code'  => 422,
        'error' => [
          'msg' => 'You are not allowed.'
        ],
      ]);
    }
    try{
      $invite->status = '2';
      $invite->save();
      return \response()->json([
        'code'    => 200,
        'success' => [
          'msg'   => 'Success.'
        ],
      ]);
    }catch (QueryException $e){
      return \response()->json([
        'code'   => 500,
        'error'  => [
          'msg'  => 'Server error.'
        ],
      ]);
    }
  }
//request enter to frime
  public function enter(Request $request)
  {
    $user     = Auth::user();
    $user_id  = $user['id'];
    $validator = Validator::make($request->all(),[
      'frime_id' => 'required'
    ]);
    if ($validator->fails()){
      return response()->json([
        "code"  => 400,
        "error" => $validator->errors()
      ]);
    }
    $frime_id = $request['frime_id'];
    $frime = Frime::where(['id'=>$frime_id])->get()->first();
    if ($frime->user_id == $user_id){
      return \response()->json([
        'code'  => 422,
        'error' => [
          'msg' => 'You are manager of this frime. frime manager can enter without request.'
        ]
      ]);
    }
    try{
      $invite = Invite::where([
        'frime_id'  => $request->frime_id,
        'guest_id'  => $user_id,
      ])->get()->first();

      if (!empty($invite)){
        return \response()->json([
          'code'  => 422,
          'error' => [
            'msg' => 'You requested already.'
          ]
        ]);
      }

      Invite::create([
        'guest_id'=> $user_id,
        'frime_id'=> $frime_id,
        'status'=> '0'
      ]);
      return \response()->json([
        'code'    => 200,
        'success' => [
          'msg'   => 'Success'
        ]
      ]);
    }catch (QueryException $e){
      return \response()->json([
        'code'   => 500,
        'error'  => [
          'msg'  => 'Server error.'
        ]
      ]);
    }
  }
//request accept
  public function accept(Request $request)
  {
    $user     = Auth::user();
    $user_id  = $user['id'];
    $frime_id = $request['frime_id'];
    $agree    = $request['agree'];
    $validator = Validator::make($request->all(),[
      'request_id' => 'required',
      'agree'      => 'required',
    ]);
    if ($validator->fails()){
      return response()->json([
        "code"  => 400,
        "error" => $validator->errors()
      ]);
    }
    $guest = Invite::where(['id'=>$$request->request_id])->get()->first();
    try{
      if($agree == 'yes'){
        $guest->status = 1;
      }elseif($agree == 'no'){
        $guest->status = 2;
      }
      $guest->save();
      return \response()->json([
        'code'    => 200,
        'success' => [
          'msg'   => 'Success'
        ]
      ]);
    }catch (Exception $e){
      return \response()->json([
        'code'    => 500,
        'error'   => [
          'msg'   => 'Server error.'
        ]
      ]);
    }
  }
//cancel frime
  public function cancel(Request $request)
  {
    $validator = Validator::make($request->all(),[
      'frime_id'       => 'required',
    ]);
    if ($validator->fails()){
      return response()->json([
        'code'  => 400,
        'error' => $validator->errors()
      ]);
    }
    $user = Auth::user();
    $user_id = $user['id'];
    $frime = Frime::where(['id'=>$request['frime_id']])->get()->first();
    if (empty($frime)){
      return \response()->json([
        'code'=>422,
        'error'=>'This frime_id is not correct.'
      ]);
    }else{
      if ($frime->user_id != $user_id){
        return \response()->json([
          'code'=> 422,
          'error'=> 'You are not allowed for deleting this frime.'
        ]);
      }else{
        try{
          $frime->delete();
          return \response()->json([
            'code'=>200,
            'success'=>[
              'msg' => 'Successfully deleted.'
            ]
          ]);
        } catch (QueryException $e){
          return \response()->json([
            'code'=> 500,
            'error'=> 'Server error.'
          ]);
        }

      }
    }
  }
//get Invite list
  public function get_invites(Request $request)
  {
    $user = Auth::user();
    $user_id = $user['id'];
    if (!empty($request['frime_id'])){
      $frime = Frime::where(['id' => $request['frime_id']])->get()->first();
      if (empty($frime)){
        return response()->json([
          'code' => 422,
          'error' => 'Frime Id is not correct. Maybe not created or deleted.',
        ]);
      }
      if ($frime->user_id = $user_id){
        $invites = Invite::where(['frime_id'=>$frime['id']])->orderBy('updated_at','desc')->get();
        $requests = Invite::where(['frime_id'=>$frime['id']])->orderBy('updated_at','desc')->get();
        return response()->json([
          'code' => 200,
          'success' => [
            'msg' => "Success"
          ],
          'data' => [
            'invites' => $invites,
            'requests' => $requests,
          ]
        ]);
      }else{
        return response()->json([
          'code' => 422,
          'error' => 'You can\'t manage this frime.',
        ]);
      }

    }

    $invites = Invite::where(['guest_id'=>$user_id])->orderBy('updated_at','desc')->get();
    $requests = Invite::where(['user_id'=>$user_id])->orderBy('updated_at','desc')->get();
    return response()->json([
      'code' => 200,
      'success' => [
        'msg' => "Success"
      ],
      'data' => [
        'invites' => $invites,
        'requests' => $requests,
      ]
    ]);
  }


//get friends list
  public function get_friends_list($user_id)
  {
    $friends  = FriendsList::where(['user_1'=>$user_id])->orWhere(['user_2'=>$user_id]);
    $friends = $friends->where('status',1)->get();
    $friend_list = [];
    foreach($friends as $friend){
      if ($friend->user_1 == $user_id){
        $friend = User::where(['id'=>$friend->user_2])->select('id','image','username')->get()->first();
        array_push($friend_list,$friend);
      }else{
        $friend = User::where(['id'=>$friend->user_1])->select('id','image','username')->get()->first();
        array_push($friend_list,$friend);
      }
    }
    return $friend_list;
  }
}
