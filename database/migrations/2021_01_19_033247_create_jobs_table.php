<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id')->unsigned()->nullable();
            $table->integer('employment_type_id')->unsigned()->nullable();
            $table->integer('contract_type_id')->unsigned()->nullable();
            $table->string('job_title', 191)->nullable();
            $table->string('logo', 191)->nullable();
            $table->string('location', 191)->nullable();
            $table->integer('hire_no')->nullable();
            $table->text('job_description')->nullable();
            $table->boolean('remote_job')->nullable()->default(false);
            $table->string('experience', 191)->nullable();
            $table->integer('salary_range')->nullable();
            $table->integer('start_salary')->nullable();
            $table->integer('end_salary')->nullable();
            $table->string('covid_precution', 191)->nullable();
            $table->string('company_name', 191)->nullable();
            $table->string('company_info', 191)->nullable();
            $table->string('company_size', 191)->nullable();
            $table->text('hear_about_us')->nullable();
            $table->text('keyword_name')->nullable();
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
        Schema::dropIfExists('jobs');
    }
}
