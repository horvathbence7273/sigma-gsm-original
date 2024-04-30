<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
    public function phone_users():HasMany
    {
        return $this->hasMany(PhoneUser::class,"phone_id","id")->withTimestamps();
    }
}
