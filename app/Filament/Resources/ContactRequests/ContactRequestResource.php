<?php

declare(strict_types=1);

namespace App\Filament\Resources\ContactRequests;

use App\Actions\ContactRequests\ProcessContactRequest;
use App\Enums\ContactRequestStatus;
use App\Filament\Resources\ContactRequests\Pages\ManageContactRequests;
use App\Models\ContactRequest;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use UnitEnum;

class ContactRequestResource extends Resource
{
    protected static ?string $model = ContactRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoneArrowDownLeft;

    protected static string|UnitEnum|null $navigationGroup = 'Заявки';

    protected static ?string $modelLabel = 'заявку';

    protected static ?string $pluralModelLabel = 'Заявки';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $recordTitleAttribute = 'name';

    public static function getNavigationBadge(): ?string
    {
        $count = ContactRequest::query()->where('status', ContactRequestStatus::New)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')->label('Имя'),
                TextEntry::make('phone')->label('Телефон')->url(fn (ContactRequest $record) => 'tel:'.$record->phone),
                TextEntry::make('booking_title')->label('Бронирование')->placeholder('—'),
                TextEntry::make('visit_date')
                    ->label('Дата визита')
                    ->formatStateUsing(fn ($state, ContactRequest $record) => trim($record->visit_date?->format('d.m.Y').' '.$record->visit_time))
                    ->placeholder('—'),
                TextEntry::make('children_count')->label('Детей')->placeholder('—'),
                TextEntry::make('price')->label('Цена')->suffix(' ₽')->placeholder('—'),
                TextEntry::make('comment')->label('Комментарий')->placeholder('—')->columnSpanFull(),
                TextEntry::make('source')->label('Страница')->placeholder('—'),
                TextEntry::make('created_at')->label('Получена')->dateTime('d.m.Y H:i'),
                TextEntry::make('status')->label('Статус')->badge(),
                TextEntry::make('manager_note')->label('Заметка менеджера')->placeholder('—'),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Получена')->dateTime('d.m.Y H:i')->sortable(),
                TextColumn::make('name')->label('Имя')->searchable(),
                TextColumn::make('phone')->label('Телефон')->searchable()->copyable(),
                TextColumn::make('booking_title')
                    ->label('Бронирование')
                    ->description(fn (ContactRequest $record) => $record->visit_date
                        ? trim($record->visit_date->format('d.m.Y').' '.$record->visit_time).' · детей: '.$record->children_count
                        : null)
                    ->placeholder('—')
                    ->wrap(),
                TextColumn::make('comment')->label('Комментарий')->limit(80)->wrap()->placeholder('—'),
                TextColumn::make('status')->label('Статус')->badge(),
            ])
            ->filters([
                SelectFilter::make('status')->label('Статус')->options(ContactRequestStatus::class),
            ])
            ->recordActions([
                ViewAction::make(),
                Action::make('process')
                    ->label('Обработана')
                    ->icon(Heroicon::OutlinedCheck)
                    ->color('success')
                    ->modalHeading('Заявка обработана')
                    ->modalSubmitActionLabel('Сохранить')
                    ->visible(fn (ContactRequest $record) => $record->status === ContactRequestStatus::New)
                    ->schema([
                        Textarea::make('note')->label('Заметка')->placeholder('Перезвонили, записали на субботу'),
                    ])
                    ->action(fn (ContactRequest $record, array $data, ProcessContactRequest $process) => $process->handle($record, $data['note'] ?? null)),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageContactRequests::route('/'),
        ];
    }
}
