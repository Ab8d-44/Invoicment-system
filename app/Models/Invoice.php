<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;
    protected $dates = ['billed_date', 'paid_date', 'delivered_date'];
    protected $fillable = ['total_cost', 'paid', 'remaining', 'billed_date', 'paid_date', 'delivered_date', 'description', 'customer_id', 'driver_id', 'status'];
    public function customer() {
        return $this->belongsTo(Customer::class);
    }

    public function driver() {
        return $this->belongsTo(Driver::class);
    }
    public function getRemainingAttribute()
    {
        return max($this->total_cost - $this->paid, 0);
    }
    protected static function boot()
    {
        parent::boot();
    
        static::saved(function ($invoice) {
            $invoice->customer->updateDebt();
        });
        
        static::saving(function ($invoice) {
            $invoice->remaining = max($invoice->total_cost - $invoice->paid, 0);
        });
    
        static::deleted(function ($invoice) {
            $invoice->customer->updateDebt();
        });
    }    
}

