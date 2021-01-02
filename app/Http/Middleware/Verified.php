<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class Verified
{
  public function handle($request, Closure $next)
  {

    $user = Auth::user();

    if ($user['status'] == '1'){
      return $next($request);
    }elseif($user['status'] == '0'){
      return response()->json([
        'code'  => 405,
        'error' => [
          'msg' => 'not verified.'
        ],
      ]);
    }elseif($user['status'] == '5'){
      return response()->json([
        'code'  => 405,
        'error' => [
          'msg' => 'You were blocked.'
        ],
      ]);
    }else{
      return response()->json([
        'code'  => 405,
        'error' => [
          'msg' => 'You were not available.'
        ],
      ]);
    }

  }
}
