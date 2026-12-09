<?php

namespace App\Http\Controllers;

use App\Services\Accounting\FinancialReportService;
use App\Services\Tax\GstReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(
        Request $request,
        FinancialReportService $financialReports,
        GstReportService $gstReports
    ): View {
        $org = $request->user()->currentOrganization();
        abort_unless($org, 403);

        $from = $request->query('from', now()->startOfMonth()->toDateString());
        $to = $request->query('to', now()->endOfMonth()->toDateString());

        $pnl = $financialReports->profitAndLoss($org->id, $from, $to);
        $gst = $gstReports->salesGstSummary($org->id, $from, $to);

        return view('reports.index', compact('pnl', 'gst', 'from', 'to'));
    }
}
