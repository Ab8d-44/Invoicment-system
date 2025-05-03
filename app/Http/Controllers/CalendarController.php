<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Invoice;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $currentDate = Carbon::now();
        $year = $request->input('year', $currentDate->year);
        $month = $request->input('month', $currentDate->month);
        
        $days = range(1, Carbon::create($year, $month)->daysInMonth);
        
        $invoicesByDay = [];
        foreach ($days as $day) {
            $invoicesByDay[$day] = Invoice::whereDate('created_at', "$year-$month-$day")->count();
        }

        return view('calendar', compact('year', 'month', 'days', 'invoicesByDay'));
    }
}
