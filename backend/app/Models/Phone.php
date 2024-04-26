<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Phone extends Model
{
    use HasFactory;

    protected $fillable = [
        "id",
        "name",
        "operatingSystem",
        "batteryCapacity",
        "RAM",
        "colorOptions",
        "price",
        "manufacturer"
    ];
    function  manufacturer() : BelongsTo {
        return $this->belongsTo(Manufacturer::class);
    }
}
