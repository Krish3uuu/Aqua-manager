<x-app-layout title="Business Setup — Aqua Manager" header="Business Setup & Settings">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <x-card title="1. Business Information">
            <form method="POST" action="{{ route('onboarding.business') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700">Business Name</label>
                    <input name="name" value="{{ old('name', $org->name) }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">GSTIN</label>
                        <input name="gstin" value="{{ old('gstin', $org->gstin) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">FSSAI License</label>
                        <input name="fssai_license" value="{{ old('fssai_license', $org->fssai_license) }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">Save Business Info</button>
            </form>
        </x-card>

        <x-card title="2. Financial Year & Invoicing">
            <form method="POST" action="{{ route('onboarding.financial') }}" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700">Financial Year</label>
                    <input name="fy_name" value="2026-27" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Start Date</label>
                        <input type="date" name="fy_start" value="2026-04-01" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">End Date</label>
                        <input type="date" name="fy_end" value="2027-03-31" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    </div>
                </div>
                <button type="submit" class="rounded-lg bg-sky-600 px-4 py-2 text-sm font-medium text-white hover:bg-sky-700">Save Financial Settings</button>
            </form>
        </x-card>
    </div>
</x-app-layout>
