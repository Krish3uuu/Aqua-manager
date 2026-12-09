<x-app-layout title="Suppliers — Aqua Manager" header="Suppliers">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-card title="Add Supplier">
            <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700">Supplier Name</label>
                    <input name="name" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Phone</label>
                    <input name="phone" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">GSTIN</label>
                    <input name="gstin" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="w-full rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">Add Supplier</button>
            </form>
        </x-card>

        <div class="lg:col-span-2">
            <x-card title="Supplier List">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b border-slate-200 text-slate-500">
                            <tr>
                                <th class="py-2">Name</th>
                                <th class="py-2">Phone</th>
                                <th class="py-2">GSTIN</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($suppliers as $supplier)
                                <tr>
                                    <td class="py-2.5 font-medium">{{ $supplier->name }}</td>
                                    <td class="py-2.5">{{ $supplier->phone ?? '—' }}</td>
                                    <td class="py-2.5">{{ $supplier->gstin ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-6 text-center text-slate-400">No suppliers yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $suppliers->links() }}</div>
            </x-card>
        </div>
    </div>
</x-app-layout>
