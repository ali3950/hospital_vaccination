<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class childmodel extends Model
{
    use HasFactory;

   protected  $table = "addchild";
   protected  $primaryKey="child_id";
   protected $fillable = ["parent_name"."name","dob","gender","bloodgroup","notes"];
   public function parent(){
    return $this->belongsTo(parentmodel::class, "parent_id", "parent_id");
}

}
