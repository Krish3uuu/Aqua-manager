<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $expenses = Expense::where('organization_id', $org->id)->latest()->paginate(20);
        $categories = ExpenseCategory::where('organization_id', $org->id)->get();

        return view('expenses.index', compact('expenses', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $validated = $request->validate([
            'expense_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
        ]);

        $category = ExpenseCategory::firstOrCreate(
            ['organization_id' => $org->id, 'name' => 'General Expense']
        );

        $count = Expense::where('organization_id', $org->id)->count() + 1;

        Expense::create([
            'organization_id' => $org->id,
            'expense_category_id' => $category->id,
            'expense_number' => 'EXP-'.str_pad((string) $count, 4, '0', STR_PAD_LEFT),
            'expense_date' => $validated['expense_date'],
            'description' => $validated['description'],
            'amount' => $validated['amount'],
            'total_amount' => $validated['amount'],
            'status' => 'posted',
            'created_by' => $request->user()->id,
        ]);

        return back()->with('status', 'Expense recorded.');
    }
}
