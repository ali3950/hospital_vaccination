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
        Schema::create("vaccine",function(Blueprint $table){
                  
            $table->id("vaccine_id");
                $table->unsignedBigInteger('hospital_id'); 
            $table->string("name");
            $table->string("desc");
            $table->string("status");
            $table->timestamps();
            $table->foreign("hospital_id")->references("hospital_id")->on("hospitalauth")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("vaccine");
    }
};
