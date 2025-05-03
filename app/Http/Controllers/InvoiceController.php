<?php
namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Customer;
use Illuminate\Support\Carbon;
use App\Models\Driver;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::query();

        if ($request->has('date')) {
            $query->whereDate('created_at', $request->input('date'));
        }

        $invoices = $query->orderBy('created_at', 'desc')->get();

        return view('invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
{
    return view('invoices.show', compact('invoice'));
}


    public function create()
    {
        $customers = Customer::all();
        $drivers = Driver::all();
        return view('invoices.create', compact('customers', 'drivers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'total_cost' => 'required|numeric|min:0',
            'paid' => 'nullable|numeric|min:0|max:' . $request->total_cost,
            'description' => 'nullable|string',
            'customer_id' => 'required|exists:customers,id',
            'driver_id' => 'nullable|exists:drivers,id',
            'status' => 'required|in:paid,paid partly,canceled,pending',
        ]);

        Invoice::create([
            'total_cost' => $request->total_cost,
            'paid' => $request->paid ?? 0,
            'billed_date' => now(),
            'paid_date' => $request->paid_date,
            'delivered_date' => $request->delivered_date,
            'description' => $request->description,
            'customer_id' => $request->customer_id,
            'driver_id' => $request->driver_id,
            'status' => $request->status,
        ]);
    
        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully');
    }
    

    public function edit(Invoice $invoice)
    {
        $customers = Customer::all();
        $drivers = Driver::all();
        return view('invoices.edit', compact('customers', 'drivers' , 'invoice'));
    }
    

    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'total_cost' => 'required|numeric|min:0',
            'paid' => 'nullable|numeric|min:0|max:' . $request->total_cost,
            'description' => 'nullable|string',
            'paid_date' => 'nullable|date',
            'delivered_date' => 'nullable|date',
            'status' => 'required|in:paid,paid partly,canceled',
        ]);
    
        $previousPaid = $invoice->paid;
        $newPaid = $request->paid ?? 0;
        $remainingAmount = $request->total_cost - $newPaid;
    
        $invoice->update([
            'total_cost' => $request->total_cost,
            'paid' => $newPaid,
            'paid_date' => $request->paid_date,
            'delivered_date' => $request->delivered_date,
            'description' => $request->description,
            'status' => $request->status,
        ]);
        
        return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index')->with('success', 'Invoice deleted.');
    }

    public function showByDate($year, $month, $day)
    {
        $date = "$year-$month-$day";
        $invoices = Invoice::whereDate('created_at', $date)->orderBy('created_at', 'desc')->get();

        return view('invoices.index', compact('invoices', 'date'));
    }
    public function filterInvoices(Request $request)
    {
        $query = Invoice::with(['customer', 'driver']);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('driver', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
    }

    if ($request->has('billed_date') && !empty($request->billed_date)) {
        $query->whereDate('created_at', $request->billed_date);
    }

    if ($minTotalCost = $request->input('total_cost_min')) {
        $query->where('total_cost', '>=', $minTotalCost);
    }

    if ($maxTotalCost = $request->input('total_cost_max')) {
        $query->where('total_cost', '<=', $maxTotalCost);
    }
        
    $invoices = $query->orderBy('created_at', 'desc')->get();

    return view('invoices.index', compact('invoices'));
}


}
