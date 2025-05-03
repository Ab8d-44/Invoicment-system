<x-layout title="{{ __('messages.invoices_for', ['name' => $customer->name]) }}">
    <x-slot name="sidebar">
        <x-sidebar active="customers"/>
    </x-slot>

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <h1 class="text-2xl sm:text-3xl font-bold text-white ml-10">{{ __('messages.invoices_for', ['name' => $customer->name]) }}</h1>
        <a href="{{ route('customers.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-lg text-center">
            {{ __('messages.back_to_customers') }}
        </a>
    </div>

    <x-table>
        <x-slot name="head">
            <th class="px-4 py-3 text-left">{{ __('messages.total_cost') }}</th>
            <th class="px-4 py-3 text-left">{{ __('messages.paid') }}</th>
            <th class="px-4 py-3 text-left">{{ __('messages.remaining') }}</th>
            <th class="px-4 py-3 text-left">{{ __('messages.status') }}</th>
            <th class="px-4 py-3 text-left">{{ __('messages.actions') }}</th>
        </x-slot>
        <x-slot name="body">
            @foreach ($invoices as $invoice)
                <tr class="text-sm sm:text-base">
                    <td class="px-4 py-3">${{ number_format($invoice->total_cost, 2) }}</td>
                    <td class="px-4 py-3 text-green-400">${{ number_format($invoice->paid, 2) }}</td>
                    <td class="px-4 py-3 text-red-400">${{ number_format($invoice->total_cost - $invoice->paid, 2) }}</td>
                    <td class="px-4 py-3">
                        <span class="px-3 py-1 text-white rounded 
                            {{ $invoice->status == 'paid' ? 'bg-green-500' : ($invoice->status == 'canceled' ? 'bg-red-500' : 'bg-yellow-500') }}">
                            {{ __('messages.' . $invoice->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 space-y-1 sm:space-x-2 sm:space-y-0 flex flex-col sm:flex-row">
                        <a href="{{ route('invoices.show', $invoice->id) }}" class="px-3 py-1 bg-blue-500 text-white rounded text-center">
                            {{ __('messages.view') }}
                        </a>
                        <a href="{{ route('invoices.edit', $invoice->id) }}" class="px-3 py-1 bg-yellow-500 text-white rounded text-center">
                            {{ __('messages.edit') }}
                        </a>
                    </td>
                </tr>
            @endforeach
        </x-slot>
    </x-table>
</x-layout>
