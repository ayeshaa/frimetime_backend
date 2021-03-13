<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Auth
Route::post('/register',      'Api\Auth\AuthController@register');
Route::post('/register/social', 'Api\Auth\AuthController@social_register');
Route::post('/login',         'Api\Auth\AuthController@login');
Route::post('/login/social',         'Api\Auth\AuthController@social_login');
Route::post('/logout',        'Api\Auth\AuthController@logout');
Route::post('/verify',        'Api\Auth\VerifyController@send');
Route::post('/forget',        'Api\Auth\VerifyController@forget_send');
Route::post('/reset',         'Api\Auth\AuthController@reset')->middleware(  'auth:api');
Route::post('/refresh',       'Api\Auth\AuthController@refresh');
//Route::post('/refresh',       'Api\Auth\AuthController@refresh')->middleware('auth:api');

Route::middleware(['auth:api', 'verify'])->group(function (){
//Profile
Route::post('profile',        'Api\Profile\ProfileController@get_profile');
Route::post('update_profile', 'Api\Profile\ProfileController@update');
Route::post('delete_profile', 'Api\Profile\ProfileController@delete');
//Friend
Route::post('users',          'Api\Friend\FriendController@all_users');
Route::post('friend/invite',  'Api\Friend\FriendController@invite');
Route::post('friend/invite_accept','Api\Friend\FriendController@accept_invite');
Route::post('friends',        'Api\Friend\FriendController@get_friends');
Route::post('friend/block',   'Api\Friend\FriendController@block');
Route::post('friend/unblock', 'Api\Friend\FriendController@unblock');
Route::post('friend/delete', 'Api\Friend\FriendController@delete');
Route::post('friend/profile', 'Api\Friend\FriendController@get_friend_profile');
//Frime
Route::post('frime/create',   'Api\Frime\FrimeController@create');
Route::post('frime/update',   'Api\Frime\FrimeController@update');
Route::post('frime/delete',   'Api\Frime\FrimeController@delete');
Route::post('frimes',         'Api\Frime\FrimeController@frimes');
Route::post('frime/invites',         'Api\Frime\FrimeController@get_invites');
Route::post('frime/invite',   'Api\Frime\FrimeController@invite');
Route::post('frime/block',    'Api\Frime\FrimeController@block');
Route::post('frime/enter',    'Api\Frime\FrimeController@enter');
Route::post('frime/accept',    'Api\Frime\FrimeController@accept');
Route::post('frime/cancel',    'Api\Frime\FrimeController@cancel');
Route::post('frime/leave',    'Api\Frime\FrimeController@leave');

//comment
Route::post('comment/create', 'Api\Comment\CommentController@create');
Route::post('comments',       'Api\Comment\CommentController@comments');
Route::post('comment/like',   'Api\Comment\CommentController@like');
Route::post('comment/reply',  'Api\Comment\CommentController@reply');
Route::post('comment/delete', 'Api\Comment\CommentController@delete');

//Push
    Route::post('push/register','Api\Push\PushController@deviceRegister');
    Route::post('push/test','Api\Push\PushController@testPush');
    Route::post('push/notifications','Api\Push\PushController@get_notifications');
      Route::post('push/unreadnotifications','Api\Push\PushController@get_unread_notifications');
    Route::post('push/deletenotifications','Api\Push\PushController@delete_notifications');
    Route::post('push/deleteallnotifications','Api\Push\PushController@delete_all_notifications');
});


//test api
Route::get('/test', function(){
  return response()->json([
    'msg' => 'test api',
  ]);
});
//token error report
Route::get('/token_error',function (){
  return response()->json([
    'msg' => 'This token is not correct.',
  ],402);
})->name('token_error');
