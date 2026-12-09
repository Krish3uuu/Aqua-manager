<x-app-layout title="Payments — Aqua Manager" header="Payments & Advances">
    <x-card title="Payment Transactions">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-slate-200 text-slate-500">
                    <tr>
                        <th class="py-2">Payment #</th>
                        <th class="py-2">Type</th>
                        <th class="py-2">Date</th>
                        <th class="py-2">Method</th>
                        <th class="py-2">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($payments as $payment)
                        <tr>
                            <td class="py-2.5 font-medium">{{ $payment->payment_number }}</td>
                            <td class="py-2.5 capitalize">{{ str_replace('_', ' ', $payment->payment_type) }}</td>
                            <td class="py-2.5">{{ $payment->payment_date?->format('d M Y') }}</td>
                            <td class="py-2.5 uppercase">{{ $payment->payment_method }}</td>
                            <td class="py-2.5">₹{{ number_format((float) $payment->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-slate-400">No payments recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $payments->links() }}</div>
    </x-card>
</x-app-layout>
