<?php

declare(strict_types=1);

namespace Sipay\Requests;

use Sipay\TestCase;

class CheckTransactionStatusRequestTest extends TestCase
{
    public function testIncludePendingStatusIsFalseWhenNotSet(): void
    {
        $request = (new CheckTransactionStatusRequest($this->createTestOptions()))
            ->setInvoiceId('INV-1');

        $this->assertFalse($request->getIncludePendingStatus());
        $this->assertFalse($request->getJsonObject()['include_pending_status']);
        $this->assertStringContainsString('invoice_id=INV-1', $request->toPKIRequestString());
    }
}
