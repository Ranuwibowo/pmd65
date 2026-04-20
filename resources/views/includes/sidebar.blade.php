<aside id="sidebar-multi-level-sidebar" class="fixed top-0 left-0 z-40 w-64 h-screen transition-transform -translate-x-full sm:translate-x-0" aria-label="Sidebar">
    <div class="h-full px-4 py-6 overflow-y-auto bg-white border-r border-gray-200 flex flex-col">

        <div class="mb-8 px-2">
            <span class="text-2xl font-bold text-blue-600">Henker<span class="text-gray-800">Univ</span></span>
            <p class="text-xs text-gray-400 font-medium tracking-widest uppercase mt-1">Admin Panel</p>
        </div>

        <ul class="space-y-2 font-medium flex-1">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="flex items-center p-3 text-gray-700 rounded-xl hover:bg-blue-50 hover:text-blue-600 group transition-all">
                    <svg class="w-5 h-5 transition duration-75 text-gray-400 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span class="ms-3">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.soal.index') }}" class="flex items-center p-3 text-gray-700 rounded-xl hover:bg-blue-50 hover:text-blue-600 group transition-all">
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span class="ms-3 text-sm">Soal Ujian</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.pendaftar.index') }}" class="flex items-center p-3 text-gray-700 rounded-xl hover:bg-blue-50 hover:text-blue-600 group transition-all">
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span class="ms-3 text-sm">Data Maba</span>
                </a>
            </li>
            <li>
                <a href="{{ route('admin.verifications.index') }}" class="flex items-center p-3 text-gray-700 rounded-xl hover:bg-blue-50 hover:text-blue-600 group transition-all">
                    <svg class="w-5 h-5 text-gray-400 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="ms-3 text-sm">Verifikasi</span>
                </a>
            </li>
        </ul>
            @auth

        <div class="pt-4 border-t border-gray-100">
            <div class="flex items-center p-2 mb-4 bg-gray-50 rounded-xl">
                <img class="object-cover rounded-lg h-9 w-9 border border-white shadow-sm" src="https://ui-avatars.com/api/?name={{ Auth::user()->username }}&background=0D8ABC&color=fff" alt="avatar" />
                <div class="ms-3 overflow-hidden">
                    <p class="text-sm font-bold text-gray-800 truncate"> {{ Auth::user()->username }}</p>
                    <p class="text-xs text-gray-400 truncate leading-none">Administrator</p>
                </div>
            </div>

                <a href="{{route('logout')}}">
                    <button type="submit" class="mb-3 w-full flex items-center justify-center gap-2 px-4 py-2.5 bg-red-50 text-red-600 text-sm font-bold rounded-xl hover:bg-red-600 hover:text-white transition-all">
                        <span>Keluar</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </a>
            @endauth
        </div>
    </div>
</aside>
