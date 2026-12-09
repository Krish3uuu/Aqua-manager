<?php

namespace App\Http\Controllers;

use App\Models\JarDeposit;
use App\Models\JarMovement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JarController extends Controller
{
    public function index(Request $request): View
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $movements = JarMovement::where('organization_id', $org->id)->latest()->paginate(20);
        $deposits = JarDeposit::where('organization_id', $org->id)->get();

        return view('jars.index', compact('movements', 'deposits'));
    }
}
