<x-app-layout title="Customers — Aqua Manager" header="Customers">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-card title="Add Customer">
            <form method="POST" action="{{ route('customers.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700">Customer Name</label>
                    <input name="name" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Type</label>
                    <select name="customer_type" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="distributor">Distributor</option>
                        <option value="wholesaler">Wholesaler</option>
                        <option value="retailer">Retailer</option>
                        <option value="hotel">Hotel</option>
                        <option value="corporate">Corporate</option>
                        <option value="individual">Individual</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Phone</label>
                    <input name="phone" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">GSTIN</label>
                    <input name="gstin" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="w-full rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">Add Customer</button>
            </form>
        </x-card>

        <div class="lg:col-span-2">
            <x-card title="Customer List">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b border-slate-200 text-slate-500">
                            <tr>
                                <th class="py-2">Name</th>
                                <th class="py-2">Type</th>
                                <th class="py-2">Phone</th>
                                <th class="py-2">GSTIN</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($customers as $customer)
                                <tr>
                                    <td class="py-2.5 font-medium">{{ $customer->name }}</td>
                                    <td class="py-2.5 capitalize">{{ $customer->customer_type }}</td>
                                    <td class="py-2.5">{{ $customer->phone ?? '—' }}</td>
                                    <td class="py-2.5">{{ $customer->gstin ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-6 text-center text-slate-400">No customers yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $customers->links() }}</div>
            </x-card>
        </div>
    </div>
</x-app-layout>
