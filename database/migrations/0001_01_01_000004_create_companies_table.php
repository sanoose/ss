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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
           $table->string('name'); // manager name 
           $table->string('manager_name'); // manager name 
           $table->string('phone');  // هاتف الشركة     
           $table->string('email'); // ايميل التواصل   

            $table->unsignedBigInteger('city_id')->nullable() ;  // المدينة
            $table->foreign('city_id')->references('id')->on('cities') ->onDelete('cascade') ->onUpdate('cascade'); 

           $table->string('location'); //   مكان الشركة     
           $table->tinyInteger('is_active')->unsigned()->comment('1:    active   ,  2 :    not active   ')->default(1); 
           $table->string('company_logo')->nullable(); //   شعار الشركة     
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
