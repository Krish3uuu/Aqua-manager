<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\SalesInvoice;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GlobalSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json(['results' => []]);
        }

        return response()->json([
            'results' => [
                'customers' => Customer::where('organization_id', $org->id)->where('name', 'like', "%{$q}%")->limit(5)->get(['id', 'name']),
                'suppliers' => Supplier::where('organization_id', $org->id)->where('name', 'like', "%{$q}%")->limit(5)->get(['id', 'name']),
                'products' => Product::where('organization_id', $org->id)->where('name', 'like', "%{$q}%")->limit(5)->get(['id', 'name', 'sku']),
                'invoices' => SalesInvoice::where('organization_id', $org->id)->where('invoice_number', 'like', "%{$q}%")->limit(5)->get(['id', 'invoice_number', 'grand_total']),
            ],
        ]);
    }
}
