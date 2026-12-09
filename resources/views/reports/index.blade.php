<x-app-layout title="Accounts & Reports — Aqua Manager" header="Profit & Loss and GST Reports">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <x-card title="Profit & Loss ({{ $from }} to {{ $to }})">
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-slate-600">Net Revenue</dt><dd class="font-semibold">₹{{ $pnl['revenue'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-600">Cost of Goods Sold</dt><dd class="font-semibold">₹{{ $pnl['cogs'] }}</dd></div>
                <div class="flex justify-between border-t pt-2"><dt class="font-medium">Gross Profit</dt><dd class="font-bold text-emerald-700">₹{{ $pnl['gross_profit'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-600">Operating Expenses</dt><dd class="font-semibold">₹{{ $pnl['operating_expenses'] }}</dd></div>
                <div class="flex justify-between border-t pt-2"><dt class="font-bold">Net Profit</dt><dd class="font-bold text-sky-700">₹{{ $pnl['net_profit'] }}</dd></div>
            </dl>
        </x-card>

        <x-card title="Sales GST Summary ({{ $from }} to {{ $to }})">
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-slate-600">Taxable Value</dt><dd class="font-semibold">₹{{ $gst['taxable_value'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-600">CGST</dt><dd class="font-semibold">₹{{ $gst['cgst'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-600">SGST</dt><dd class="font-semibold">₹{{ $gst['sgst'] }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-600">IGST</dt><dd class="font-semibold">₹{{ $gst['igst'] }}</dd></div>
                <div class="flex justify-between border-t pt-2"><dt class="font-bold">Total Invoice Value</dt><dd class="font-bold text-sky-700">₹{{ $gst['total_value'] }}</dd></div>
            </dl>
        </x-card>
    </div>
</x-app-layout>
