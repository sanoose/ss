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
        Schema::create('booking_details', function (Blueprint $table) {
            // تفاصيل الحجز  البيانات التي تتكرر 
            $table->id();
            $table->unsignedBigInteger('booking_id')->nullable() ; // رقم الحجز
            $table->foreign('booking_id')->references('id')->on('bookings') ->onDelete('cascade') ->onUpdate('cascade'); 
            $table->unsignedBigInteger('offer_id')->nullable() ; // رقم العرض
            $table->foreign('offer_id')->references('id')->on('offers') ->onDelete('cascade') ->onUpdate('cascade');  
            $table->double('booking_detail_price')->nullable() ;   // السعر الاجمالي لهذا التفصيل من العرض قد نحتاجه  
            $table->unsignedBigInteger('offer_detail_id_mekka')->nullable() ; // رقم تفاصيل عرض مكة
            $table->foreign('offer_detail_id_mekka')->references('id')->on('offer_details') ->onDelete('cascade') ->onUpdate('cascade'); 
            $table->unsignedBigInteger('offer_detail_id_medina')->nullable() ; // رقم تفاصيل عرض  المدينة 
            $table->foreign('offer_detail_id_medina')->references('id')->on('offer_details') ->onDelete('cascade') ->onUpdate('cascade'); 
           $table->tinyInteger('children_number')->nullable();   // عدد الأطفال لهذا التفصيل من الحجز
           $table->tinyInteger('adolt_number')->nullable();   // عدد البالغين لهذا التفصيل من الحجز
  
      
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_details');
    }
};
