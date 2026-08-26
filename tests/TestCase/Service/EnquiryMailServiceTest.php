<?php
declare(strict_types=1);

namespace App\Test\TestCase\Service;

use App\Service\EnquiryMailService;
use Cake\Core\Configure;
use Cake\TestSuite\TestCase;
use RuntimeException;

class EnquiryMailServiceTest extends TestCase
{
    /**
     * @var array<string, mixed>
     */
    private array $originalEnquiryMailConfig = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->originalEnquiryMailConfig = (array)Configure::read('EnquiryMail');
        Configure::write('EnquiryMail', [
            'to' => 'inbox@example.com',
            'from' => 'sender@example.com',
        ]);
    }

    protected function tearDown(): void
    {
        Configure::write('EnquiryMail', $this->originalEnquiryMailConfig);

        parent::tearDown();
    }

    public function testReturnsFixedConfiguredAddresses(): void
    {
        $service = new EnquiryMailService();

        $this->assertSame('sender@example.com', $service->getFromEmail());
        $this->assertSame('inbox@example.com', $service->getToEmail());
    }

    public function testRejectsInvalidConfiguredAddress(): void
    {
        Configure::write('EnquiryMail.from', 'not-an-email');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('EnquiryMail.from must contain a valid email address.');

        (new EnquiryMailService())->getFromEmail();
    }
}
