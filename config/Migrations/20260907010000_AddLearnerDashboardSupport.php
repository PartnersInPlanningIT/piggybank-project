<?php
declare(strict_types=1);

use Migrations\BaseMigration;
use Migrations\Migration\IrreversibleMigrationException;

/**
 * Add persisted learner profile imagery and course certificates.
 */
class AddLearnerDashboardSupport extends BaseMigration
{
    /**
     * Bring migration-based installs in line with the complete SQL schema.
     *
     * @return void
     */
    public function up(): void
    {
        $users = $this->table('users');

        if (!$users->hasColumn('avatar_path')) {
            $users
                ->addColumn('avatar_path', 'string', [
                    'default' => null,
                    'limit' => 255,
                    'null' => true,
                ])
                ->update();
        }

        if (!$this->hasTable('certificates')) {
            $keyType = $this->getAdapter()->getAdapterType() === 'sqlite'
                ? 'integer'
                : 'biginteger';

            $this->table('certificates', [
                'id' => false,
                'engine' => 'InnoDB',
            ])
                ->addColumn('id', $keyType, [
                    'autoIncrement' => true,
                    'null' => false,
                    'signed' => false,
                ])
                ->addPrimaryKey('id')
                ->addColumn('enrolment_id', $keyType, [
                    'null' => false,
                    'signed' => false,
                ])
                ->addColumn('certificate_code', 'string', [
                    'limit' => 64,
                    'null' => false,
                ])
                ->addColumn('issued_at', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                ])
                ->addColumn('revoked_at', 'timestamp', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('created', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                ])
                ->addColumn('modified', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                    'update' => 'CURRENT_TIMESTAMP',
                ])
                ->addIndex(['enrolment_id'], [
                    'name' => 'uq_certificates_enrolment',
                    'unique' => true,
                ])
                ->addIndex(['certificate_code'], [
                    'name' => 'uq_certificates_code',
                    'unique' => true,
                ])
                ->addForeignKey('enrolment_id', 'enrolments', 'id', [
                    'constraint' => 'fk_certificates_enrolment',
                    'delete' => 'CASCADE',
                    'update' => 'RESTRICT',
                ])
                ->create();
        }

        $completedEnrolments = $this->fetchAll(
            "SELECT e.id, e.completed_at, e.modified, e.enrolled_at
            FROM enrolments e
            LEFT JOIN certificates c ON c.enrolment_id = e.id
            WHERE e.status = 'completed' AND c.id IS NULL",
        );
        $createdAt = date('Y-m-d H:i:s');

        foreach ($completedEnrolments as $enrolment) {
            $certificateCode = 'PBP-' . strtoupper(bin2hex(random_bytes(12)));
            $issuedAt = $enrolment['completed_at']
                ?? $enrolment['modified']
                ?? $enrolment['enrolled_at']
                ?? $createdAt;

            $this->execute(
                'INSERT INTO certificates '
                . '(enrolment_id, certificate_code, issued_at, created, modified) '
                . 'VALUES (?, ?, ?, ?, ?)',
                [
                    $enrolment['id'],
                    $certificateCode,
                    $issuedAt,
                    $createdAt,
                    $createdAt,
                ],
            );
        }
    }

    /**
     * Protect certificate data that may pre-date this compatibility migration.
     *
     * @return void
     * @throws \Migrations\Migration\IrreversibleMigrationException Always.
     */
    public function down(): void
    {
        throw new IrreversibleMigrationException(
            'Learner certificates may contain data created before this migration.',
        );
    }
}
