<x-app-layout title="Users & Accountant — Aqua Manager" header="Users & Chartered Accountant">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <x-card title="Invite Staff or CA">
            <form method="POST" action="{{ route('invitations.store') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700">Name</label>
                    <input name="name" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Role</label>
                    <select name="role_slug" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="ca">Chartered Accountant (Read-Only)</option>
                        <option value="staff">Staff</option>
                    </select>
                </div>
                <button type="submit" class="w-full rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">Send Invitation</button>
            </form>
        </x-card>

        <div class="lg:col-span-2">
            <x-card title="Team Members">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b border-slate-200 text-slate-500">
                            <tr>
                                <th class="py-2">Name</th>
                                <th class="py-2">Email</th>
                                <th class="py-2">Role</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($members as $member)
                                <tr>
                                    <td class="py-2.5 font-medium">{{ $member->user?->name }}</td>
                                    <td class="py-2.5">{{ $member->user?->email }}</td>
                                    <td class="py-2.5"><x-badge color="blue">{{ $member->role?->name }}</x-badge></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>
    </div>
</x-app-layout>
