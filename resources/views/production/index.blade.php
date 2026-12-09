<x-app-layout title="Production — Aqua Manager" header="Manufacturing & Production">
    <x-card title="Production Batches">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-slate-200 text-slate-500">
                    <tr>
                        <th class="py-2">Batch #</th>
                        <th class="py-2">Product</th>
                        <th class="py-2">Date</th>
                        <th class="py-2">Produced Qty</th>
                        <th class="py-2">Unit Cost</th>
                        <th class="py-2">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($batches as $batch)
                        <tr>
                            <td class="py-2.5 font-medium">{{ $batch->batch_number }}</td>
                            <td class="py-2.5">{{ $batch->product?->name ?? '—' }}</td>
                            <td class="py-2.5">{{ $batch->production_date?->format('d M Y') }}</td>
                            <td class="py-2.5">{{ number_format((float) $batch->produced_quantity, 2) }}</td>
                            <td class="py-2.5">₹{{ number_format((float) $batch->unit_cost, 2) }}</td>
                            <td class="py-2.5"><x-badge :color="$batch->status === 'posted' ? 'green' : 'amber'">{{ ucfirst($batch->status) }}</x-badge></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-6 text-center text-slate-400">No production batches yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $batches->links() }}</div>
    </x-card>
</x-app-layout>
