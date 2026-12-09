<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $products = Product::where('organization_id', $org->id)
            ->with(['category', 'unit', 'taxRate'])
            ->latest()
            ->paginate(20);

        return view('products.index', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'product_type' => ['required', 'in:raw_material,finished_product,packaging_material,returnable_container,consumable,trading_product'],
            'unit_id' => ['required', 'exists:units,id'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'hsn_code' => ['nullable', 'string', 'max:20'],
            'sku' => ['nullable', 'string', 'max:60'],
        ]);

        Product::create([
            ...$validated,
            'organization_id' => $org->id,
            'purchase_price' => $validated['purchase_price'] ?? 0,
            'selling_price' => $validated['selling_price'] ?? 0,
        ]);

        return back()->with('status', 'Product created.');
    }
}
