<?php

namespace Tests\Unit;

use App\Models\ChartOfAccount;
use App\Models\Organization;
use App\Services\Accounting\AccountingServiceContract;
use App\Services\Accounting\FinancialReportService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class AccountingServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_posts_balanced_journal_entry_and_calculates_profit_and_loss(): void
    {
        $org = Organization::create(['name' => 'Aqua Test']);
        $cash = ChartOfAccount::create(['organization_id' => $org->id, 'code' => '1001', 'name' => 'Cash', 'account_type' => 'asset']);
        $sales = ChartOfAccount::create(['organization_id' => $org->id, 'code' => '4001', 'name' => 'Product Sales', 'account_type' => 'revenue']);
        $cogs = ChartOfAccount::create(['organization_id' => $org->id, 'code' => '5001', 'name' => 'COGS', 'account_type' => 'cogs']);
        $inv = ChartOfAccount::create(['organization_id' => $org->id, 'code' => '1201', 'name' => 'Finished Goods', 'account_type' => 'asset']);

        /** @var AccountingServiceContract $accounting */
        $accounting = app(AccountingServiceContract::class);

        $accounting->postJournalEntry($org->id, '2026-12-01', 'Cash Sale', [
            ['account_id' => $cash->id, 'debit' => 1000, 'credit' => 0],
            ['account_id' => $sales->id, 'debit' => 0, 'credit' => 1000],
        ]);

        $accounting->postJournalEntry($org->id, '2026-12-01', 'COGS', [
            ['account_id' => $cogs->id, 'debit' => 400, 'credit' => 0],
            ['account_id' => $inv->id, 'debit' => 0, 'credit' => 400],
        ]);

        $pnl = app(FinancialReportService::class)->profitAndLoss($org->id, '2026-12-01', '2026-12-31');
        $this->assertEquals('1000.00', $pnl['revenue']);
        $this->assertEquals('400.00', $pnl['cogs']);
        $this->assertEquals('600.00', $pnl['gross_profit']);
        $this->assertEquals('600.00', $pnl['net_profit']);
    }

    public function test_rejects_unbalanced_journal_entry(): void
    {
        $org = Organization::create(['name' => 'Aqua Test']);
        $cash = ChartOfAccount::create(['organization_id' => $org->id, 'code' => '1001', 'name' => 'Cash', 'account_type' => 'asset']);
        $sales = ChartOfAccount::create(['organization_id' => $org->id, 'code' => '4001', 'name' => 'Product Sales', 'account_type' => 'revenue']);

        $this->expectException(InvalidArgumentException::class);
        app(AccountingServiceContract::class)->postJournalEntry($org->id, '2026-12-01', 'Unbalanced', [
            ['account_id' => $cash->id, 'debit' => 1000, 'credit' => 0],
            ['account_id' => $sales->id, 'debit' => 0, 'credit' => 900],
        ]);
    }
}
