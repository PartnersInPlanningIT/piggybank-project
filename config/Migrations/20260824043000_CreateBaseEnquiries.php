<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Preserve compatibility with databases whose migration ledger already
 * contains version 20260824043000.
 *
 * The historical migration file is not present in the repository. This
 * deliberately non-destructive placeholder makes the ledger reproducible;
 * the real table creation/extension is handled by later migrations.
 */
class CreateBaseEnquiries extends BaseMigration
{
    /**
     * Keep this historical ledger entry as a no-op.
     */
    public function up(): void
    {
    }

    /**
     * Never delete an enquiries table for a migration whose original actions
     * are unknown.
     */
    public function down(): void
    {
    }
}
