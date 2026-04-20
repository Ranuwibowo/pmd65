<nav class="sticky top-0 z-50 border-b border-gray-100 bg-white/80 backdrop-blur-md">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">

            <div class="flex items-center gap-2">
                <a href="{{route("login")}}">
                <div class="mb-5 px-2">
                    <span class="text-2xl font-bold text-blue-600">Henker<span class="text-gray-800">Univ</span></span>
                </div>
                </a>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('login') }}" class="hidden sm:block text-sm font-semibold text-gray-600 hover:text-blue-600 transition-colors">
                    Pendaftar
                </a>

                <div class="hidden sm:block h-4 w-px bg-gray-200"></div>

                <a href="{{ route('O-maba.login') }}"
                   class="inline-flex items-center justify-center rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-bold text-black shadow-sm hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-950 focus:ring-offset-2 transition-all active:scale-95">
                    <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Portal Maba
                </a>
            </div>
        </div>
    </div>
</nav>
