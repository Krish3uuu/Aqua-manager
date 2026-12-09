<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $payments = Payment::where('organization_id', $org->id)
            ->latest()
            ->paginate(20);

        return view('payments.index', compact('payments'));
    }
}
