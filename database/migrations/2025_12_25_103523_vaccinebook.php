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
            Schema::create("vaccinebook",function(Blueprint $table){
              
                $table->id("child_id");
                $table->unsignedBigInteger("hospital_id");
                $table->string("name");
                $table->string("hospital");
                $table->string("vaccine");
                $table->string("booking_date");
                $table->string("notes")->nullable();
                $table->string("status")->default("pending");   
                $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("vaccinebook");
    }
};
