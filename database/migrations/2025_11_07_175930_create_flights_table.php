<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('flights', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('company_id')->nullable() ;
            $table->foreign('company_id')->references('id')->on('companies') ->onDelete('cascade') ->onUpdate('cascade'); 

           $table->dateTime('depart_at');    

            $table->string('from_airport') ;
            $table->string('to_airport');
            $table->string('phone');
     
            $table->unsignedBigInteger('user_id')->nullable() ;
            $table->foreign('user_id')->references('id')->on('users') ->onDelete('cascade') ->onUpdate('cascade'); 

             $table->tinyInteger('is_active')->unsigned()->comment('1:  active   ,  2 : not  active   ')->default(2); 
 

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};
