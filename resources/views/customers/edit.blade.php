<x-layout title="{{ __('messages.edit_customer') }}">
    <x-slot name="sidebar">
        <div x-data="{ open: true }" class="sm:hidden mb-4">
            <div x-show="open" x-transition>
                <x-sidebar active="customers" />
            </div>
        </div>
        <div class="hidden sm:block">
            <x-sidebar active="customers" />
        </div>
    </x-slot>

    <div class="max-w-lg w-full mx-auto bg-gray-900 p-4 sm:p-6 rounded-lg animate-fade-in">
        <h2 class="text-xl sm:text-2xl text-white mb-4">{{ __('messages.edit_customer') }}</h2>
        <form action="{{ route('customers.update', $customer->id) }}" method="POST" class="space-y-4">
            @csrf @method('PUT')

            <x-input label="{{ __('messages.name') }}" name="name" value="{{ old('name', $customer->name) }}" required />
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <x-input label="{{ __('messages.email') }}" name="email" type="email" value="{{ old('email', $customer->email) }}" required />
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <x-input label="{{ __('messages.phone') }}" name="phone" value="{{ old('phone', $customer->phone) }}" />
            @error('phone')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <x-input label="{{ __('messages.debt') }}" name="debt" type="number" step="0.01" value="{{ old('debt', $customer->debt) }}" />
            @error('debt')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                {{ __('messages.save_changes') }}
            </button>
        </form>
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
