<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class bookedvaccine extends Model
{
    use HasFactory;

    protected $table = "bookedvaccines";
    protected $primarykey = "id";
    protected $fillable = [
        "parent_id",
       /*  "child_id",
        "vaccine_id", */
        "hospital_id",
        "parent","name","child","vaccine","booking_date","notes",
        "status"
    ];
}
