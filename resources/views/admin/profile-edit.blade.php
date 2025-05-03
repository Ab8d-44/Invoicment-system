<x-layout title="{{ __('messages.edit_profile') }}">
    <x-slot name="sidebar">
        <x-sidebar active="profile" />
    </x-slot>

    <div class="p-4 sm:p-6 lg:ml-64">
        <h1 class="text-2xl sm:text-3xl font-bold text-white mb-6 ml-5">{{ __('messages.edit_profile') }}</h1>

        <div class="bg-gray-900 p-4 sm:p-6 rounded-xl shadow-lg max-w-full sm:max-w-2xl">
            <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <x-input label="{{ __('messages.name') }}" name="name" type="text" value="{{ $user->name }}" required />
                <x-input label="{{ __('messages.email') }}" name="email" type="email" value="{{ $user->email }}" required />

                <hr class="border-gray-700 my-4">
                <h3 class="text-lg sm:text-xl text-white font-semibold">{{ __('messages.change_password') }}</h3>

                <x-input label="{{ __('messages.current_password') }}" name="current_password" type="password" />
                <x-input label="{{ __('messages.new_password') }}" name="password" type="password" />
                <x-input label="{{ __('messages.confirm_new_password') }}" name="password_confirmation" type="password" />

                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition">
                    {{ __('messages.save_changes') }}
                </button>
            </form>
        </div>
    </div>

    <div class="fixed top-4 right-4 z-50">
        <form action="{{ route('language.switch') }}" method="POST" class="inline-block" x-data="{ open: false }">
            @csrf
            <div class="relative inline-block">
                <button type="button" @click="open = !open"
                    class="bg-gradient-to-r from-gray-800 to-gray-900 border border-gray-700 text-white text-sm rounded-lg px-4 py-2 pr-8 shadow-md flex items-center gap-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                    <i class="fas fa-globe"></i>
                    {{ strtoupper(app()->getLocale()) }}
                    <i class="fas fa-chevron-down text-xs ml-1"></i>
                </button>

                <div x-show="open" @click.outside="open = false" x-transition
                    class="absolute z-50 mt-2 w-full bg-gray-800 text-white rounded-lg shadow-lg border border-gray-700">
                    <select name="locale" onchange="this.form.submit()"
                        class="w-full bg-gray-800 text-white text-sm rounded-lg px-4 py-2 appearance-none focus:outline-none">
                        <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>English</option>
                        <option value="de" {{ app()->getLocale() == 'de' ? 'selected' : '' }}>Deutsch</option>
                        <option value="ar" {{ app()->getLocale() == 'ar' ? 'selected' : '' }}>العربية</option>
                        {{-- <option value="ur" {{ app()->getLocale() == 'ur' ? 'selected' : '' }}>اردو</option> --}}
                    </select>
                </div>
            </div>
        </form>
    </div>
</x-layout>
