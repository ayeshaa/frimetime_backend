<?php

namespace App\Http\Controllers\Api\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Invite;
use App\Comment;

class ProfileController extends Controller
{
  public function get_profile()
  {
    $user = Auth::user();
    return response()->json([
      'code'   => 200,
      'success'=>[
          'msg' => 'Success'
      ],
      'data' => $user
    ]);
  }

  public function update(Request $request)
  {
    $user = Auth::user();
    if(!empty($request['username'])){
      $user->username = $request['username'];
    }
    if(!empty($request['firstname'])){
      $user->firstname = $request['firstname'];
    }
    if(!empty($request['lastname'])){
      $user->lastname = $request['lastname'];
    }
    if(!empty($request['description'])){
      $user->description = $request['description'];
    }
    if(!empty($request['country'])){
      $user->country = $request['country'];
    }
    if(!empty($request['city'])){
      $user->city = $request['city'];
    }
    if(!empty($request['birthday'])){
      $user->birthday = explode('T', $request['birthday'])[0];
    }
    if(!empty($request['image'])){

      $fileName = time().'.'.$request->image->extension();
      try{
        $filePath = '../../../htdocs/uploads/profile/';
        $request->image->move(public_path($filePath), $fileName);
        $file = 'uploads/profile/'. $fileName;
        $user->image = $file;
      }
      catch (Exception $e){
        return response()->json([
          'code' => 500,
          'error'=>[
            'msg' => 'Server error.'
          ]
        ]);
      }
    }
    try{
      $user->save();
      return response()->json([
        'code'   => 200,
        'success'=>[
          'msg'  => 'Success',
        ],
        'data' => $user,
      ]);
    }catch (QueryException $e){
      return response()->json([
        'code' => 500,
        'error'=>[
          'msg'  => 'Server error.',
        ]
      ]);
    }
  }

  public function delete(Request $request)
  {
    $user = Auth::user();
    //$user->status = '4';
    //$user->remove();
    try{
    $invites =  Invite::where([
            'guest_id' => $user->id,
        ])->get();

        foreach ($invites as $invite) {
        $invite->delete();
        }
       $comments =   Comment::where(['guest_id' => $user->id])->get();
       foreach ($comments as $comment) {
        $comment->delete();
        }
     $user->delete();
      return response()->json([
        'code' => 200,
        'success'=>[
          'msg' => 'Success',
        ]
      ]);
    }catch (QueryException $e){
      return response()->json([
        'code' => 500,
        'error'=>[
          'msg'  => 'Server error.',
        ]
      ]);
    }
  }
}
