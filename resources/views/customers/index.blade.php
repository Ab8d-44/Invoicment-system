<x-layout title="{{ __('messages.customers') }}">
    <x-slot name="sidebar">
        <x-sidebar active="customers"/>
    </x-slot>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <h1 class="text-2xl sm:text-3xl font-bold text-white ml-10">{{ __('messages.customers') }}</h1>

        <form method="GET" action="{{ route('customers.filter') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" 
                placeholder="{{ __('messages.search') }}" 
                class="flex-1 px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-400" />
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                {{ __('messages.search') }}
            </button>
        </form>

        <a href="{{ route('customers.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-center">
            {{ __('messages.add_customer') }}
        </a>
    </div>

    <x-table>
        <x-slot name="head">
            <th class="px-4 py-3 text-left">{{ __('messages.name') }}</th>
            <th class="px-4 py-3 text-left">{{ __('messages.email') }}</th>
            <th class="px-4 py-3 text-left">{{ __('messages.phone') }}</th>
            <th class="px-4 py-3 text-left">{{ __('messages.debt') }}</th>
            <th class="px-4 py-3 text-left">{{ __('messages.actions') }}</th>
        </x-slot>
        <x-slot name="body">
            @forelse ($customers as $customer)
                <tr class="text-sm sm:text-base">
                    <td class="px-4 py-3">{{ $customer->name }}</td>
                    <td class="px-4 py-3">{{ $customer->email }}</td>
                    <td class="px-4 py-3">{{ $customer->phone }}</td>
                    <td class="px-4 py-3 text-red-500">${{ number_format($customer->debt, 2) }}</td>
                    <td class="px-4 py-3 space-y-1 sm:space-x-2 sm:space-y-0 flex flex-col sm:flex-row">
                        <a href="{{ route('customers.invoices', $customer->id) }}" class="px-3 py-1 bg-green-500 text-white rounded text-center">
                            {{ __('messages.show') }}
                        </a>
                        <a href="{{ route('customers.edit', $customer->id) }}" class="px-3 py-1 bg-yellow-500 text-white rounded text-center">
                            {{ __('messages.edit') }}
                        </a>
                        <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded w-full text-center">
                                {{ __('messages.delete') }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center px-4 py-3 text-gray-400">
                        {{ __('messages.no_results') }}
                    </td>
                </tr>
            @endforelse
        </x-slot>
    </x-table>
</x-layout>
