<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParkingSlot extends Model
{
    // BU SATIRIN ÜSTÜNDE VEYA ALTINDA FAZLADAN '}' OLMADIĞINA EMİN OL
    protected $fillable = ['slot_number', 'floor', 'status'];

    public function records()
    {
        return $this->hasMany(ParkingRecord::class);
    }
} // En sondaki parantez burası olmalı