<?php

namespace App\Services\Accounting;

interface AccountingServiceContract
{
    /**
     * Post a balanced double-entry journal entry.
     *
     * @param  array<int, array{account_id: int, debit: string|float|int, credit: string|float|int, party_type?: string|null, party_id?: int|null, memo?: string|null}>  $lines
     *
     * @throws \InvalidArgumentException if debits != credits or lines are empty
     * @throws \RuntimeException if period is locked or duplicate source posting
     */
    public function postJournalEntry(
        int $organizationId,
        string $entryDate,
        string $description,
        array $lines,
        ?string $sourceType = null,
        ?int $sourceId = null,
        ?int $postedBy = null
    ): int;

    /**
     * Reverse a previously posted journal entry.
     */
    public function reverseJournalEntry(int $journalEntryId, string $reason, ?int $postedBy = null): int;
}
