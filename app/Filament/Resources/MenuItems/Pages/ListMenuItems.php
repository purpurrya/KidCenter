<?php

declare(strict_types=1);

namespace App\Filament\Resources\MenuItems\Pages;

use App\Actions\Cafe\SyncCafeMenu;
use App\Filament\Resources\MenuItems\MenuItemResource;
use App\Integrations\Iiko\IikoClient;
use App\Integrations\Iiko\IikoException;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListMenuItems extends ListRecords
{
    protected static string $resource = MenuItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sync')
                ->label('Обновить из iiko')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->visible(fn (IikoClient $iiko) => $iiko->isConfigured())
                ->action(function (SyncCafeMenu $sync): void {
                    try {
                        $stats = $sync->handle();
                    } catch (IikoException $e) {
                        Notification::make()->danger()->title('Не получилось')->body($e->getMessage())->send();

                        return;
                    }

                    Notification::make()
                        ->success()
                        ->title('Меню обновлено')
                        ->body("Цен: {$stats['prices']}, в стоп-лист: {$stats['stopped']}, вернулось: {$stats['resumed']}")
                        ->send();
                }),
            CreateAction::make(),
        ];
    }
}
