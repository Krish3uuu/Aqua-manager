<?php

namespace App\Http\Controllers;

use App\Models\ProductionBatch;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductionController extends Controller
{
    public function index(Request $request): View
    {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $batches = ProductionBatch::where('organization_id', $org->id)
            ->with('product')
            ->latest()
            ->paginate(20);

        return view('production.index', compact('batches'));
    }
}
