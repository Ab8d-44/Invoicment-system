<x-layout title="{{ __('messages.invoices') }}">
    <x-slot name="sidebar">
        <x-sidebar active="invoices" />
    </x-slot>

    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between mb-6">
        <h1 class="text-2xl md:text-3xl font-bold text-white  ml-10">{{ __('messages.invoices') }}</h1>

        <form method="GET" action="{{ route('invoices.filter') }}" class="flex flex-col sm:flex-row sm:items-center gap-2">
            @csrf
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="{{ __('messages.search') }}"
                class="px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-400 w-full sm:w-auto" />

            <input type="number" name="total_cost_min" value="{{ request('total_cost_min') }}"
                placeholder="{{ __('messages.from') }}"
                class="px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-400 w-full sm:w-24" />

            <input type="number" name="total_cost_max" value="{{ request('total_cost_max') }}"
                placeholder="{{ __('messages.to') }}"
                class="px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-400 w-full sm:w-24" />

            <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 w-full sm:w-auto">
                {{ __('messages.search') }}
            </button>
        </form>

        <a href="{{ route('invoices.create') }}"
            class="px-4 py-2 bg-blue-600 text-white rounded-lg w-full sm:w-auto text-center">
            {{ __('messages.add_invoice') }}
        </a>
    </div>

    <div class="overflow-x-auto">
        <x-table>
            <x-slot name="head">
                <th class="px-4 py-2 text-left whitespace-nowrap">{{ __('messages.customer') }}</th>
                <th class="px-4 py-2 text-left whitespace-nowrap">{{ __('messages.driver') }}</th>
                <th class="px-4 py-2 text-left whitespace-nowrap">{{ __('messages.total_cost') }}</th>
                <th class="px-4 py-2 text-left whitespace-nowrap">{{ __('messages.paid') }}</th>
                <th class="px-4 py-2 text-left whitespace-nowrap">{{ __('messages.remaining') }}</th>
                <th class="px-4 py-2 text-left whitespace-nowrap">{{ __('messages.status') }}</th>
                <th class="px-4 py-2 text-left whitespace-nowrap">{{ __('messages.billed_date') }}</th>
                <th class="px-4 py-2 text-left whitespace-nowrap">{{ __('messages.actions') }}</th>
            </x-slot>
            <x-slot name="body">
                @forelse ($invoices as $invoice)
                    <tr>
                        <td class="px-4 py-2">{{ $invoice->customer->name }}</td>
                        <td class="px-4 py-2">{{ $invoice->driver->name }}</td>
                        <td class="px-4 py-2 text-blue-400">${{ number_format($invoice->total_cost, 2) }}</td>
                        <td class="px-4 py-2 text-green-500">${{ number_format($invoice->paid, 2) }}</td>
                        <td class="px-4 py-2 text-red-500">${{ number_format($invoice->remaining, 2) }}</td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 text-white rounded {{ $invoice->status == 'paid' ? 'bg-green-500' : 'bg-red-500' }}">
                                {{ ucfirst($invoice->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-2">{{ $invoice->created_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-2 space-x-2">
                            <a href="{{ route('invoices.show', $invoice->id) }}"
                                class="inline-block px-3 py-1 bg-green-500 text-white rounded">{{ __('messages.show') }}</a>

                            <a href="{{ route('invoices.edit', $invoice->id) }}"
                                class="inline-block px-3 py-1 bg-yellow-500 text-white rounded">{{ __('messages.edit') }}</a>

                            <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1 bg-red-600 text-white rounded">{{ __('messages.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center px-4 py-2 text-gray-400">
                            {{ __('messages.no_results') }}
                        </td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </div>
</x-layout>
