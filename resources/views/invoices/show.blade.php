<x-layout title="{{ __('messages.invoice_details') }}">
    <x-slot name="sidebar">
        <x-sidebar active="invoices" />
    </x-slot>

    <div class="max-w-lg mx-auto bg-gray-900 p-4 sm:p-6 rounded-lg">
        <h2 class="text-xl sm:text-2xl text-white mb-4 ml-5">{{ __('messages.invoice_details') }}</h2>

        @foreach ([
            'customer' => $invoice->customer->name,
            'driver' => $invoice->driver->name,
            'total_cost' => '$' . number_format($invoice->total_cost, 2),
            'paid_amount' => '$' . number_format($invoice->paid, 2),
            'remaining_amount' => '$' . number_format($invoice->remaining, 2),
            'status' => ucfirst($invoice->status),
            'billed_date' => $invoice->billed_date,
            'paid_date' => $invoice->paid_date ?? __('messages.not_paid_yet'),
            'delivered_date' => $invoice->delivered_date ?? __('messages.not_delivered_yet'),
            'description' => $invoice->description ?? __('messages.no_description')
        ] as $label => $value)
            <div class="mb-4">
                <p class="text-white font-semibold">{{ __('messages.' . $label) }}:</p>
                <p class="text-sm sm:text-base text-gray-300">{{ $value }}</p>
            </div>
        @endforeach

        <a href="{{ route('invoices.edit', $invoice->id) }}"
            class="block w-full bg-blue-600 text-white text-center py-2 rounded-lg mt-4 hover:bg-blue-700">
            {{ __('messages.edit_invoice') }}
        </a>
    </div>
</x-layout>