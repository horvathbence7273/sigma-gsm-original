<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceUser extends Model
{
    use HasFactory;
    protected $fillable = [
        "id",
        "user_id",
        "service_id",
        "phone_name"
    ];
    public function users():HasMany
    {
        return $this->hasMany(User::class);
    }
    public function services():HasMany
    {
        return $this->hasMany(Service::class);
    }
}
