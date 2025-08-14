<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Waybill extends Model
{
    use HasFactory;

    protected $fillable = [
        'waybill_no',
        'customer_id',
        'service_type',
        'date',
        'shipper_name',
        'shipper_address',
        'shipper_postcode',
        'shipper_attention',
        'shipper_tel',
        'receiver_name',
        'receiver_address',
        'receiver_postcode',
        'receiver_attention',
        'receiver_tel',
        'order_content',
        'order_category',
        'order_size',
        'order_total_weight',
        'remarks',
        'status',             // <-
        'no',                 // if you store the running number
    ];

    // Make JSON column behave as array in PHP
    protected $casts = [
        'service_type' => 'array',
        'date' => 'date:Y-m-d',
    ];

    // Optional: normalize whatever comes in to always be an array of strings
    public function setServiceTypeAttribute($value)
    {
        if (is_null($value)) {
            $this->attributes['service_type'] = json_encode([]);
            return;
        }
        if (is_string($value)) {

            $value = array_map('trim', explode(',', $value));
        }
        $this->attributes['service_type'] = json_encode(array_values($value));
    }

        public function statusName()
    {
        return $this->belongsTo(Status::class, 'status');
    }
}
