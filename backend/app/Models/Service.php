<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        "id",
        "name",
        "description",
        "price",
        "estimated_time"
    ];
    public function service_users():HasMany
    {
        return $this->hasMany(ServiceUser::class,"service_id","id")->withTimestamps();
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
