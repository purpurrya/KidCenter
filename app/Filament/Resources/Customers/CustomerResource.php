<?php

declare(strict_types=1);

namespace App\Filament\Resources\Customers;

use App\Filament\Resources\Customers\Pages\ManageCustomers;
use App\Models\Child;
use App\Models\Customer;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Заявки';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'клиента';

    protected static ?string $pluralModelLabel = 'Клиенты';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $recordTitleAttribute = 'phone';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')->label('Имя')->placeholder('—'),
                TextEntry::make('phone')->label('Телефон')->url(fn (Customer $record) => 'tel:'.$record->phone),
                TextEntry::make('email')->label('Email')->placeholder('—'),
                TextEntry::make('last_login_at')->label('Последний вход')->dateTime('d.m.Y H:i')->placeholder('—'),
                TextEntry::make('privacy_accepted_at')->label('Согласие на обработку данных')->dateTime('d.m.Y H:i')->placeholder('—'),
                TextEntry::make('privacy_version')->label('Редакция политики')->placeholder('—'),
                RepeatableEntry::make('children')
                    ->label('Дети')
                    ->schema([
                        TextEntry::make('name')->label('Имя'),
                        TextEntry::make('birthday')
                            ->label('Дата рождения')
                            ->formatStateUsing(fn ($state, Child $record) => $record->birthday->format('d.m.Y').' · '
                                .trans_choice(':count год|:count года|:count лет', $record->birthday->age)),
                    ])
                    ->columns(2)
                    ->placeholder('Профилей нет')
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('phone')->label('Телефон')->searchable()->copyable(),
                TextColumn::make('name')->label('Имя')->searchable()->placeholder('—'),
                TextColumn::make('children_count')->label('Детей')->counts('children'),
                TextColumn::make('last_login_at')->label('Последний вход')->dateTime('d.m.Y H:i')->sortable(),
                TextColumn::make('created_at')->label('Зарегистрирован')->dateTime('d.m.Y')->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCustomers::route('/'),
        ];
    }
}
