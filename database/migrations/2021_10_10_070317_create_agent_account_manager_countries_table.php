<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgentAccountManagerCountriesTable extends Migration{

    public function up(){

        Schema::create('agent_account_manager_countries', function (Blueprint $table) {
            $table->id();
            $table->integer('account_manager_id')->unsigned()->comment(
                "Belongs to agent_account_managers table"
            );
            $table->integer('country_id')->unsigned();
            $table->timestamps();
        });

    }

    public function down(){
        
        Schema::dropIfExists('agent_account_manager_countries');

    }
}
