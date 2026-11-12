<?php

declare(strict_types=1);

namespace App\Actions\Site;

use App\Models\SiteSetting;

class BuildRouteLinks
{
    /** @return array{yandex: string, dgis: string, apple: string, geo: string, widget: string}|null */
    public function handle(SiteSetting $settings): ?array
    {
        if (! $settings->hasCoordinates()) {
            return null;
        }

        $lat = rtrim(rtrim((string) $settings->latitude, '0'), '.');
        $lon = rtrim(rtrim((string) $settings->longitude, '0'), '.');

        return [
            'yandex' => "https://yandex.ru/maps/?rtext=~{$lat}%2C{$lon}&rtt=auto",
            'dgis' => "https://2gis.ru/routeSearch/rsType/car/to/{$lon}%2C{$lat}",
            'apple' => "https://maps.apple.com/?daddr={$lat},{$lon}",
            'geo' => "geo:{$lat},{$lon}?q={$lat},{$lon}",
            'widget' => "https://yandex.ru/map-widget/v1/?ll={$lon}%2C{$lat}&z={$settings->map_zoom}&pt={$lon}%2C{$lat}%2Cpm2rdm",
        ];
    }
}
