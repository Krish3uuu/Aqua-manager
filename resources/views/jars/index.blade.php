<x-app-layout title="Jar Management — Aqua Manager" header="Returnable Jar Management">
    <x-card title="Jar Movements">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-slate-200 text-slate-500">
                    <tr>
                        <th class="py-2">Date</th>
                        <th class="py-2">Movement</th>
                        <th class="py-2">Quantity</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($movements as $mov)
                        <tr>
                            <td class="py-2.5">{{ $mov->movement_date?->format('d M Y') }}</td>
                            <td class="py-2.5 capitalize">{{ $mov->movement_type }}</td>
                            <td class="py-2.5">{{ $mov->quantity }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-6 text-center text-slate-400">No jar movements yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $movements->links() }}</div>
    </x-card>
</x-app-layout>
