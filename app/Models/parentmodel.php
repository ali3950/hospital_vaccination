<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class parentmodel extends Model
{
    use HasFactory;
    protected $table="parentauth";
    protected $primaryKey = 'parent_id';
    protected $fillable =["name","email","number","dob","gender","location","address","password","confirm_password"];
    public function children(){
    return $this->hasMany(childmodel::class, "parent_id", "parent_id");
}

}
