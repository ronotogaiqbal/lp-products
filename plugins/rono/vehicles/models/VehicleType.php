<?php namespace Rono\Vehicles\Models;
use Illuminate\Support\Facades\Cache;
use Model;
class VehicleType extends Model
{
    use \October\Rain\Database\Traits\Validation;

    public $table = 'rono_vehicles_type';

    public $rules = [
    ];
    public $belongsTo=[
        'vehicles' => [Vehicles::class, 'key' => 'vehicles_id']
    ];

    public static function boot()
    {
        parent::boot();
        static::saved(function () {
            Cache::forget('vehicle_types_all');
            Cache::forget('vehicles_all');
        });
        static::deleted(function () {
            Cache::forget('vehicle_types_all');
            Cache::forget('vehicles_all');
        });
    }
}
