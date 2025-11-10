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
        Schema::create('offer_details', function (Blueprint $table) {
          $table->id();

           $table->unsignedBigInteger('offer_id')->nullable() ;
            $table->foreign('offer_id')->references('id')->on('offers') ->onDelete('cascade') ->onUpdate('cascade'); 
           $table->unsignedBigInteger('hotel_id')->nullable() ;
            $table->foreign('hotel_id')->references('id')->on('hotels') ->onDelete('cascade') ->onUpdate('cascade'); 

            $table->tinyInteger('city')->unsigned()->comment('1:  mecca    ,  2 : medena       ')->default(2);  

            $table->tinyInteger('duration_days_number')->unsigned()->comment('عدد الأيام  ')->default(14);  
             $table->string('duration_days_details') ;  //   تفاصيل مدة الاقامة مثلا11 مكة 3 مدينة الخ
            $table->tinyInteger('room_type')->unsigned()->comment(' 1 = single,  2 = double, 3 =  triple  ')->default(1);   //       نوع الغرفة لهذا العرض 
         
             $table->double('price')->nullable() ;  //  اجمالي السعر للبالغين للشخص   الواحد بدون  اطفال 
             $table->string('offer_details') ;  //   وصف للعرض 
 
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
        Schema::dropIfExists('offer_details');
    }
};
