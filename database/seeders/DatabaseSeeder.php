<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Actions\Content\EnsureSystemPages;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(EnsureSystemPages $systemPages): void
    {
        SiteSetting::current();
        $systemPages->handle();

        if (config('app.demo_content')) {
            $this->call(DemoSeeder::class);
        }
    }
}
