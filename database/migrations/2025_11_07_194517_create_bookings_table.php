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
        Schema::create('bookings', function (Blueprint $table) {
                        //  جدول للبيانات الثابتة التي تضاف لمرة واحدة
            $table->id();
            $table->unsignedBigInteger('flight_id')->nullable() ; // رقم الرحلة
            $table->foreign('flight_id')->references('id')->on('flights') ->onDelete('cascade') ->onUpdate('cascade'); 

            $table->string('contact_name') ;  //  اسم الزبون للتواصل
            $table->string('contact_phone') ;  //  هاتف  الزبون للتواصل

            $table->tinyInteger('status')->unsigned()->comment('1:  pinding    ,  2 : accepted , 3 : canceled')->default(1);  
            $table->double('total_price');   // السعر الاجمالي للعرض مع جميع الاضافات

            $table->unsignedBigInteger('company_id')->nullable() ;
            $table->foreign('company_id')->references('id')->on('companies') ->onDelete('cascade') ->onUpdate('cascade'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
