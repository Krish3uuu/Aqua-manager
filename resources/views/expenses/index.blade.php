<x-app-layout title="Expenses — Aqua Manager" header="Expenses">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-card title="Record Expense">
            <form method="POST" action="{{ route('expenses.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700">Date</label>
                    <input type="date" name="expense_date" value="{{ now()->toDateString() }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Description</label>
                    <input name="description" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Amount (₹)</label>
                    <input type="number" step="0.01" name="amount" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="w-full rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">Record Expense</button>
            </form>
        </x-card>

        <div class="lg:col-span-2">
            <x-card title="Expense Register">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b border-slate-200 text-slate-500">
                            <tr>
                                <th class="py-2">Expense #</th>
                                <th class="py-2">Date</th>
                                <th class="py-2">Description</th>
                                <th class="py-2">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($expenses as $expense)
                                <tr>
                                    <td class="py-2.5 font-medium">{{ $expense->expense_number }}</td>
                                    <td class="py-2.5">{{ $expense->expense_date?->format('d M Y') }}</td>
                                    <td class="py-2.5">{{ $expense->description }}</td>
                                    <td class="py-2.5">₹{{ number_format((float) $expense->total_amount, 2) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-6 text-center text-slate-400">No expenses recorded yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $expenses->links() }}</div>
            </x-card>
        </div>
    </div>
</x-app-layout>
