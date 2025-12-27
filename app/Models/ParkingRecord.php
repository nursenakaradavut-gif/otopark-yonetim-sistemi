<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id', 
        'parking_slot_id', 
        'entry_time', 
        'exit_time', 
        'total_price', 
        'status'
    ];

    // ÖNEMLİ: Araç bilgilerine ulaşmak için bu ilişkiyi ekliyoruz
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    // Slot bilgilerine ulaşmak için
    public function slot() 
    {
        return $this->belongsTo(ParkingSlot::class, 'parking_slot_id');
    }
}