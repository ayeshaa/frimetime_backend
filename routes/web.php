<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('frontend.subscribe');
});
//subscribe
Route::get('/index','Front\IndexController@index');
Route::post('/subscribe','Front\SubscribeController@subscribe')->name('subscribe');
//auth
Auth::routes();
//index
Route::get('/home', 'HomeController@index')->name('home');
//verify
Route::get('/verify/{token}','Auth\VerifyController@view')->name('verify');
Route::post('/web_verify','Api\Auth\VerifyController@web_verify')->name('web_verify');
Route::get('/verify_send','Auth\VerifyController@send');
Route::post('/check', 'Auth\VerifyController@check')->name('verify_check');

Route::get('/forget/{token}','Auth\ForgetController@view')->name('forget');
Route::post('/web_forget','Api\Auth\VerifyController@web_forget')->name('web_forget');
Route::get('/forget_send','Auth\ForgetController@send');
Route::post('/forget_check', 'Auth\ForgetController@check')->name('forget_check');