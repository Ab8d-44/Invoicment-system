@extends('layouts.app')

@section('content')
<div class="p-4 sm:p-6 text-white">
    <h2 class="text-xl sm:text-2xl font-bold mb-4">
        Invoices for {{ \Carbon\Carbon::parse($date)->format('F j, Y') }}
    </h2>

    @if($invoices->isEmpty())
        <p class="text-gray-400">No invoices found for this date.</p>
    @else
        <div class="bg-gray-800 rounded-xl p-4 shadow-lg overflow-x-auto">
            <table class="min-w-full text-left text-white text-sm sm:text-base">
                <thead class="text-indigo-400">
                    <tr>
                        <th class="p-2 whitespace-nowrap">ID</th>
                        <th class="p-2 whitespace-nowrap">Customer</th>
                        <th class="p-2 whitespace-nowrap">Amount</th>
                        <th class="p-2 whitespace-nowrap">Status</th>
                        <th class="p-2 whitespace-nowrap">Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoices as $invoice)
                        <tr class="border-b border-gray-700 hover:bg-gray-700">
                            <td class="p-2 whitespace-nowrap">{{ $invoice->id }}</td>
                            <td class="p-2 whitespace-nowrap">{{ $invoice->customer->name ?? 'N/A' }}</td>
                            <td class="p-2 whitespace-nowrap">${{ number_format($invoice->amount, 2) }}</td>
                            <td class="p-2 whitespace-nowrap">
                                <span class="inline-block px-2 py-1 rounded 
                                    {{ $invoice->status === 'paid' ? 'bg-green-600' : 'bg-yellow-500' }}">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </td>
                            <td class="p-2 whitespace-nowrap">{{ $invoice->created_at->format('H:i A') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
