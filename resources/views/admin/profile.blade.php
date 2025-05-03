<x-layout title="{{ __('messages.profile') }}">
    <x-slot name="sidebar">
        <x-sidebar active="profile" />
    </x-slot>

    <div class="p-4 sm:p-6 lg:ml-64">
        <h1 class="text-2xl sm:text-3xl font-bold text-white mb-6 ml-5">{{ __('messages.profile') }}</h1>

        <div class="bg-gray-900 p-4 sm:p-6 rounded-xl shadow-lg max-w-full sm:max-w-2xl">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <h3 class="text-gray-400 text-base sm:text-lg">{{ __('messages.name') }}</h3>
                    <p class="text-white text-lg sm:text-xl font-semibold">{{ $user->name }}</p>
                </div>
                <div>
                    <h3 class="text-gray-400 text-base sm:text-lg">{{ __('messages.email') }}</h3>
                    <p class="text-white text-lg sm:text-xl font-semibold">{{ $user->email }}</p>
                </div>
                <div>
                    <h3 class="text-gray-400 text-base sm:text-lg">{{ __('messages.current_language') }}</h3>
                    <p class="text-white text-lg sm:text-xl font-semibold">
                        @php
                            $languages = ['en' => 'English', 'ar' => 'العربية', 'de' => 'Deutsch', 'ur' => 'اردو'];
                        @endphp
                        {{ $languages[app()->getLocale()] ?? 'English' }}
                    </p>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap gap-4">
                <a href="{{ route('profile.edit') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    {{ __('messages.edit_profile') }}
                </a>
            </div>
        </div>
    </div>
</x-layout>
