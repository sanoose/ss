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
        Schema::create('hotels', function (Blueprint $table) {
          $table->id();

           $table->unsignedBigInteger('company_id')->nullable() ;
            $table->foreign('company_id')->references('id')->on('companies') ->onDelete('cascade') ->onUpdate('cascade'); 
            $table->string('name') ;
      
              $table->tinyInteger('city')->unsigned()->comment('1:  mecca    ,  2 : medena       ')->default(2); 
              $table->tinyInteger('stars') ; 
      $table->string('distance_meters') ;  // المسافة بالمتر ويمكن ان تكتب  حتى وحدة اخرى خياري 

            $table->string('nearest_landmark')  ; // اقرب معلم مثلا  جبل احد او ما شابه 
            $table->text('map_url')  ; // رابط الخريطة 

             $table->unsignedBigInteger('user_id')->nullable() ; 
            $table->foreign('user_id')->references('id')->on('users') ->onDelete('cascade') ->onUpdate('cascade'); 
 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hotels');
    }
};
