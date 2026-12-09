<?php

namespace App\Services\Accounting;

use Illuminate\Support\Facades\DB;

class FinancialReportService
{
    /**
     * Accrual-based Profit & Loss from posted journal entries.
     */
    public function profitAndLoss(int $organizationId, string $fromDate, string $toDate): array
    {
        $rows = DB::table('journal_entry_lines as jel')
            ->join('journal_entries as je', 'je.id', '=', 'jel.journal_entry_id')
            ->join('chart_of_accounts as coa', 'coa.id', '=', 'jel.chart_of_account_id')
            ->where('je.organization_id', $organizationId)
            ->whereDate('je.entry_date', '>=', $fromDate)
            ->whereDate('je.entry_date', '<=', $toDate)
            ->whereIn('coa.account_type', ['revenue', 'cogs', 'expense'])
            ->selectRaw('coa.account_type, SUM(jel.debit) as total_debit, SUM(jel.credit) as total_credit')
            ->groupBy('coa.account_type')
            ->get()
            ->keyBy('account_type');

        $revenue = isset($rows['revenue'])
            ? bcsub((string) $rows['revenue']->total_credit, (string) $rows['revenue']->total_debit, 2)
            : '0.00';

        $cogs = isset($rows['cogs'])
            ? bcsub((string) $rows['cogs']->total_debit, (string) $rows['cogs']->total_credit, 2)
            : '0.00';

        $expenses = isset($rows['expense'])
            ? bcsub((string) $rows['expense']->total_debit, (string) $rows['expense']->total_credit, 2)
            : '0.00';

        $grossProfit = bcsub($revenue, $cogs, 2);
        $netProfit = bcsub($grossProfit, $expenses, 2);

        return [
            'revenue' => $revenue,
            'cogs' => $cogs,
            'gross_profit' => $grossProfit,
            'operating_expenses' => $expenses,
            'net_profit' => $netProfit,
        ];
    }

    public function trialBalance(int $organizationId, string $asOfDate): array
    {
        return DB::table('journal_entry_lines as jel')
            ->join('journal_entries as je', 'je.id', '=', 'jel.journal_entry_id')
            ->join('chart_of_accounts as coa', 'coa.id', '=', 'jel.chart_of_account_id')
            ->where('je.organization_id', $organizationId)
            ->whereDate('je.entry_date', '<=', $asOfDate)
            ->selectRaw('coa.code, coa.name, coa.account_type, SUM(jel.debit) as debit, SUM(jel.credit) as credit')
            ->groupBy('coa.id', 'coa.code', 'coa.name', 'coa.account_type')
            ->orderBy('coa.code')
            ->get()
            ->all();
    }
}
