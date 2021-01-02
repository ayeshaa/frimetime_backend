<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
  use Notifiable;

  /**
   * The attributes that are mass assignable.
   *
   * @var array
   */
  protected $fillable = [
    'username',
    'email',
    'password',
    'role',
    'country',
    'city',
    'description',
    'birthday',
    'google_id',
    'google_token',
    'facebook_id',
    'facebook_token',
    'firstname',
    'lastname',
    'image',
    'status'
  ];

  /**
   * The attributes that should be hidden for arrays.
   *
   * @var array
   */
    protected $hidden = [
        'password', 'remember_token', 'verify_token',  'email_verified_at','google_token','facebook_token','google_id','facebook_id','deviceKey'
    ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
    'email_verified_at' => 'datetime',
  ];

  public function getJWTIdentifier()
  {
    return $this->getKey();
  }

  public function getJWTCustomClaims()
  {
    return [];
  }

  public function setPasswordAttribute($password)
  {
    if ( !empty($password) ) {
      $this->attributes['password'] = bcrypt($password);
    }
  }
}
