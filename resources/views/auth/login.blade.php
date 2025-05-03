<x-layout title="{{ __('messages.login') }}">
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-gray-900 to-slate-900 px-4">

        <div class="absolute top-4 right-4 sm:top-10 sm:right-11" x-data="{ open: false }">
            <form action="{{ route('language.switch') }}" method="POST" class="relative">
                @csrf
                <div x-show="open" @click.outside="open = false" x-transition
                    class="absolute right-0 mt-2 w-40 bg-gray-800 border border-gray-700 rounded-lg shadow-lg z-50">
                    <select name="locale" onchange="this.form.submit()"
                        class="w-full bg-gray-800 text-white px-4 py-2 rounded-lg focus:outline-none">
                        <option value="en" {{ app()->getLocale() == 'en' ? 'selected' : '' }}>English</option>
                        <option value="de" {{ app()->getLocale() == 'de' ? 'selected' : '' }}>Deutsch</option>
                        <option value="ar" {{ app()->getLocale() == 'ar' ? 'selected' : '' }}>العربية</option>
                    </select>
                </div>
            </form>
        </div>

        <div class="w-full max-w-md bg-slate-800/70 p-6 sm:p-8 rounded-xl shadow-2xl backdrop-blur-sm border border-slate-700">
            <h2 class="text-2xl sm:text-3xl font-bold text-white mb-2 text-center">{{ __('messages.welcome_back') }}</h2>
            <p class="text-slate-400 text-center mb-6 text-sm sm:text-base">{{ __('messages.sign_in') }}</p>

            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <x-input label="{{ __('messages.email') }}" name="email" type="email" required />
                <x-input label="{{ __('messages.password') }}" name="password" type="password" required />

                <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition font-semibold">
                    {{ __('messages.sign_in_button') }}
                </button>
            </form>

            <p class="text-center text-slate-400 mt-6 text-sm">
                {{ __('messages.no_account') }}
                <a href="{{ route('register') }}" class="text-blue-400 hover:underline">{{ __('messages.register') }}</a>
            </p>
        </div>
    </div>
</x-layout>
