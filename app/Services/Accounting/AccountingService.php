<?php

namespace App\Services\Accounting;

use App\Models\AccountingPeriod;
use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class AccountingService implements AccountingServiceContract
{
    public function postJournalEntry(
        int $organizationId,
        string $entryDate,
        string $description,
        array $lines,
        ?string $sourceType = null,
        ?int $sourceId = null,
        ?int $postedBy = null
    ): int {
        if (empty($lines)) {
            throw new InvalidArgumentException('Journal entry must have at least one line.');
        }

        $totalDebit = '0.00';
        $totalCredit = '0.00';

        foreach ($lines as $line) {
            $debit = number_format((float) ($line['debit'] ?? 0), 2, '.', '');
            $credit = number_format((float) ($line['credit'] ?? 0), 2, '.', '');
            $totalDebit = bcadd($totalDebit, $debit, 2);
            $totalCredit = bcadd($totalCredit, $credit, 2);
        }

        if (bccomp($totalDebit, $totalCredit, 2) !== 0 || bccomp($totalDebit, '0.00', 2) <= 0) {
            throw new InvalidArgumentException('Journal entry debits must equal credits and be greater than zero.');
        }

        return DB::transaction(function () use (
            $organizationId, $entryDate, $description, $lines,
            $sourceType, $sourceId, $postedBy, $totalDebit, $totalCredit
        ) {
            $locked = AccountingPeriod::where('organization_id', $organizationId)
                ->where('is_locked', true)
                ->whereDate('start_date', '<=', $entryDate)
                ->whereDate('end_date', '>=', $entryDate)
                ->exists();

            if ($locked) {
                throw new RuntimeException("Accounting period for {$entryDate} is locked.");
            }

            if ($sourceType !== null && $sourceId !== null) {
                $exists = JournalEntry::where('organization_id', $organizationId)
                    ->where('source_type', $sourceType)
                    ->where('source_id', $sourceId)
                    ->exists();
                if ($exists) {
                    throw new RuntimeException('Duplicate journal posting for source transaction.');
                }
            }

            $count = JournalEntry::where('organization_id', $organizationId)->count() + 1;
            $entryNumber = 'JE-'.str_pad((string) $count, 6, '0', STR_PAD_LEFT);

            $entry = JournalEntry::create([
                'organization_id' => $organizationId,
                'entry_number' => $entryNumber,
                'entry_date' => $entryDate,
                'source_type' => $sourceType,
                'source_id' => $sourceId,
                'description' => $description,
                'total_debit' => $totalDebit,
                'total_credit' => $totalCredit,
                'posted_by' => $postedBy,
                'posted_at' => now(),
            ]);

            foreach ($lines as $line) {
                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'chart_of_account_id' => $line['account_id'],
                    'debit' => number_format((float) ($line['debit'] ?? 0), 2, '.', ''),
                    'credit' => number_format((float) ($line['credit'] ?? 0), 2, '.', ''),
                    'party_type' => $line['party_type'] ?? null,
                    'party_id' => $line['party_id'] ?? null,
                    'memo' => $line['memo'] ?? null,
                ]);
            }

            return $entry->id;
        });
    }

    public function reverseJournalEntry(int $journalEntryId, string $reason, ?int $postedBy = null): int
    {
        $original = JournalEntry::with('lines')->findOrFail($journalEntryId);

        $reversedLines = $original->lines->map(fn ($line) => [
            'account_id' => $line->chart_of_account_id,
            'debit' => $line->credit,
            'credit' => $line->debit,
            'party_type' => $line->party_type,
            'party_id' => $line->party_id,
            'memo' => "Reversal: {$reason}",
        ])->all();

        $reversalId = $this->postJournalEntry(
            organizationId: $original->organization_id,
            entryDate: now()->toDateString(),
            description: "Reversal of {$original->entry_number}: {$reason}",
            lines: $reversedLines,
            postedBy: $postedBy
        );

        JournalEntry::where('id', $reversalId)->update([
            'is_reversal' => true,
            'reversed_entry_id' => $original->id,
        ]);

        return $reversalId;
    }
}
