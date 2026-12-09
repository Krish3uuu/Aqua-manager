<?php

namespace App\Http\Controllers;

use App\Models\FinancialYear;
use App\Models\OrganizationSetting;
use App\Models\PaymentAccount;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OnboardingController extends Controller
{
    public function index(Request $request): View
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $settings = $org->settings()->pluck('value', 'key');
        $warehouses = $org->warehouses;
        $paymentAccounts = $org->paymentAccounts;
        $financialYears = $org->financialYears;

        return view('onboarding.index', compact('org', 'settings', 'warehouses', 'paymentAccounts', 'financialYears'));
    }

    public function saveBusinessInfo(Request $request): RedirectResponse
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'owner_name' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
            'state' => ['nullable', 'string', 'max:100'],
            'pin_code' => ['nullable', 'string', 'max:15'],
            'gstin' => ['nullable', 'string', 'max:20'],
            'pan' => ['nullable', 'string', 'max:15'],
            'fssai_license' => ['nullable', 'string', 'max:50'],
        ]);

        $org->update($validated);

        return back()->with('status', 'Business information saved.');
    }

    public function saveFinancialSettings(Request $request): RedirectResponse
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $validated = $request->validate([
            'fy_name' => ['required', 'string', 'max:30'],
            'fy_start' => ['required', 'date'],
            'fy_end' => ['required', 'date', 'after:fy_start'],
            'invoice_prefix' => ['nullable', 'string', 'max:20'],
        ]);

        DB::transaction(function () use ($org, $validated) {
            FinancialYear::updateOrCreate(
                ['organization_id' => $org->id, 'name' => $validated['fy_name']],
                [
                    'start_date' => $validated['fy_start'],
                    'end_date' => $validated['fy_end'],
                    'is_current' => true,
                ]
            );

            if (! empty($validated['invoice_prefix'])) {
                OrganizationSetting::updateOrCreate(
                    ['organization_id' => $org->id, 'key' => 'invoice_prefix'],
                    ['value' => $validated['invoice_prefix']]
                );
            }
        });

        return back()->with('status', 'Financial settings saved.');
    }

    public function addWarehouse(Request $request): RedirectResponse
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:general,factory,raw_material,finished_goods'],
        ]);

        Warehouse::create([
            'organization_id' => $org->id,
            'name' => $validated['name'],
            'type' => $validated['type'],
            'is_default' => $org->warehouses()->count() === 0,
        ]);

        return back()->with('status', 'Warehouse added.');
    }

    public function addPaymentAccount(Request $request): RedirectResponse
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'account_type' => ['required', 'in:cash,bank,upi,other'],
            'opening_balance' => ['nullable', 'numeric', 'min:0'],
        ]);

        PaymentAccount::create([
            'organization_id' => $org->id,
            'name' => $validated['name'],
            'account_type' => $validated['account_type'],
            'opening_balance' => $validated['opening_balance'] ?? 0,
            'is_default' => $org->paymentAccounts()->count() === 0,
        ]);

        return back()->with('status', 'Payment account added.');
    }
}
