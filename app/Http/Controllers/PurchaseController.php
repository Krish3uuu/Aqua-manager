<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Services\Purchase\PurchaseService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    public function index(Request $request): View
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $purchases = Purchase::where('organization_id', $org->id)
            ->with(['supplier', 'warehouse'])
            ->latest()
            ->paginate(20);

        return view('purchases.index', compact('purchases'));
    }

    public function post(Request $request, Purchase $purchase, PurchaseService $purchaseService): RedirectResponse
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org && $purchase->organization_id === $org->id, 403);

        $purchaseService->postPurchase($purchase, $request->user()->id);

        return back()->with('status', "Purchase {$purchase->bill_number} posted.");
    }
}
