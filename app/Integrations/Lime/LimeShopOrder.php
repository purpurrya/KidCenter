<?php

declare(strict_types=1);

namespace App\Integrations\Lime;

use App\Enums\TicketOrderStatus;

final readonly class LimeShopOrder
{
    public function __construct(
        public string $publicId,
        public int $number,
        public TicketOrderStatus $status,
    ) {}

    /** @param  array<string, mixed>  $data */
    public static function fromResponse(array $data): self
    {
        $order = (array) ($data['order'] ?? []);
        $publicId = (string) ($order['publicId'] ?? '');

        if ($publicId === '') {
            throw new LimeException('Лайм не вернул заказ');
        }

        return new self($publicId, (int) ($order['id'] ?? 0), TicketOrderStatus::fromLime((int) ($order['status'] ?? 0)));
    }
}
