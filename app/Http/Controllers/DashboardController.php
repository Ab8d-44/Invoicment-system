<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Driver;
use App\Models\Invoice;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCustomers = Customer::count();
        $totalDrivers = Driver::count();
        $totalSales = Invoice::sum('paid');
        $totalUnpaid = Invoice::sum('remaining');
        $unpaidCustomers = Customer::where('debt', '>', 0)->count();
        $pendingInvoices = Invoice::where('status', 'paid partly')->count();
        $completedInvoices = Invoice::where('status', 'paid')->count();
    
        return view('dashboard', compact(
            'totalCustomers', 'totalDrivers', 'totalSales',
            'unpaidCustomers', 'totalUnpaid', 'pendingInvoices', 'completedInvoices'
        ));
    }}
