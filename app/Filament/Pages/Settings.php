<?php

namespace App\Filament\Pages;

use App\Models\Setting as SettingModel;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class Settings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationLabel = 'Настройки';

    protected static ?string $navigationGroup = 'Система';

    protected static ?int $navigationSort = 99;

    protected static string $view = 'filament.pages.settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(SettingModel::current()->attributesToArray());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Платёжные реквизиты')
                    ->columns(2)
                    ->schema([
                        TextInput::make('payment_card_number')
                            ->label('Номер карты')
                            ->maxLength(255),
                        TextInput::make('payment_recipient_name')
                            ->label('ФИО получателя')
                            ->maxLength(255),
                        TextInput::make('payment_bank_name')
                            ->label('Банк')
                            ->maxLength(255),
                        TextInput::make('sbp_phone')
                            ->label('СБП / телефон')
                            ->maxLength(255),
                        Textarea::make('payment_comment')
                            ->label('Комментарий к переводу')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
                Section::make('Контакты и уведомления')
                    ->columns(2)
                    ->schema([
                        TextInput::make('telegram_contact')
                            ->label('Telegram для чеков')
                            ->prefix('@')
                            ->maxLength(255),
                        TextInput::make('support_email')
                            ->label('Email поддержки')
                            ->email()
                            ->maxLength(255),
                        TextInput::make('admin_telegram_bot_token')
                            ->label('Bot token для уведомлений админу')
                            ->password()
                            ->revealable(),
                        TextInput::make('admin_telegram_chat_id')
                            ->label('Chat ID администратора')
                            ->maxLength(255),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $settings = SettingModel::current();
        $settings->fill($this->form->getState());
        $settings->save();

        Notification::make()
            ->title('Настройки сохранены')
            ->success()
            ->send();
    }
}
