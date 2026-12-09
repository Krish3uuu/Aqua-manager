<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\OrganizationUser;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class InvitationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'role_slug' => ['required', 'in:staff,ca'],
        ]);

        $role = Role::where('slug', $validated['role_slug'])->firstOrFail();

        $invitation = Invitation::create([
            'organization_id' => $org->id,
            'role_id' => $role->id,
            'invited_by' => $request->user()->id,
            'name' => $validated['name'],
            'email' => $validated['email'],
            'token' => Str::random(64),
            'expires_at' => now()->addDays(7),
        ]);

        return back()->with('status', "Invitation created for {$invitation->email}.");
    }

    public function showAccept(string $token): View
    {
        $invitation = Invitation::where('token', $token)
            ->whereNull('accepted_at')
            ->with(['organization', 'role'])
            ->firstOrFail();

        abort_if($invitation->isExpired(), 410, 'This invitation has expired.');

        return view('auth.accept-invitation', compact('invitation'));
    }

    public function accept(Request $request, string $token): RedirectResponse
    {
        $invitation = Invitation::where('token', $token)
            ->whereNull('accepted_at')
            ->firstOrFail();

        abort_if($invitation->isExpired(), 410, 'This invitation has expired.');

        $validated = $request->validate([
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($invitation, $validated) {
            $user = User::firstOrCreate(
                ['email' => $invitation->email],
                [
                    'name' => $invitation->name,
                    'password' => Hash::make($validated['password']),
                ]
            );

            OrganizationUser::updateOrCreate(
                [
                    'organization_id' => $invitation->organization_id,
                    'user_id' => $user->id,
                ],
                [
                    'role_id' => $invitation->role_id,
                    'is_active' => true,
                ]
            );

            $invitation->update(['accepted_at' => now()]);

            return $user;
        });

        Auth::login($user);
        session(['current_organization_id' => $invitation->organization_id]);

        return redirect()->route('dashboard')->with('status', 'Welcome to '.$invitation->organization->name);
    }
}
