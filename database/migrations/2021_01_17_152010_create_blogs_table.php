<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBlogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->integer('cat_id')->unsigned();
            $table->string('bolg_name', 191)->nullable();
            $table->dateTime('blog_date')->nullable();
            $table->text('blog_desc')->nullable();
            $table->string('blog_img', 100)->nullable();
            $table->boolean('featured_post')->default(false);
            $table->boolean('trending_post')->default(false);
            $table->integer('comment_no')->nullable();
            $table->boolean('status')->default(false);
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
        Schema::dropIfExists('blogs');
    }
}
