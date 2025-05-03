<x-layout title="{{ __('messages.add_new_driver') }}">
    <x-slot name="sidebar">
        <div x-data="{ open: true }" class="sm:hidden mb-4">
            <div x-show="open" x-transition class="mt-2">
                <x-sidebar active="drivers" />
            </div>
        </div>
        <div class="hidden sm:block">
            <x-sidebar active="drivers" />
        </div>
    </x-slot>

    <div class="max-w-lg mx-auto bg-gray-900 p-6 rounded-lg animate-fade-in">
        <h2 class="text-2xl text-white mb-4">{{ __('messages.add_new_driver') }}</h2>
        <form action="{{ route('drivers.store') }}" method="POST">
            @csrf

            <x-input label="{{ __('messages.name') }}" name="name" required />
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <x-input label="{{ __('messages.email') }}" name="email" type="email" required />
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <x-input label="{{ __('messages.phone') }}" name="phone" />
            @error('phone')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <x-input label="{{ __('messages.salary') }}" name="salary" type="number" step="0.01" required />
            @error('salary')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg mt-4">
                {{ __('messages.create_driver') }}
            </button>
        </form>
    </div>

    <style>
        .animate-fade-in {
            animation: fadeIn 0.4s ease-in-out;
        }

        @keyframes fadeIn {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>
</x-layout>
