<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgentAccountManagersTable extends Migration{

    public function up(){

        Schema::create('agent_account_managers', function (Blueprint $table) {
            $table->id();
            $table->integer('uni_id')->unsigned();
            $table->integer('user_id')->unsigned()->nullable();
            $table->string('given_name');
            $table->string('family_name')->nullable();
            $table->string('designation')->nullable();
            $table->string('email')->unique();
            $table->integer('region_id')->unsigned()->nullable();
            $table->boolean('active')->nullable()->default(1);
            $table->integer('status')->unsigned()->nullable();
            $table->integer('added_by')->unsigned()->nullable();
            $table->integer('updated_by')->unsigned()->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

    }

    public function down(){

        Schema::dropIfExists('agent_account_managers');

    }
}
