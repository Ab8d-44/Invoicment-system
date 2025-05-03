@props(['active' => 'false'])

<div x-data="{ open: false }" class="relative">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <button @click="open = !open"
        class="fixed top-1 left-1 z-50 p-3 bg-indigo-600 text-white rounded-full shadow-lg transition hover:bg-indigo-700 focus:outline-none">
        <i x-show="!open" class="fas fa-bars"></i> 
        <i x-show="open" class="fas fa-times"></i> 
    </button>

    <aside x-show="open" @click.outside="open = false" x-transition
        class="fixed top-0 left-0 z-40 h-screen w-72 bg-gradient-to-br from-gray-800 to-gray-900 shadow-xl transition-all duration-300 rounded-r-xl">
        <div class="relative border-b border-white/20 p-6">
            <h6 class="text-indigo-400 text-2xl font-bold ml-5 ">MyDashboard</h6>
        </div>

        <div class="m-4">
            <ul class="space-y-2">
                <li>
                    <a href="/" class="block">
                        <button class="w-full flex items-center gap-4 px-4 py-3 rounded-lg transition-all 
                            {{ $active === 'dashboard' ? 'bg-gradient-to-tr from-purple-600 to-purple-400 text-white shadow-md' : 'text-white hover:bg-white/10' }}">
                            <i class="fas fa-tachometer-alt"></i>
                            <p class="capitalize"> {{ __('messages.dashboard') }} </p>
                        </button>
                    </a>
                </li>
                <li>
                    <a href="/profile" class="block">
                        <button class="w-full flex items-center gap-4 px-4 py-3 rounded-lg transition-all 
                            {{ $active === 'profile' ? 'bg-gradient-to-tr from-purple-600 to-purple-400 text-white shadow-md' : 'text-white hover:bg-white/10' }}">
                            <i class="fas fa-user"></i>
                            <p class="capitalize"> {{ __('messages.profile') }} </p>
                        </button>
                    </a>
                </li>
                <li>
                    <a href="/customers" class="block">
                        <button class="w-full flex items-center gap-4 px-4 py-3 rounded-lg transition-all 
                            {{ $active === 'customers' ? 'bg-gradient-to-tr from-purple-600 to-blue-400 text-white shadow-md' : 'text-white hover:bg-white/10' }}">
                            <i class="fas fa-users"></i>
                            <p class="capitalize"> {{ __('messages.customers') }} </p>
                        </button>
                    </a>
                </li>
                <li>
                    <a href="/drivers" class="block">
                        <button class="w-full flex items-center gap-4 px-4 py-3 rounded-lg transition-all 
                            {{ $active === 'drivers' ? 'bg-gradient-to-tr from-purple-600 to-purple-400 text-white shadow-md' : 'text-white hover:bg-white/10' }}">
                            <i class="fas fa-car"></i>
                            <p class="capitalize"> {{ __('messages.drivers') }} </p>
                        </button>
                    </a>
                </li>
                <li>
                    <a href="/invoices" class="block">
                        <button class="w-full flex items-center gap-4 px-4 py-3 rounded-lg transition-all 
                            {{ $active === 'invoices' ? 'bg-gradient-to-tr from-purple-600 to-purple-400 text-white shadow-md' : 'text-white hover:bg-white/10' }}">
                            <i class="fas fa-file-invoice"></i>
                            <p class="capitalize"> {{ __('messages.invoices') }} </p>
                        </button>
                    </a>
                </li>
                <li>
                    <a href="/calendar" class="block">
                        <button class="w-full flex items-center gap-4 px-4 py-3 rounded-lg transition-all 
                            {{ $active === 'calendar' ? 'bg-gradient-to-tr from-purple-600 to-purple-400 text-white shadow-md' : 'text-white hover:bg-white/10' }}">
                            <i class="fas fa-calendar-alt"></i>
                            <p class="capitalize"> {{ __('messages.calendar') }} </p>
                        </button>
                    </a>
                </li>
            </ul>

            <div class="p-4 border-t border-gray-800 mt-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-4 px-4 py-3 text-left text-red-500 hover:bg-red-600 hover:text-white rounded-lg transition">
                        <i class="fas fa-sign-out-alt"></i>
                        <p class="capitalize"> {{ __('messages.logout') }} </p>
                    </button>
                </form>
            </div>
        </div>
    </aside>
</div>
