<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\InventoryBalance;
use App\Models\Purchase;
use App\Models\SalesInvoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        $todaySales = SalesInvoice::where('organization_id', $org->id)
            ->where('status', 'posted')
            ->whereDate('invoice_date', $today)
            ->sum('grand_total');

        $monthlySales = SalesInvoice::where('organization_id', $org->id)
            ->where('status', 'posted')
            ->whereBetween('invoice_date', [$monthStart, $monthEnd])
            ->sum('grand_total');

        $monthlyPurchases = Purchase::where('organization_id', $org->id)
            ->where('status', 'posted')
            ->whereBetween('purchase_date', [$monthStart, $monthEnd])
            ->sum('grand_total');

        $customerOutstanding = SalesInvoice::where('organization_id', $org->id)
            ->where('status', 'posted')
            ->sum(DB::raw('grand_total - paid_amount'));

        $supplierOutstanding = Purchase::where('organization_id', $org->id)
            ->where('status', 'posted')
            ->sum(DB::raw('grand_total - paid_amount'));

        $monthlyExpenses = Expense::where('organization_id', $org->id)
            ->where('status', 'posted')
            ->whereBetween('expense_date', [$monthStart, $monthEnd])
            ->sum('total_amount');

        $stockValuation = InventoryBalance::where('organization_id', $org->id)
            ->sum('total_value');

        return view('dashboard', [
            'metrics' => [
                'today_sales' => number_format((float) $todaySales, 2),
                'monthly_sales' => number_format((float) $monthlySales, 2),
                'monthly_purchases' => number_format((float) $monthlyPurchases, 2),
                'customer_outstanding' => number_format((float) $customerOutstanding, 2),
                'supplier_outstanding' => number_format((float) $supplierOutstanding, 2),
                'monthly_expenses' => number_format((float) $monthlyExpenses, 2),
                'stock_valuation' => number_format((float) $stockValuation, 2),
            ],
        ]);
    }
}
