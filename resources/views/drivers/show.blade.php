<x-layout title="{{ __('messages.driver_details') }}">
    <x-slot name="sidebar">
        <x-sidebar active="drivers" />
    </x-slot>

    <div class="max-w-lg mx-auto bg-gray-900 p-6 rounded-lg shadow-lg animate-fade-in">
        <h2 class="text-2xl text-white mb-4">{{ __('messages.driver_details') }}</h2>
        <p class="text-white"><strong>{{ __('messages.name') }}:</strong> {{ $driver->name }}</p>
        <p class="text-white"><strong>{{ __('messages.email') }}:</strong> {{ $driver->email }}</p>
        <p class="text-white"><strong>{{ __('messages.phone') }}:</strong> {{ $driver->phone }}</p>
        <p class="text-white"><strong>{{ __('messages.salary') }}:</strong> <span class="text-green-500">${{ number_format($driver->salary, 2) }}</span></p>

        <div class="mt-4 flex flex-col sm:flex-row gap-4">
            <a href="{{ route('drivers.edit', $driver->id) }}" class="px-4 py-2 bg-yellow-500 text-white rounded w-full sm:w-auto text-center block">{{ __('messages.edit') }}</a>
            <a href="{{ route('drivers.index') }}" class="px-4 py-2 bg-gray-700 text-white rounded w-full sm:w-auto text-center block">{{ __('messages.back') }}</a>
        </div>
    </div>

    <style>
        .animate-fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</x-layout>
