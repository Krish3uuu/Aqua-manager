<x-app-layout title="Sales Invoices — Aqua Manager" header="Sales Invoices">
    <x-card title="Sales Invoices">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-slate-200 text-slate-500">
                    <tr>
                        <th class="py-2">Invoice #</th>
                        <th class="py-2">Customer</th>
                        <th class="py-2">Date</th>
                        <th class="py-2">Grand Total</th>
                        <th class="py-2">Payment Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($invoices as $invoice)
                        <tr>
                            <td class="py-2.5 font-medium">{{ $invoice->invoice_number }}</td>
                            <td class="py-2.5">{{ $invoice->customer?->name ?? '—' }}</td>
                            <td class="py-2.5">{{ $invoice->invoice_date?->format('d M Y') }}</td>
                            <td class="py-2.5">₹{{ number_format((float) $invoice->grand_total, 2) }}</td>
                            <td class="py-2.5"><x-badge :color="$invoice->payment_status === 'paid' ? 'green' : 'amber'">{{ ucfirst($invoice->payment_status) }}</x-badge></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-slate-400">No sales invoices yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $invoices->links() }}</div>
    </x-card>
</x-app-layout>
