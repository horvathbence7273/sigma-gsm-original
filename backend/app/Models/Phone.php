<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Phone extends Model
{
    use HasFactory;

    protected $fillable = [
        "id",
        "name",
        "manufacturer",
        "operatingSystem",
        "batteryCapacity",
        "RAM",
        "colorOptions",
        "price"
    ];
    //will need connection to a new table
    //example:
    //
    //function  manufacturer() : BelongsTo {
    //    return $this->belongsTo(Manufacturer::class);
    //}
}
