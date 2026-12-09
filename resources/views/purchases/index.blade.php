<x-app-layout title="Purchases — Aqua Manager" header="Purchase Bills">
    <x-card title="Purchase Bills">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-slate-200 text-slate-500">
                    <tr>
                        <th class="py-2">Bill #</th>
                        <th class="py-2">Supplier</th>
                        <th class="py-2">Date</th>
                        <th class="py-2">Total</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($purchases as $purchase)
                        <tr>
                            <td class="py-2.5 font-medium">{{ $purchase->bill_number }}</td>
                            <td class="py-2.5">{{ $purchase->supplier?->name ?? '—' }}</td>
                            <td class="py-2.5">{{ $purchase->purchase_date?->format('d M Y') }}</td>
                            <td class="py-2.5">₹{{ number_format((float) $purchase->grand_total, 2) }}</td>
                            <td class="py-2.5"><x-badge :color="$purchase->status === 'posted' ? 'green' : 'amber'">{{ ucfirst($purchase->status) }}</x-badge></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-slate-400">No purchase bills yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $purchases->links() }}</div>
    </x-card>
</x-app-layout>
