@props(['year', 'month', 'days', 'invoicesByDay'])

<x-layout title="{{ __('messages.calendar') }}">
    <x-slot name="sidebar">
        <x-sidebar active="calendar" />
    </x-slot>

    <div class="mb-6">
        <h1 class="text-3xl sm:text-4xl font-bold text-white mb-2  ml-10">{{ __('messages.calendar') }}</h1>
    </div>

    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-4">
        <a href="{{ route('calendar', ['year' => \Carbon\Carbon::create($year, $month)->subMonth()->year, 'month' => \Carbon\Carbon::create($year, $month)->subMonth()->month]) }}" 
           class="bg-gray-700 text-white py-2 px-4 rounded-md hover:bg-gray-600 transition w-full sm:w-auto text-center">
            {{ __('Previous Month') }}
        </a>
        <span class="text-lg sm:text-xl text-white">
            {{ \Carbon\Carbon::create($year, $month)->format('F Y') }}
        </span>
        <a href="{{ route('calendar', ['year' => \Carbon\Carbon::create($year, $month)->addMonth()->year, 'month' => \Carbon\Carbon::create($year, $month)->addMonth()->month]) }}" 
           class="bg-gray-700 text-white py-2 px-4 rounded-md hover:bg-gray-600 transition w-full sm:w-auto text-center">
            {{ __('Next Month') }}
        </a>
    </div>

    <div class="hidden md:grid grid-cols-7 gap-2 text-center text-white font-semibold mb-2 text-xs sm:text-sm">
        @foreach(range(0, 6) as $i)
            <div>{{ \Carbon\Carbon::create()->startOfWeek()->addDays($i)->format('l') }}</div>
        @endforeach
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-7 gap-2 bg-gray-800 p-4 sm:p-6 rounded-xl shadow-md">
        @foreach ($days as $day)
            <a href="{{ route('invoices.byDate', ['year' => $year, 'month' => $month, 'day' => $day]) }}"
            class="bg-gray-700 text-white text-center rounded-md py-3 px-2 hover:bg-gray-600 transition group relative">
                <div class="text-base sm:text-xl font-bold">{{ $day }}</div>
                <div class="absolute bottom-1 sm:bottom-2 left-1/2 transform -translate-x-1/2 text-[10px] sm:text-xs text-[#92E1E2] whitespace-nowrap">
                    {{ $invoicesByDay[$day] ?? 0 }} {{ __('invoices') }}
                </div>
            </a>
        @endforeach
    </div>

</x-layout>
