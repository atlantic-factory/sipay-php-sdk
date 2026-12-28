<?php

declare(strict_types=1);

namespace Sipay;

use Sipay\Resources\CardList;
use Sipay\Resources\Mapper\CardListMapper;

class SipayResourceTest extends TestCase
{
    public function testStatusCodeDescriptionIsTheTextOfTheStatusCode(): void
    {
        $jsonResponse = json_encode([
            'status_code' => 100,
            'status_description' => 'Data fetched successfully',
            'data' => [],
        ], JSON_THROW_ON_ERROR);

        $mapper = new CardListMapper($jsonResponse, new CardList());
        $result = $mapper->mapJsonBody();

        $this->assertSame('Başarılı', $result->getStatusCodeDescription());
    }

    public function testStatusCodeDescriptionIsNullWithoutAStatusCode(): void
    {
        $this->assertNull((new SipayResource())->getStatusCodeDescription());
    }
}
