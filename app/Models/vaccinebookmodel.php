<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vaccinebookmodel extends Model
{
    use HasFactory;
    protected $table = "vaccinebook";
    protected $primaryKey = 'child_id';
    protected $fillable = ["hospital_id","name","hospital","vaccine","booking_date","notes"];
}
