<x-layout title="{{ __('messages.create_new_invoice') }}">
    <x-slot name="sidebar">
        <x-sidebar active="invoices" />
    </x-slot>

    <div class="max-w-lg w-full mx-auto bg-gray-900 p-4 sm:p-6 rounded-lg">
        <h2 class="text-xl sm:text-2xl text-white mb-4 ml-5">{{ __('messages.create_new_invoice') }}</h2>
        <form action="{{ route('invoices.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="customer_id" class="block text-white">{{ __('messages.select_customer') }}</label>
                <select name="customer_id" id="customer_id" class="w-full bg-gray-800 text-white rounded-lg p-2 mt-2">
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="driver_id" class="block text-white">{{ __('messages.select_driver') }}</label>
                <select name="driver_id" id="driver_id" class="w-full bg-gray-800 text-white rounded-lg p-2 mt-2">
                    @foreach ($drivers as $driver)
                        <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="status" class="block text-white">{{ __('messages.invoice_status') }}</label>
                <select name="status" id="status" class="w-full bg-gray-800 text-white rounded-lg p-2 mt-2">
                    <option value="pending">{{ __('messages.pending') }}</option>
                    <option value="paid">{{ __('messages.paid') }}</option>
                    <option value="canceled">{{ __('messages.canceled') }}</option>
                </select>
            </div>

            <x-input label="{{ __('messages.total_cost') }} ($)" name="total_cost" type="number" step="0.01" required />
            <x-input label="{{ __('messages.paid_amount') }} ($)" name="paid" type="number" step="0.01" value="0" />
            <x-input label="{{ __('messages.delivered_date') }}" name="delivered_date" type="date" />
            <x-input label="{{ __('messages.paid_date') }}" name="paid_date" type="date" />
            <x-textarea label="{{ __('messages.description') }}" name="description" required />

            <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg mt-4">
                {{ __('messages.create_invoice') }}
            </button>
        </form>
    </div>
</x-layout>
