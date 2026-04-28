<?php namespace Rono\Vehicles\Models;
use Illuminate\Support\Facades\Cache;
use Model;
class Vehicles extends Model
{
    use \October\Rain\Database\Traits\Validation;
    public $table = 'rono_vehicles_';
    public $rules = [
    ];
    public $hasMany=[
        'types'=>VehicleType::class
    ];

    public static function boot()
    {
        parent::boot();
        static::saved(function () {
            Cache::forget('vehicles_all');
        });
        static::deleted(function () {
            Cache::forget('vehicles_all');
        });
    }
}
