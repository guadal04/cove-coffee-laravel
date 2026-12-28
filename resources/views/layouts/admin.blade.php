<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Cove Coffee') — Cove Coffee</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen">
        <div x-data="{ sidebarOpen: false, collapsed: false }" class="min-h-screen">
            <div
                x-show="sidebarOpen"
                x-transition.opacity
                @click="sidebarOpen = false"
                class="fixed inset-0 z-40 bg-coffee-950/40 lg:hidden"
                x-cloak
            ></div>

            <aside
                class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-coffee-100 bg-white transition-all duration-200 lg:translate-x-0"
                :class="(sidebarOpen ? 'translate-x-0' : '-translate-x-full') + ' ' + (collapsed ? 'lg:w-20' : 'lg:w-64')"
            >
                <div class="flex h-20 items-center justify-between px-6">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <span class="grid size-10 place-items-center rounded-xl bg-coffee-900 text-white">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path d="M4 7h12v5a6 6 0 0 1-6 6H10a6 6 0 0 1-6-6V7Z"/>
                                <path d="M16 9h2a3 3 0 0 1 0 6h-2"/>
                                <path d="M7 4c0-1 1-1.5 1-2M12 4c0-1 1-1.5 1-2"/>
                            </svg>
                        </span>
                        <span x-show="!collapsed" x-transition.opacity>
                            <span class="block font-semibold leading-tight text-coffee-950">Cove Coffee</span>
                            <span class="block text-xs text-stone-400">Admin Portal</span>
                        </span>
                    </a>
                    <button type="button" @click="sidebarOpen = false" class="grid size-9 place-items-center rounded-lg text-stone-500 lg:hidden" aria-label="Close navigation">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg>
                    </button>
                </div>

                <nav class="flex-1 px-4 py-4">
                    <p class="mb-3 px-3 text-[11px] font-semibold uppercase tracking-[0.16em] text-stone-400">Management</p>
                    <div class="space-y-1">
                        @foreach([
                            ['Dashboard', 'dashboard', 'dashboard'],
                            ['Orders', 'orders', 'orders'],
                            ['Products', 'products', 'products'],
                            ['Categories', 'categories', 'categories'],
                            ['Customers', 'customers', 'customers'],
                            ['Delivery Management', 'delivery', 'delivery'],
                            ['Payments', 'payments', 'payments'],
                            ['Sales Reports', 'reports', 'reports'],
                            ['Settings', 'settings', 'settings'],
                        ] as $item)
                            @php($active = $item[1] === 'dashboard' ? request()->routeIs('dashboard') : request()->route('section') === $item[1])
                            <a
                                href="{{ $item[1] === 'dashboard' ? route('dashboard') : route('admin.section', ['section' => $item[1]]) }}"
                                title="{{ $item[0] }}"
                                class="{{ $active ? 'bg-coffee-900 text-white shadow-sm' : 'text-stone-600 hover:bg-coffee-50 hover:text-coffee-900' }} flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors"
                            >
                                <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                    @if($item[2] === 'dashboard')
                                        <rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>
                                    @elseif($item[2] === 'orders')
                                        <path d="M6 3h12v18H6z"/><path d="M9 8h6M9 12h6M9 16h4"/>
                                    @elseif($item[2] === 'products')
                                        <path d="m4 7 8-4 8 4-8 4-8-4Z"/><path d="m4 7 8 4 8-4v10l-8 4-8-4V7Z"/><path d="M12 11v10"/>
                                    @elseif($item[2] === 'categories')
                                        <rect x="3" y="3" width="7" height="7" rx="2"/><rect x="14" y="3" width="7" height="7" rx="2"/><rect x="3" y="14" width="7" height="7" rx="2"/><rect x="14" y="14" width="7" height="7" rx="2"/>
                                    @elseif($item[2] === 'customers')
                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                                    @elseif($item[2] === 'delivery')
                                        <path d="M3 6h11v11H3zM14 10h4l3 3v4h-7z"/><circle cx="7" cy="18" r="2"/><circle cx="18" cy="18" r="2"/>
                                    @elseif($item[2] === 'payments')
                                        <rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>
                                    @elseif($item[2] === 'reports')
                                        <path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>
                                    @else
                                        <circle cx="12" cy="12" r="3"/><path d="M19.4 15a2 2 0 0 0 .4 2.2l.1.1-1.8 1.8-.1-.1a2 2 0 0 0-2.2-.4 2 2 0 0 0-1.2 1.8V20h-4v-.1a2 2 0 0 0-1.2-1.8 2 2 0 0 0-2.2.4l-.1.1-1.8-1.8.1-.1a2 2 0 0 0 .4-2.2A2 2 0 0 0 3 13.2H3v-4h.1a2 2 0 0 0 1.8-1.2 2 2 0 0 0-.4-2.2l-.1-.1L6.2 4l.1.1a2 2 0 0 0 2.2.4A2 2 0 0 0 9.7 3H14v.1a2 2 0 0 0 1.2 1.8 2 2 0 0 0 2.2-.4l.1-.1 1.8 1.8-.1.1a2 2 0 0 0-.4 2.2 2 2 0 0 0 1.8 1.2H21v4h-.1a2 2 0 0 0-1.5 1.3Z"/>
                                    @endif
                                </svg>
                                <span x-show="!collapsed" x-transition.opacity>{{ $item[0] }}</span>
                            </a>
                        @endforeach
                    </div>
                </nav>

                <div class="border-t border-coffee-100 p-4">
                    <button type="button" class="flex w-full items-center gap-3 rounded-xl px-2 py-2 text-left hover:bg-coffee-50">
                        <span class="grid size-10 place-items-center rounded-full bg-coffee-100 text-sm font-semibold text-coffee-900">AM</span>
                        <span x-show="!collapsed" class="min-w-0 flex-1">
                            <span class="block truncate text-sm font-semibold text-coffee-950">Alex Morgan</span>
                            <span class="block truncate text-xs text-stone-400">Administrator</span>
                        </span>
                        <svg class="size-4 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                    </button>
                </div>
            </aside>

            <div class="transition-all duration-200" :class="collapsed ? 'lg:pl-20' : 'lg:pl-64'">
                <header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-coffee-100 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        <button type="button" @click="sidebarOpen = true" class="grid size-10 place-items-center rounded-xl border border-coffee-100 text-coffee-900 lg:hidden" aria-label="Open navigation">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                        </button>
                        <button type="button" @click="collapsed = !collapsed" class="hidden size-10 place-items-center rounded-xl border border-coffee-100 text-coffee-900 hover:bg-coffee-50 lg:grid" aria-label="Collapse navigation">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m15 18-6-6 6-6"/><path d="M4 4v16"/></svg>
                        </button>
                        <div>
                            <p class="text-xs font-medium text-stone-400">{{ now()->format('l, F j, Y') }}</p>
                            <h1 class="text-lg font-semibold text-coffee-950 sm:text-xl">@yield('heading', 'Dashboard')</h1>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" class="grid size-10 place-items-center rounded-xl border border-coffee-100 text-stone-500 hover:bg-coffee-50" aria-label="Notifications">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4"/></svg>
                        </button>
                        <span class="hidden rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 sm:inline">Sample data</span>
                    </div>
                </header>

                <main class="px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                    {{ $slot ?? '' }}
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
