<x-app-layout title="Products & Materials — Aqua Manager" header="Products & Raw Materials">
    <x-card title="Product Catalog">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-slate-200 text-slate-500">
                    <tr>
                        <th class="py-2">Name</th>
                        <th class="py-2">Type</th>
                        <th class="py-2">Unit</th>
                        <th class="py-2">Purchase Price</th>
                        <th class="py-2">Selling Price</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($products as $product)
                        <tr>
                            <td class="py-2.5 font-medium">{{ $product->name }}</td>
                            <td class="py-2.5 capitalize">{{ str_replace('_', ' ', $product->product_type) }}</td>
                            <td class="py-2.5">{{ $product->unit?->short_name ?? '—' }}</td>
                            <td class="py-2.5">₹{{ number_format((float) $product->purchase_price, 2) }}</td>
                            <td class="py-2.5">₹{{ number_format((float) $product->selling_price, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-slate-400">No products yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $products->links() }}</div>
    </x-card>
</x-app-layout>
