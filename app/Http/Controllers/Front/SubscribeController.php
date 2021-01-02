<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use App\Subscribe;
use Illuminate\Support\Facades\Redirect;

class SubscribeController extends Controller
{
  public function subscribe(Request $request)
  {
    $data = $request->validate([
      'email' => 'required|email|unique:subscribes'
    ]);
    try{
      Subscribe::create([
        'email' => $data['email']
      ]);
      session()->flash('msg','Successfully subscribed.');
      return Redirect::back();
    }catch (QueryException $e){
      return Redirect::back()->withErrors(['email'=>['Server error.']]);
    }
  }
}
