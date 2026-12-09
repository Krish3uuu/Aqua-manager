<x-guest-layout title="Accept Invitation — Aqua Manager">
    <p class="text-sm text-slate-600 mb-4 text-center">
        You have been invited to join <strong>{{ $invitation->organization->name }}</strong> as
        <strong>{{ $invitation->role->name }}</strong>.
    </p>
    <form method="POST" action="{{ route('invitations.accept.post', $invitation->token) }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Set Password</label>
            <input name="password" type="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Confirm Password</label>
            <input name="password_confirmation" type="password" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <button type="submit" class="w-full rounded-lg bg-sky-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-sky-700">
            Accept & Continue
        </button>
    </form>
</x-guest-layout>
