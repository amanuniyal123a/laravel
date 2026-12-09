<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-100 flex flex-col transform -translate-x-full transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:inset-auto">

    {{-- Brand --}}
    <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800">
        <a href="{{ url('/dashboard') }}" class="text-lg font-semibold tracking-tight text-white">
            {{ config('app.name', 'Laravel') }}
        </a>
        <button type="button" onclick="toggleSidebar()" class="lg:hidden text-slate-400 hover:text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Navigation Links --}}
    <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        @php
            $navItems = [
                ['label' => 'Dashboard', 'url' => url('/dashboard'), 'active' => request()->is('dashboard')],
                ['label' => 'Leads', 'url' => url('/leads'), 'active' => request()->is('leads')],
                 
            ];
        @endphp

        @foreach ($navItems as $item)
            <a href="{{ $item['url'] }}"
               class="flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-colors {{ $item['active'] ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>

    {{-- Sidebar Footer --}}
    <div class="p-4 border-t border-slate-800 text-xs text-slate-400">
        Signed in as <span class="text-slate-200 font-medium">{{ auth()->user()->name ?? 'Guest' }}</span>
    </div>
</aside>