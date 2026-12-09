<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Aqua Manager' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    @livewireStyles
</head>
<body class="bg-slate-50 text-slate-900 antialiased" x-data="{ sidebarOpen: false, quickAddOpen: false }">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden" style="display:none;"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 transition-transform duration-200 lg:translate-x-0 lg:static lg:inset-auto flex flex-col">
            <div class="h-16 flex items-center justify-between px-4 border-b border-slate-200">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold text-lg text-sky-700">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-sky-600 text-white text-sm">AM</span>
                    <span>Aqua Manager</span>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden p-1 text-slate-500 hover:text-slate-700">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto p-3 space-y-1 text-sm">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-sky-50 text-sky-700 font-medium' : 'text-slate-700 hover:bg-slate-100' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4"></i> Dashboard
                </a>
                @if(auth()->user()?->hasPermission('customers.manage'))
                <a href="{{ route('customers.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('customers.*') ? 'bg-sky-50 text-sky-700 font-medium' : 'text-slate-700 hover:bg-slate-100' }}">
                    <i data-lucide="users" class="w-4 h-4"></i> Customers
                </a>
                @endif
                @if(auth()->user()?->hasPermission('inventory.manage'))
                <a href="{{ route('products.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('products.*') ? 'bg-sky-50 text-sky-700 font-medium' : 'text-slate-700 hover:bg-slate-100' }}">
                    <i data-lucide="package" class="w-4 h-4"></i> Products &amp; Materials
                </a>
                @endif
                @if(auth()->user()?->hasPermission('suppliers.manage'))
                <a href="{{ route('suppliers.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('suppliers.*') ? 'bg-sky-50 text-sky-700 font-medium' : 'text-slate-700 hover:bg-slate-100' }}">
                    <i data-lucide="truck" class="w-4 h-4"></i> Suppliers
                </a>
                @endif
                @if(auth()->user()?->hasPermission('purchases.create'))
                <a href="{{ route('purchases.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('purchases.*') ? 'bg-sky-50 text-sky-700 font-medium' : 'text-slate-700 hover:bg-slate-100' }}">
                    <i data-lucide="shopping-cart" class="w-4 h-4"></i> Purchases
                </a>
                @endif
                @if(auth()->user()?->hasPermission('production.manage'))
                <a href="{{ route('production.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('production.*') ? 'bg-sky-50 text-sky-700 font-medium' : 'text-slate-700 hover:bg-slate-100' }}">
                    <i data-lucide="factory" class="w-4 h-4"></i> Production
                </a>
                @endif
                @if(auth()->user()?->hasPermission('sales.view'))
                <a href="{{ route('sales.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('sales.*') ? 'bg-sky-50 text-sky-700 font-medium' : 'text-slate-700 hover:bg-slate-100' }}">
                    <i data-lucide="receipt" class="w-4 h-4"></i> Sales Invoices
                </a>
                @endif
                @if(auth()->user()?->hasPermission('payments.manage'))
                <a href="{{ route('payments.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('payments.*') ? 'bg-sky-50 text-sky-700 font-medium' : 'text-slate-700 hover:bg-slate-100' }}">
                    <i data-lucide="wallet" class="w-4 h-4"></i> Payments
                </a>
                @endif
                @if(auth()->user()?->hasPermission('inventory.manage'))
                <a href="{{ route('jars.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('jars.*') ? 'bg-sky-50 text-sky-700 font-medium' : 'text-slate-700 hover:bg-slate-100' }}">
                    <i data-lucide="droplets" class="w-4 h-4"></i> Jar Management
                </a>
                @endif
                @if(auth()->user()?->hasPermission('expenses.view'))
                <a href="{{ route('expenses.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('expenses.*') ? 'bg-sky-50 text-sky-700 font-medium' : 'text-slate-700 hover:bg-slate-100' }}">
                    <i data-lucide="banknote" class="w-4 h-4"></i> Expenses
                </a>
                @endif
                @if(auth()->user()?->hasPermission('reports.pnl'))
                <a href="{{ route('reports.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('reports.*') ? 'bg-sky-50 text-sky-700 font-medium' : 'text-slate-700 hover:bg-slate-100' }}">
                    <i data-lucide="bar-chart-3" class="w-4 h-4"></i> Accounts &amp; Reports
                </a>
                @endif
                @if(auth()->user()?->hasPermission('users.manage'))
                <a href="{{ route('users.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('users.*') ? 'bg-sky-50 text-sky-700 font-medium' : 'text-slate-700 hover:bg-slate-100' }}">
                    <i data-lucide="user-check" class="w-4 h-4"></i> Users &amp; Accountant
                </a>
                @endif
                @if(auth()->user()?->hasPermission('settings.manage'))
                <a href="{{ route('onboarding.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg {{ request()->routeIs('onboarding.*') ? 'bg-sky-50 text-sky-700 font-medium' : 'text-slate-700 hover:bg-slate-100' }}">
                    <i data-lucide="settings" class="w-4 h-4"></i> Business Setup &amp; Settings
                </a>
                @endif
            </nav>

            <div class="p-3 border-t border-slate-200 text-xs text-slate-500">
                <div class="font-medium text-slate-700 truncate">{{ auth()->user()?->name }}</div>
                <div class="truncate">{{ auth()->user()?->currentRole()?->name ?? 'User' }}</div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0 pb-16 lg:pb-0">
            <!-- Top Bar -->
            <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 lg:px-6">
                <div class="flex items-center gap-3">
                    <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <h1 class="text-base sm:text-lg font-semibold text-slate-800 truncate">{{ $header ?? 'Dashboard' }}</h1>
                </div>

                <div class="flex items-center gap-3">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-sm text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg">
                            <i data-lucide="log-out" class="w-4 h-4"></i>
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 lg:p-6">
                @if(session('status'))
                    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif
                {{ $slot }}
            </main>
        </div>
    </div>

    <!-- Mobile Bottom Navigation -->
    <nav class="fixed bottom-0 inset-x-0 z-40 bg-white border-t border-slate-200 flex items-center justify-around h-14 lg:hidden text-xs text-slate-600">
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-0.5 text-sky-700">
            <i data-lucide="home" class="w-5 h-5"></i><span>Home</span>
        </a>
        <a href="#" class="flex flex-col items-center gap-0.5">
            <i data-lucide="receipt" class="w-5 h-5"></i><span>Sales</span>
        </a>
        <button @click="quickAddOpen = !quickAddOpen" class="flex items-center justify-center w-10 h-10 -mt-4 rounded-full bg-sky-600 text-white shadow-md">
            <i data-lucide="plus" class="w-5 h-5"></i>
        </button>
        <a href="#" class="flex flex-col items-center gap-0.5">
            <i data-lucide="boxes" class="w-5 h-5"></i><span>Inventory</span>
        </a>
        <button @click="sidebarOpen = true" class="flex flex-col items-center gap-0.5">
            <i data-lucide="more-horizontal" class="w-5 h-5"></i><span>More</span>
        </button>
    </nav>

    @livewireScripts
    <script>lucide.createIcons();</script>
</body>
</html>
