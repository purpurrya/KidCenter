<?php

declare(strict_types=1);

namespace App\Filament\Pages;

use App\Actions\Site\UpdateSiteSettings;
use App\Enums\Messenger;
use App\Models\SiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/** @property-read Schema $form */
class SiteSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Настройки';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Настройки сайта';

    protected static ?string $title = 'Настройки сайта';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(SiteSetting::current()->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Центр')
                    ->columns(2)
                    ->schema([
                        TextInput::make('site_name')->label('Название')->required(),
                        Grid::make(2)->schema([
                            TextInput::make('working_days')->label('Дни работы')->placeholder('Ежедневно'),
                            TextInput::make('working_hours')->label('Часы')->placeholder('10:00–22:00'),
                        ]),
                        TextInput::make('lime_account_url')
                            ->label('Личный кабинет в Lime')
                            ->url()
                            ->helperText('Без ссылки кнопки не будет'),
                        TextInput::make('lime_booking_url')
                            ->label('Бронирование в Lime')
                            ->url()
                            ->helperText('Для билетов и услуг без своей ссылки'),
                        Textarea::make('legal_info')->label('Реквизиты для подвала')->rows(3)->columnSpanFull(),
                    ]),
                Section::make('Контакты')
                    ->columns(2)
                    ->schema([
                        Repeater::make('phones')
                            ->label('Телефоны')
                            ->schema([
                                TextInput::make('number')
                                    ->label('Номер')
                                    ->type('tel')
                                    ->required()
                                    ->rule('regex:/^\+?[\d\s()\-]{5,25}$/')
                                    ->validationMessages(['regex' => 'Номер может содержать цифры, пробелы, скобки, дефис и плюс в начале.']),
                                TextInput::make('label')->label('Подпись')->placeholder('администратор'),
                            ])
                            ->columns(2)
                            ->defaultItems(1)
                            ->reorderable()
                            ->addActionLabel('Добавить телефон'),
                        Repeater::make('messengers')
                            ->label('Мессенджеры')
                            ->schema([
                                Select::make('type')->label('Где')->options(Messenger::class)->required(),
                                TextInput::make('value')->label('Ссылка, ник или номер')->required(),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->reorderable()
                            ->addActionLabel('Добавить мессенджер'),
                        TextInput::make('email')->label('Email')->email(),
                    ]),
                Section::make('Как добраться')
                    ->columns(2)
                    ->schema([
                        TextInput::make('address')->label('Адрес')->placeholder('Владивосток, Полетаева, 6Д')->columnSpanFull(),
                        TextInput::make('venue_name')->label('Здание')->placeholder('ТРК «Седанка Сити»'),
                        TextInput::make('floor')->label('Этаж')->placeholder('4 этаж'),
                        Grid::make(3)
                            ->columnSpanFull()
                            ->schema([
                                TextInput::make('latitude')->label('Широта')->numeric()->placeholder('43.115536'),
                                TextInput::make('longitude')->label('Долгота')->numeric()->placeholder('131.885485'),
                                TextInput::make('map_zoom')->label('Масштаб карты')->numeric()->minValue(1)->maxValue(19)->default(16),
                            ]),
                        Textarea::make('parking_info')->label('Парковка')->rows(3),
                        Textarea::make('transport_info')->label('Общественный транспорт')->rows(3),
                        Textarea::make('entrance_info')->label('Как пройти внутри')->rows(3),
                    ]),
                Section::make('SEO по умолчанию')
                    ->collapsed()
                    ->schema([
                        TextInput::make('seo_title')->label('Заголовок главной (title)'),
                        TextInput::make('seo_description')->label('Описание (description)')->maxLength(300),
                        TextInput::make('seo_keywords')->label('Ключевые слова (keywords)')->placeholder('через запятую')->maxLength(300),
                        FileUpload::make('og_image')->label('Картинка для соцсетей')->image()->disk('public')->directory('site'),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Сохранить')->submit('save'),
                    ]),
                ]),
        ]);
    }

    public function save(UpdateSiteSettings $update): void
    {
        $update->handle($this->form->getState());

        Notification::make()->success()->title('Сохранено')->send();
    }
}
