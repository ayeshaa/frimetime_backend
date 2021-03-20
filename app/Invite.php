<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Invite extends Model
{
  protected $guarded = ['id'];
   protected $fillable = ['id', 'status'];
}
