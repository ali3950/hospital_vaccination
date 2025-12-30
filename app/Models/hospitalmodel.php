<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class hospitalmodel extends Model
{
    use HasFactory;
    protected $table="hospitalauth";
    protected $primaryKey="hospital_id";
    protected $fillable=["name","email","number","status","city","address","password","confirm_password"];
    public function vaccines() {
    return $this->hasMany(vaccinemodel::class);
}

}
