<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvitesTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('invites', function (Blueprint $table) {
      $table->id();
      $table->unsignedInteger('frime_id');
      $table->unsignedInteger('guest_id');
      $table->set('status', [0, 1, 2, 3, 4, 5])->default(0);
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   *
   * @return void
   */
  public function down()
  {
    Schema::dropIfExists('invites');
  }
}
