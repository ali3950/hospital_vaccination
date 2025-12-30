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
        Schema::Create("addchild",function(Blueprint $table){
                
            $table->id("child_id");
            $table->unsignedBigInteger("parent_id");
            $table->string("parent_name");
            $table->string("name");
            $table->string("dob");
            $table->string("gender");
            $table->string("status")->default("pending");
            $table->string("bloodgroup");
            $table->text("notes");
            $table->timestamps();
            
            $table->foreign("parent_id")->references("parent_id")->on("parentauth")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("addchild");
    }
};
