<x-layout title="{{ __('messages.edit_invoice') }}">
    <x-slot name="sidebar">
        <x-sidebar active="invoices" />
    </x-slot>

    <div class="max-w-lg w-full mx-auto bg-gray-900 p-4 sm:p-6 rounded-lg">
        <h2 class="text-xl sm:text-2xl text-white mb-4 ml-5">{{ __('messages.edit_invoice') }}</h2>
        <form action="{{ route('invoices.update', $invoice->id) }}" method="POST">
            @method('PUT')
            @csrf

            <x-input 
                label="{{ __('messages.total_cost') }} ($)" 
                name="total_cost" 
                type="number" 
                step="0.01" 
                value="{{ old('total_cost', $invoice->total_cost) }}" 
            />
            @error('total_cost')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <x-input 
                label="{{ __('messages.paid_amount') }} ($)" 
                name="paid" 
                type="number" 
                step="0.01" 
                value="{{ old('paid', $invoice->paid) }}" 
            />
            @error('paid')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <x-input 
                label="{{ __('messages.delivered_date') }}" 
                name="delivered_date" 
                type="date" 
                value="{{ old('delivered_date', $invoice->delivered_date ?? '') }}" 
            />
            @error('delivered_date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <x-input 
                label="{{ __('messages.paid_date') }}" 
                name="paid_date" 
                type="date" 
                value="{{ old('paid_date', $invoice->paid_date) }}" 
            />
            @error('paid_date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <div class="mb-4">
                <label for="status" class="block text-white">{{ __('messages.invoice_status') }}</label>
                <select name="status" id="status" class="w-full bg-gray-800 text-white rounded-lg p-2 mt-2">
                    <option value="pending" {{ old('status', $invoice->status ?? '') == 'pending' ? 'selected' : '' }}>{{ __('messages.pending') }}</option>
                    <option value="paid" {{ old('status', $invoice->status ?? '') == 'paid' ? 'selected' : '' }}>{{ __('messages.paid') }}</option>
                    <option value="canceled" {{ old('status', $invoice->status ?? '') == 'canceled' ? 'selected' : '' }}>{{ __('messages.canceled') }}</option>
                </select>
            </div>
            @error('status')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <x-textarea label="{{ __('messages.description') }}" name="description">
                {{ old('description', $invoice->description) }}
            </x-textarea>
            @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg mt-4">
                {{ __('messages.save_changes') }}
            </button>
        </form>
    </div>
</x-layout>
