<?php

declare(strict_types=1);

use App\Actions\Cafe\SyncCafeMenu;
use App\Integrations\Iiko\IikoClient;
use App\Integrations\Max\MaxClient;
use App\Integrations\Max\MaxException;
use App\Integrations\RedSms\RedSmsClient;
use App\Integrations\RedSms\RedSmsException;
use App\Integrations\YooKassa\YooKassaClient;
use App\Integrations\YooKassa\YooKassaException;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('cafe:sync', function (IikoClient $iiko, SyncCafeMenu $sync) {
    if (! $iiko->isConfigured()) {
        $this->warn('iiko не настроен');

        return Command::FAILURE;
    }

    $stats = $sync->handle();

    $this->info("Цен обновлено: {$stats['prices']}, в стоп-лист: {$stats['stopped']}, из стоп-листа: {$stats['resumed']}");

    return Command::SUCCESS;
})->purpose('Загрузить цены и стоп-лист кафе из iiko');

Artisan::command('integrations:check', function (RedSmsClient $redSms, MaxClient $max, YooKassaClient $yooKassa) {
    $failed = false;

    try {
        $this->info('Red SMS: баланс '.$redSms->balance().' ₽');
    } catch (RedSmsException $e) {
        $this->error($e->getMessage());
        $failed = true;
    }

    try {
        $bot = $max->me();
        $this->info("Max: бот @{$bot['username']} ({$bot['name']})");

        if (blank(config('services.max.chat_id'))) {
            $this->warn('Max: не задан MAX_CHAT_ID');
        }
    } catch (MaxException $e) {
        $this->error($e->getMessage());
        $failed = true;
    }

    try {
        $shop = $yooKassa->me();
        $this->info("ЮKassa: магазин {$shop['account_id']}".($shop['test'] ? ', тестовый' : ''));
    } catch (YooKassaException $e) {
        $this->error($e->getMessage());
        $failed = true;
    }

    return $failed ? Command::FAILURE : Command::SUCCESS;
})->purpose('Проверить ключи Red SMS, Max и ЮKassa');

Artisan::command('max:chats', function (MaxClient $max) {
    $chats = $max->recentChats();

    if ($chats === []) {
        $this->warn('Бот не добавлен ни в один чат');

        return Command::FAILURE;
    }

    $this->table(['MAX_CHAT_ID', 'Чат'], collect($chats)->map(fn (string $title, int $id) => [$id, $title])->values());

    return Command::SUCCESS;
})->purpose('Чаты бота Max');

Schedule::command('cafe:sync')
    ->cron('*/'.config('services.iiko.sync_minutes').' * * * *')
    ->when(fn () => app(IikoClient::class)->isConfigured())
    ->withoutOverlapping()
    ->onOneServer();
