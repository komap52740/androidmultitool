<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Setting>
 */
class SettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'payment_card_number' => '2202202623456789',
            'payment_recipient_name' => 'Игорь И.',
            'payment_bank_name' => 'Т-Банк',
            'payment_comment' => 'Оплата аренды UnlockRental',
            'sbp_phone' => '+7 999 123-45-67',
            'telegram_contact' => '@unlockrental_support',
            'support_email' => 'support@unlockrental.ru',
            'admin_telegram_bot_token' => null,
            'admin_telegram_chat_id' => null,
        ];
    }
}
