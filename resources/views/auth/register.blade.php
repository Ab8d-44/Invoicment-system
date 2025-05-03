<x-layout title="{{ __('messages.register') }}">
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-slate-900 via-gray-900 to-slate-900 px-4">
        
        <!-- Language Switcher -->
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

        <!-- Registration Form -->
        <div class="w-full max-w-md bg-slate-800/70 p-6 sm:p-8 rounded-xl shadow-2xl backdrop-blur-sm border border-slate-700 mt-16 sm:mt-0">
            <h2 class="text-2xl sm:text-3xl font-bold text-white mb-2 text-center">{{ __('messages.create_account') }}</h2>
            <p class="text-slate-400 text-center mb-6 text-sm sm:text-base">{{ __('messages.register_info') }}</p>

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                <x-input label="{{ __('messages.name') }}" name="name" type="text" required />
                <x-input label="{{ __('messages.email') }}" name="email" type="email" required />
                <x-input label="{{ __('messages.password') }}" name="password" type="password" required />
                <x-input label="{{ __('messages.confirm_password') }}" name="password_confirmation" type="password" required />

                <button type="submit" class="w-full bg-green-600 text-white py-2 rounded-lg hover:bg-green-700 transition font-semibold">
                    {{ __('messages.register') }}
                </button>
            </form>

            <p class="text-center text-slate-400 mt-6 text-sm">
                {{ __('messages.already_have_account') }}
                <a href="{{ route('login') }}" class="text-green-400 hover:underline">{{ __('messages.sign_in') }}</a>
            </p>
        </div>
    </div>
</x-layout>
