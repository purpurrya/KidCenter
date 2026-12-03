<?php

declare(strict_types=1);

namespace App\Filament\Resources\Tickets\Schemas;

use App\Enums\TicketStyle;
use App\Integrations\Lime\LimeException;
use App\Integrations\Lime\LimeShopClient;
use App\Models\Ticket;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Cache;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')->label('Название')->required()->maxLength(255),
                        TextInput::make('days')->label('Дни')->placeholder('Пн–пт, кроме праздничных дней'),
                        TextInput::make('price')->label('Цена')->numeric()->minValue(0)->suffix('₽')->required(),
                        TextInput::make('unit')->label('За что')->default('за ребёнка')->required(),
                        TagsInput::make('features')->label('Условия')->placeholder('Добавить строку')->columnSpanFull(),
                        Select::make('lime_good_type_id')
                            ->label('Товар в Lime')
                            ->helperText('Если выбран, билет покупают прямо на сайте: оплата и QR-код приходят из Lime.')
                            ->options(fn (?Ticket $record): array => self::limeGoods($record?->lime_good_type_id))
                            ->searchable()
                            ->columnSpanFull(),
                        TextInput::make('booking_url')
                            ->label('Ссылка на покупку в Lime')
                            ->helperText('Используется, только если товар в Lime не выбран.')
                            ->url()
                            ->columnSpanFull(),
                    ]),
                Section::make()
                    ->columnSpan(1)
                    ->schema([
                        Select::make('style')->label('Цвет')->options(TicketStyle::class)->default(TicketStyle::Weekday)->required(),
                        Toggle::make('is_published')->label('Опубликован')->default(true),
                    ]),
            ])
            ->columns(3);
    }

    /** @return array<int, string> */
    private static function limeGoods(?int $current): array
    {
        $shop = app(LimeShopClient::class);
        $options = [];

        if ($shop->isConfigured()) {
            try {
                $goods = Cache::remember('lime-shop-goods', now()->addMinutes(5), fn () => $shop->goods());

                foreach ($goods as $good) {
                    $options[$good['id']] = $good['name'].' — '.number_format($good['price'], 0, ',', "\u{00A0}").' ₽';
                }
            } catch (LimeException $e) {
                report($e);
            }
        }

        if ($current !== null && ! isset($options[$current])) {
            $options[$current] = "Товар {$current}";
        }

        return $options;
    }
}
