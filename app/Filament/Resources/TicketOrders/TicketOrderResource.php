<?php

declare(strict_types=1);

namespace App\Filament\Resources\TicketOrders;

use App\Actions\Tickets\SyncTicketOrder;
use App\Enums\TicketOrderStatus;
use App\Filament\Resources\TicketOrders\Pages\ManageTicketOrders;
use App\Models\TicketOrder;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class TicketOrderResource extends Resource
{
    protected static ?string $model = TicketOrder::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTicket;

    protected static string|UnitEnum|null $navigationGroup = 'Заявки';

    protected static ?string $modelLabel = 'покупку билетов';

    protected static ?string $pluralModelLabel = 'Покупки билетов';

    protected static bool $hasTitleCaseModelLabel = false;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Создан')->dateTime('d.m.Y H:i')->sortable(),
                TextColumn::make('lime_order_number')->label('№ в Lime')->placeholder('—'),
                TextColumn::make('title')->label('Билет')->description(fn (TicketOrder $record) => 'Количество: '.$record->quantity),
                TextColumn::make('amount')->label('Сумма')->money('RUB', decimalPlaces: 0),
                TextColumn::make('email')->label('Почта')->searchable()->copyable(),
                TextColumn::make('phone')->label('Телефон')->searchable()->placeholder('—'),
                TextColumn::make('status')->label('Статус')->badge(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Статус')->options(TicketOrderStatus::class),
            ])
            ->recordActions([
                Action::make('sync')
                    ->label('Обновить статус')
                    ->icon(Heroicon::OutlinedArrowPath)
                    ->visible(fn (TicketOrder $record) => $record->status === TicketOrderStatus::Pending)
                    ->action(fn (TicketOrder $record, SyncTicketOrder $sync) => $sync->handle($record)),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTicketOrders::route('/'),
        ];
    }
}
