<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /** @use HasFactory<\Database\Factories\SettingFactory> */
    use HasFactory;

    protected $fillable = [
        'payment_card_number',
        'payment_recipient_name',
        'payment_bank_name',
        'payment_comment',
        'sbp_phone',
        'telegram_contact',
        'support_email',
        'admin_telegram_bot_token',
        'admin_telegram_chat_id',
    ];

    public static function current(): self
    {
        return static::query()->first() ?? static::query()->create([
            'payment_card_number' => '',
            'payment_recipient_name' => '',
            'payment_bank_name' => '',
            'payment_comment' => '',
            'sbp_phone' => '',
            'telegram_contact' => '@unlockrental',
            'support_email' => 'support@unlockrental.ru',
        ]);
    }
}
