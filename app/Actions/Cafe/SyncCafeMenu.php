<?php

declare(strict_types=1);

namespace App\Actions\Cafe;

use App\Integrations\Iiko\IikoClient;
use App\Models\MenuItem;
use Illuminate\Support\Facades\DB;

class SyncCafeMenu
{
    public function __construct(private readonly IikoClient $iiko) {}

    /** @return array{prices: int, stopped: int, resumed: int} */
    public function handle(): array
    {
        $prices = $this->iiko->prices();
        $stopList = array_flip($this->iiko->stopList());

        $stats = ['prices' => 0, 'stopped' => 0, 'resumed' => 0];

        DB::transaction(function () use ($prices, $stopList, &$stats): void {
            MenuItem::query()->whereNotNull('iiko_id')->lazyById()->each(
                function (MenuItem $item) use ($prices, $stopList, &$stats): void {
                    if (isset($prices[$item->iiko_id]) && $item->price !== $prices[$item->iiko_id]) {
                        $item->price = $prices[$item->iiko_id];
                        $stats['prices']++;
                    }

                    $inStopList = isset($stopList[$item->iiko_id]);

                    if ($inStopList !== $item->in_stop_list) {
                        $item->in_stop_list = $inStopList;
                        $stats[$inStopList ? 'stopped' : 'resumed']++;
                    }

                    $item->synced_at = now();
                    $item->save();
                }
            );
        });

        return $stats;
    }
}
