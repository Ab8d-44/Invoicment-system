<?php
namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::all();
        return view('drivers.index', compact('drivers'));
    }
    public function show(Driver $driver)
    {
        return view('drivers.show', compact('driver'));
    }
    
    public function create()
    {
        return view('drivers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:drivers',
            'phone' => 'nullable|string|max:20',
            'vehicle_number' => 'nullable|string|max:50',
            'salary' => 'required|numeric|min:0',
        ]);

        Driver::create($request->all());
        return redirect()->route('drivers.index')->with('success', 'Driver added successfully.');
    }

    public function edit(Driver $driver)
    {
        return view('drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:drivers,email,' . $driver->id,
            'phone' => 'nullable|string|max:20',
            'vehicle_number' => 'nullable|string|max:50',
            'salary' => 'required|numeric|min:0',
        ]);

        $driver->update($request->all());
        return redirect()->route('drivers.index')->with('success', 'Driver updated successfully.');
    }

    public function destroy(Driver $driver)
    {
        $driver->delete();
        return redirect()->route('drivers.index')->with('success', 'Driver deleted.');
    }
    public function filterDrivers(Request $request)
{
    $query = Driver::query();

    if ($request->has('search') && !empty($request->search)) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    $drivers = $query->orderBy('name')->get();

    return view('drivers.index', compact('drivers'));
}

}
