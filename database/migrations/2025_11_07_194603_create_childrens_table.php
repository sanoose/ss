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
        Schema::create('childrens', function (Blueprint $table) {
                   $table->id();
            $table->unsignedBigInteger('booking_detail_id')->nullable() ;
            $table->foreign('booking_detail_id')->references('id')->on('booking_details') ->onDelete('cascade') ->onUpdate('cascade'); 
            $table->string('child_name')  ;    // السعر الاجمالي لهذا التفصيل من العرض قد نحتاجه  
            $table->string('child_passport_img')  ;    // صورة جواز السفر للبالغ 
            $table->string('child_age')  ;    // عمر الشخص البالغ
 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('childrens');
    }
};
