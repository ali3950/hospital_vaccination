<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vaccinemodel extends Model
{
    use HasFactory;
    protected $table = "vaccine";
    protected $primaryKey = 'vaccine_id';
    protected $fillable = ["name","desc","status"];
    public function hospital() {
    return $this->belongsTo(hospitalmodel::class);
}
}
