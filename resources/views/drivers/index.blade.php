<x-layout title="{{ __('messages.drivers') }}">
    <x-slot name="sidebar">
        <x-sidebar active="drivers"/>
    </x-slot>

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 mb-6">
        <h1 class="text-3xl font-bold text-white  ml-10">{{ __('messages.drivers') }}</h1>

        <form method="GET" action="{{ route('drivers.filter') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 w-full sm:w-auto">
            <input type="text" name="search" value="{{ request('search') }}" 
                placeholder="{{ __('messages.search') }}" 
                class="px-4 py-2 rounded-lg bg-gray-700 text-white border border-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-400 w-full sm:w-64" />
            
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 w-full sm:w-auto">
                {{ __('messages.search') }}
            </button>
        </form>

        <a href="{{ route('drivers.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-center sm:text-left w-full sm:w-auto">
            {{ __('messages.add_driver') }}
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl shadow">
        <x-table>
            <x-slot name="head">
                <th class="px-6 py-3 text-left whitespace-nowrap">{{ __('messages.name') }}</th>
                <th class="px-6 py-3 text-left whitespace-nowrap">{{ __('messages.email') }}</th>
                <th class="px-6 py-3 text-left whitespace-nowrap">{{ __('messages.phone') }}</th>
                <th class="px-6 py-3 text-left whitespace-nowrap">{{ __('messages.salary') }}</th>
                <th class="px-6 py-3 text-left whitespace-nowrap">{{ __('messages.actions') }}</th>
            </x-slot>
            <x-slot name="body">
                @forelse ($drivers as $driver)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $driver->name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $driver->email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $driver->phone }}</td>
                        <td class="px-6 py-4 text-green-400 whitespace-nowrap">${{ number_format($driver->salary, 2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap space-x-2">
                            <a href="{{ route('drivers.show', $driver->id) }}" class="px-3 py-1 bg-green-500 text-white rounded">
                                {{ __('messages.show') }}
                            </a>

                            <a href="{{ route('drivers.edit', $driver->id) }}" class="px-3 py-1 bg-yellow-500 text-white rounded">
                                {{ __('messages.edit') }}
                            </a>

                            <form action="{{ route('drivers.destroy', $driver->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded">
                                    {{ __('messages.delete') }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center px-6 py-4 text-gray-400">
                            {{ __('messages.no_results') }}
                        </td>
                    </tr>
                @endforelse
            </x-slot>
        </x-table>
    </div>
</x-layout>
