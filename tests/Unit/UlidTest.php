<?php

declare(strict_types=1);

namespace Ttpryg\OrderEngine\Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Ttpryg\OrderEngine\Entities\OrderAddress;
use Ttpryg\OrderEngine\Entities\OrderHistory;
use Ttpryg\OrderEngine\Entities\OrderItem;
use Ttpryg\OrderEngine\Enums\OrderAddressType;
use Ttpryg\OrderEngine\Enums\OrderHistoryAction;
use Ttpryg\OrderEngine\ValueObjects\Ulid;

/**
 * Membuktikan semua id order-engine memakai ULID (prefix maksimal 4 karakter
 * + 26 karakter Crockford Base32) dan hanya di-generate saat caller tidak
 * menyediakan id sendiri.
 */
class UlidTest extends TestCase
{
    public function test_generate_returns_prefix_plus_26_character_ulid(): void
    {
        $id = Ulid::generate('ord_');

        $this->assertSame(30, strlen($id));
        $this->assertStringStartsWith('ord_', $id);
        $this->assertMatchesRegularExpression('/^ord_[0-9A-HJKMNP-TV-Z]{26}$/', $id);
    }

    public function test_generate_supports_custom_and_empty_prefix(): void
    {
        $this->assertMatchesRegularExpression('/^itm_[0-9A-HJKMNP-TV-Z]{26}$/', Ulid::generate('itm_'));
        $this->assertMatchesRegularExpression('/^[0-9A-HJKMNP-TV-Z]{26}$/', Ulid::generate(''));
    }

    public function test_generate_rejects_prefix_longer_than_four_characters(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('ULID prefix must be at most 4 characters.');

        Ulid::generate('toolong');
    }

    public function test_generated_ids_are_unique(): void
    {
        $ids = [];
        for ($i = 0; $i < 100; $i++) {
            $ids[] = Ulid::generate('ord_');
        }

        $this->assertCount(100, array_unique($ids));
    }

    public function test_order_item_generates_ulid_when_id_omitted(): void
    {
        $item = new OrderItem(orderId: 'ord_1', productId: 'prod-1');

        $this->assertStringStartsWith(OrderItem::DEFAULT_ID_PREFIX, $item->id);
        $this->assertSame(30, strlen($item->id));
    }

    public function test_order_item_keeps_explicit_id(): void
    {
        $item = new OrderItem(orderId: 'ord_1', productId: 'prod-1', id: 'item-1');

        $this->assertSame('item-1', $item->id);
    }

    public function test_order_address_generates_ulid_when_id_omitted(): void
    {
        $address = new OrderAddress(
            orderId: 'ord_1',
            type: OrderAddressType::SHIPPING,
            name: 'Budi Santoso',
            phone: '08123456789',
            address: 'Jl. Sudirman No. 45',
            city: 'Jakarta Selatan',
            province: 'DKI Jakarta',
            postalCode: '12190'
        );

        $this->assertStringStartsWith(OrderAddress::DEFAULT_ID_PREFIX, $address->id);
        $this->assertSame(30, strlen($address->id));
    }

    public function test_order_history_generates_ulid_when_id_omitted(): void
    {
        $history = new OrderHistory(
            orderId: 'ord_1',
            action: OrderHistoryAction::ORDER_CREATED
        );

        $this->assertStringStartsWith(OrderHistory::DEFAULT_ID_PREFIX, $history->id);
        $this->assertSame(30, strlen($history->id));
    }

    public function test_default_id_prefixes_are_at_most_four_characters(): void
    {
        foreach (['ord_', 'itm_', 'oad_', 'orh_'] as $prefix) {
            $this->assertLessThanOrEqual(Ulid::MAX_PREFIX_LENGTH, strlen($prefix));
        }
    }
}
