<?php

namespace App\Services\Tax;

use Illuminate\Support\Facades\DB;

class GstReportService
{
    public function salesGstSummary(int $organizationId, string $fromDate, string $toDate): array
    {
        $row = DB::table('sales_invoice_items as sii')
            ->join('sales_invoices as si', 'si.id', '=', 'sii.sales_invoice_id')
            ->where('si.organization_id', $organizationId)
            ->where('si.status', 'posted')
            ->whereDate('si.invoice_date', '>=', $fromDate)
            ->whereDate('si.invoice_date', '<=', $toDate)
            ->selectRaw('
                COALESCE(SUM(sii.taxable_amount), 0) as taxable_value,
                COALESCE(SUM(sii.cgst_amount), 0) as cgst,
                COALESCE(SUM(sii.sgst_amount), 0) as sgst,
                COALESCE(SUM(sii.igst_amount), 0) as igst,
                COALESCE(SUM(sii.total_amount), 0) as total_value
            ')
            ->first();

        return [
            'taxable_value' => number_format((float) $row->taxable_value, 2, '.', ''),
            'cgst' => number_format((float) $row->cgst, 2, '.', ''),
            'sgst' => number_format((float) $row->sgst, 2, '.', ''),
            'igst' => number_format((float) $row->igst, 2, '.', ''),
            'total_value' => number_format((float) $row->total_value, 2, '.', ''),
        ];
    }
}
