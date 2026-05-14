<?php

namespace App\Models;

use App\Traits\UUID;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Doctor extends Authenticatable implements HasMedia
{
    use HasFactory, SoftDeletes, HasApiTokens, InteractsWithMedia, UUID;

    protected $fillable = ['name', 'city', 'email', 'password', 'major_id'];
    protected $hidden = ['password', 'remember_token'];

    function major()
    {
        return $this->belongsTo(Major::class);
    }

    function rates()
    {
        return $this->hasMany(Rate::class);
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this
            ->addMediaCollection('doctor_images');
    }
}
