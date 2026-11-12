<?php

declare(strict_types=1);

namespace App\Actions\Site;

use App\Models\SiteSetting;

class UpdateSiteSettings
{
    public function handle(array $data): SiteSetting
    {
        $data['phones'] = array_values(array_filter($data['phones'] ?? [], fn (array $row) => filled($row['number'] ?? null)));
        $data['messengers'] = array_values(array_filter($data['messengers'] ?? [], fn (array $row) => filled($row['value'] ?? null)));

        $settings = SiteSetting::current();
        $settings->update($data);

        return $settings;
    }
}
