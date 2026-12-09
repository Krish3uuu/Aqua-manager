<?php

namespace App\Http\Controllers;

use App\Models\SalesInvoice;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SalesInvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $invoices = SalesInvoice::where('organization_id', $org->id)
            ->with('customer')
            ->latest()
            ->paginate(20);

        return view('sales.index', compact('invoices'));
    }
}
