<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $customers = Customer::where('organization_id', $org->id)->latest()->paginate(20);

        return view('customers.index', compact('customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'customer_type' => ['required', 'in:distributor,wholesaler,retailer,hotel,restaurant,corporate,individual,other'],
            'phone' => ['nullable', 'string', 'max:30'],
            'gstin' => ['nullable', 'string', 'max:20'],
            'state' => ['nullable', 'string', 'max:100'],
        ]);

        Customer::create([...$validated, 'organization_id' => $org->id]);

        return back()->with('status', 'Customer created.');
    }
}
