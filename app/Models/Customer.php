<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Customer extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'email', 'phone', 'address', 'debt']; // NEW: debt
    protected $with = ['invoices'];

    public function invoices() {
        return $this->hasMany(Invoice::class);
    }

    public function getDebtAttribute()
    {
        $debt = $this->invoices()
            ->where('status', '!=', 'canceled')
            ->sum(DB::raw('total_cost - paid'));
        return max($debt, 0);
    }
    public function updateDebt()
    {
        $this->debt = $this->invoices->sum('remaining');
        $this->save();
    }


}

