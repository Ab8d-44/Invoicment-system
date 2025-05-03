<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'email', 'phone', 'vehicle_number', 'salary']; // NEW: salary

    public function invoices() {
        return $this->hasMany(Invoice::class);
    }
}

