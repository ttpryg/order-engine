<?php

declare(strict_types=1);

namespace Ttpryg\OrderEngine\ValueObjects;

use DateTimeImmutable;
use Ttpryg\OrderEngine\Enums\OrderStatus;
use Ttpryg\OrderEngine\Enums\PaymentStatus;

/**
 * Filter opsional untuk pencarian/paginasi order. Semua kondisi bersifat AND;
 * properti yang null diabaikan.
 */
final readonly class OrderFilter
{
    public function __construct(
        public ?OrderStatus $status = null,
        public ?DateTimeImmutable $createdFrom = null,
        public ?DateTimeImmutable $createdTo = null,
        public ?PaymentStatus $paymentStatus = null
    ) {}

    public function isEmpty(): bool
    {
        return ! $this->status instanceof OrderStatus
            && ! $this->createdFrom instanceof DateTimeImmutable
            && ! $this->createdTo instanceof DateTimeImmutable
            && ! $this->paymentStatus instanceof PaymentStatus;
    }
}
