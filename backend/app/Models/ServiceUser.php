<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ServiceUser extends Model
{
    use HasFactory;
    protected $fillable = [
        "id",
        "user_id",
        "service_id",
        "phone_name"
    ];
    public function user():BelongsTo
    {
        return $this->belongsTo(User::class,"user_id","id");
    }
    public function service():BelongsTo
    {
        return $this->belongsTo(Service::class,"service_id","id");
    }
}
