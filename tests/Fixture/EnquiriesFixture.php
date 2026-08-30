<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * EnquiriesFixture
 */
class EnquiriesFixture extends TestFixture
{
    /**
     * The schema is supplied by the application migration. Tests create the
     * enquiry records they need so foreign keys and workflow states are clear.
     *
     * @var string
     */
    public string $table = 'enquiries';
}
