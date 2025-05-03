<x-layout title="{{ __('messages.dashboard') }}">
    <x-slot name="sidebar">
        <x-sidebar active="dashboard" />
    </x-slot>

    <div class="mb-6">
        <h1 class="text-3xl sm:text-4xl font-bold text-white mb-2 ml-10">{{ __('messages.dashboard') }}</h1>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6 mb-10">
        <div class="md:col-span-2 bg-gray-800 p-4 sm:p-6 rounded-xl shadow-md">
            <h2 class="text-lg sm:text-xl font-semibold text-white mb-2">{{ __('messages.total_sales') }}</h2>
            <p class="text-3xl sm:text-4xl font-bold text-[#92E1E2]">${{ number_format($totalSales, 2) }}</p>
        </div>

        <div class="bg-gray-800 p-4 sm:p-6 rounded-xl shadow-md">
            <h2 class="text-lg sm:text-xl font-semibold text-white mb-2">{{ __('messages.total_customers') }}</h2>
            <p class="text-2xl sm:text-3xl font-bold text-[#92E1E2]">{{ $totalCustomers }}</p>
        </div>

        <div class="bg-gray-800 p-4 sm:p-6 rounded-xl shadow-md">
            <h2 class="text-lg sm:text-xl font-semibold text-white mb-2">{{ __('messages.total_drivers') }}</h2>
            <p class="text-2xl sm:text-3xl font-bold text-[#92E1E2]">{{ $totalDrivers }}</p>
        </div>

        <div class="bg-gray-800 p-4 sm:p-6 rounded-xl shadow-md">
            <h2 class="text-lg sm:text-xl font-semibold text-white mb-2">{{ __('messages.unpaid_customers') }}</h2>
            <p class="text-2xl sm:text-3xl font-bold text-[#FF6363]">{{ $unpaidCustomers }}</p>
        </div>

        <div class="bg-gray-800 p-4 sm:p-6 rounded-xl shadow-md">
            <h2 class="text-lg sm:text-xl font-semibold text-white mb-2">{{ __('messages.total_unpaid') }}</h2>
            <p class="text-2xl sm:text-3xl font-bold text-[#FF6363]">${{ number_format($totalUnpaid, 2) }}</p>
        </div>

        <div class="md:col-span-2 bg-gray-800 p-4 sm:p-6 rounded-xl shadow-md">
            <h2 class="text-lg sm:text-xl font-semibold text-white mb-2">{{ __('messages.pending_invoices') }}</h2>
            <p class="text-2xl sm:text-3xl font-bold text-yellow-400">{{ $pendingInvoices }}</p>
        </div>

        <div class="bg-gray-800 p-4 sm:p-6 rounded-xl shadow-md">
            <h2 class="text-lg sm:text-xl font-semibold text-white mb-2">{{ __('messages.completed_invoices') }}</h2>
            <p class="text-2xl sm:text-3xl font-bold text-green-400">{{ $completedInvoices }}</p>
        </div>
    </div>
</x-layout>
