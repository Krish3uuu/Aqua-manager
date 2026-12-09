<x-app-layout title="Dashboard — Aqua Manager" header="Business Dashboard">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-card>
            <div class="text-xs font-medium text-slate-500">Today's Sales</div>
            <div class="mt-1 text-2xl font-bold text-slate-900">₹{{ $metrics['today_sales'] ?? '0.00' }}</div>
        </x-card>
        <x-card>
            <div class="text-xs font-medium text-slate-500">Monthly Sales</div>
            <div class="mt-1 text-2xl font-bold text-emerald-700">₹{{ $metrics['monthly_sales'] ?? '0.00' }}</div>
        </x-card>
        <x-card>
            <div class="text-xs font-medium text-slate-500">Customer Outstanding</div>
            <div class="mt-1 text-2xl font-bold text-amber-700">₹{{ $metrics['customer_outstanding'] ?? '0.00' }}</div>
        </x-card>
        <x-card>
            <div class="text-xs font-medium text-slate-500">Stock Valuation</div>
            <div class="mt-1 text-2xl font-bold text-sky-700">₹{{ $metrics['stock_valuation'] ?? '0.00' }}</div>
        </x-card>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <x-card>
            <div class="text-xs font-medium text-slate-500">Monthly Purchases</div>
            <div class="mt-1 text-xl font-semibold text-slate-800">₹{{ $metrics['monthly_purchases'] ?? '0.00' }}</div>
        </x-card>
        <x-card>
            <div class="text-xs font-medium text-slate-500">Supplier Outstanding</div>
            <div class="mt-1 text-xl font-semibold text-red-700">₹{{ $metrics['supplier_outstanding'] ?? '0.00' }}</div>
        </x-card>
        <x-card>
            <div class="text-xs font-medium text-slate-500">Monthly Expenses</div>
            <div class="mt-1 text-xl font-semibold text-slate-800">₹{{ $metrics['monthly_expenses'] ?? '0.00' }}</div>
        </x-card>
    </div>
</x-app-layout>
