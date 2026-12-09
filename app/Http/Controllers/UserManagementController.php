<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\OrganizationUser;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $members = OrganizationUser::where('organization_id', $org->id)
            ->with(['user', 'role'])
            ->get();

        $invitations = Invitation::where('organization_id', $org->id)
            ->whereNull('accepted_at')
            ->with('role')
            ->latest()
            ->get();

        return view('users.index', compact('members', 'invitations'));
    }
}
