<?php

declare(strict_types=1);

namespace Sipay\Resources\Mapper;

use Sipay\Resources\CommissionDetail;
use Sipay\Resources\CommissionInfo;
use Sipay\TestCase;

class CommissionMapperTest extends TestCase
{
    public function placeholderCommissionProvider(): array
    {
        return [
            'x' => ['x'],
            'X' => ['X'],
            '-' => ['-'],
            'missing' => [null],
        ];
    }

    /**
     * The API sends "x" or "-" for a commission that is not available for the installment, or leaves the field out.
     *
     * @dataProvider placeholderCommissionProvider
     */
    public function testGettersReturnNullForAPlaceholderOrMissingField(?string $placeholder): void
    {
        $detail = [
            'title' => 'Tek Çekim',
            'currency_code' => 'TRY',
            'installment' => 1,
        ];

        if (null !== $placeholder) {
            $detail['merchant_commission_percentage'] = $placeholder;
            $detail['merchant_commission_fixed'] = $placeholder;
            $detail['user_commission_fixed'] = $placeholder;
            $detail['user_commission_percentage'] = $placeholder;
        }

        $jsonResponse = json_encode([
            'status_code' => 100,
            'status_description' => 'Successful',
            'data' => [
                '1' => [$detail],
            ],
        ], JSON_THROW_ON_ERROR);

        $mapper = new CommissionMapper($jsonResponse, new CommissionInfo());
        $result = $mapper->mapJsonBody();

        $commissionDetail = $result->getCommissionDetails()[1][0];
        $this->assertInstanceOf(CommissionDetail::class, $commissionDetail);
        $this->assertSame('Tek Çekim', $commissionDetail->getTitle());
        $this->assertNull($commissionDetail->getCardProgram());
        $this->assertNull($commissionDetail->getMerchantCommissionPercentage());
        $this->assertNull($commissionDetail->getMerchantCommissionFixed());
        $this->assertNull($commissionDetail->getUserCommissionFixed());
        $this->assertNull($commissionDetail->getUserCommissionPercentage());
        $this->assertSame('TRY', $commissionDetail->getCurrencyCode());
        $this->assertSame(1, $commissionDetail->getInstallment());
        $this->assertNull($commissionDetail->getPosId());
        $this->assertNull($commissionDetail->getGetposCardProgram());
    }
}
