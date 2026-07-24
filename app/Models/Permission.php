<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Override;

class Permission extends Model
{
    use HasFactory,SoftDeletes;

    #[Override]
    protected static function boot()
    {
        parent::boot();

        static::created(function($permisison){
            \Log::info('Permission created event firing', ['id' => $permisison->id]);
            Role::whereName('admin')->first()->permissions()->attach([$permisison->id]);
        });
    }

    public function roles(){
        return $this->belongsToMany(Role::class);
    }
}
