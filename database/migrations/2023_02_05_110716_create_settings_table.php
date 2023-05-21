<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->integer('paginateTotal');
                $table->string('login_image');
                $table->string('app_logo');
                $table->string('info_email');
                $table->string('mobile');
                $table->string('facebook');
                $table->string('twitter');
                $table->string('instagram');
                $table->string('country');
                $table->text('address');
                $table->string('slider_1');
                $table->string('slider2');
                $table->text('description_product');
                $table->timestamps();
                $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('settings');
    }
}
