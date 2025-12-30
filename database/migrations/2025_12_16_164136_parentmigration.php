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
        Schema::create("parentauth",function(Blueprint $table){
              
            $table->id("parent_id");
            $table->string("name");
            $table->string("email")->unique();
            $table->bigInteger("number")->unique();
            $table->string("dob");
            $table->string("gender");
            $table->string("location");
            $table->text("address");
            $table->string("password");
            $table->string("confirm_password");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("parentauth");
    }
};
