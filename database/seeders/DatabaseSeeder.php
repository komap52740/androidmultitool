<?php

namespace Database\Seeders;

use App\Enums\AccountStatus;
use App\Enums\DurationUnit;
use App\Models\Account;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Setting::factory()->create();

        User::factory()->create([
            'name' => 'Администратор UnlockRental',
            'email' => 'admin@unlockrental.ru',
            'is_admin' => true,
            'password' => Hash::make('Admin12345!'),
        ]);

        User::factory()->create([
            'name' => 'Тестовый клиент',
            'email' => 'client@example.com',
            'password' => Hash::make('Client12345!'),
        ]);

        $products = collect([
            [
                'name' => 'UnlockTool Xiaomi',
                'slug' => 'unlocktool-xiaomi',
                'short_description' => 'Аренда готового аккаунта UnlockTool для ремонта, разблокировки и сервисных операций по Xiaomi.',
                'description' => '<p>UnlockTool Xiaomi подходит для сервисных центров, которым нужен быстрый доступ без подписок и автоматических платёжных шлюзов.</p><p>После подтверждения оплаты система автоматически выдаёт свободный аккаунт и отправляет доступ на email клиента.</p>',
                'screenshots' => ['products/unlocktool-xiaomi.svg'],
                'duration_6_hours' => 6,
                'price_6_hours' => 0,
                'duration_24_hours' => 24,
                'price_24_hours' => 0,
                'duration_7_days' => 24 * 7,
                'price_7_days' => 0,
                'duration_30_days' => 24 * 30,
                'price_30_days' => 0,
                'sort_order' => 1,
                'slots' => [
                    ['duration_value' => 6, 'duration_unit' => DurationUnit::Hours, 'price' => 390, 'sort_order' => 1],
                    ['duration_value' => 24, 'duration_unit' => DurationUnit::Hours, 'price' => 690, 'sort_order' => 2],
                    ['duration_value' => 7, 'duration_unit' => DurationUnit::Days, 'price' => 2490, 'sort_order' => 3],
                    ['duration_value' => 1, 'duration_unit' => DurationUnit::Months, 'price' => 7990, 'sort_order' => 4],
                ],
            ],
            [
                'name' => 'FRP Samsung',
                'slug' => 'frp-samsung',
                'short_description' => 'Готовые аккаунты для снятия FRP и сервисных работ по Samsung с ручной оплатой и мгновенной выдачей.',
                'description' => '<p>FRP Samsung рассчитан на мастерские, которым нужно быстро выдать временный доступ сотруднику или клиенту.</p><p>Покупатель получает реквизиты, отправляет чек в Telegram и после подтверждения получает логин и пароль на email.</p>',
                'screenshots' => ['products/frp-samsung.svg'],
                'duration_6_hours' => 6,
                'price_6_hours' => 0,
                'duration_24_hours' => 24,
                'price_24_hours' => 0,
                'duration_7_days' => 24 * 7,
                'price_7_days' => 0,
                'duration_30_days' => 24 * 30,
                'price_30_days' => 0,
                'sort_order' => 2,
                'slots' => [
                    ['duration_value' => 6, 'duration_unit' => DurationUnit::Hours, 'price' => 320, 'sort_order' => 1],
                    ['duration_value' => 24, 'duration_unit' => DurationUnit::Hours, 'price' => 590, 'sort_order' => 2],
                    ['duration_value' => 7, 'duration_unit' => DurationUnit::Days, 'price' => 2190, 'sort_order' => 3],
                    ['duration_value' => 1, 'duration_unit' => DurationUnit::Months, 'price' => 6990, 'sort_order' => 4],
                ],
            ],
            [
                'name' => 'DFT Pro Huawei',
                'slug' => 'dft-pro-huawei',
                'short_description' => 'Помесячная и почасовая аренда DFT Pro для Huawei/Honor с предзагруженными аккаунтами.',
                'description' => '<p>DFT Pro Huawei даёт сервисному центру доступ к проверенному аккаунту из внутреннего пула.</p><p>Аккаунты добавляются администратором заранее, а выдача и срок действия считаются автоматически.</p>',
                'screenshots' => ['products/dft-pro-huawei.svg'],
                'duration_6_hours' => 6,
                'price_6_hours' => 0,
                'duration_24_hours' => 24,
                'price_24_hours' => 0,
                'duration_7_days' => 24 * 7,
                'price_7_days' => 0,
                'duration_30_days' => 24 * 30,
                'price_30_days' => 0,
                'sort_order' => 3,
                'slots' => [
                    ['duration_value' => 6, 'duration_unit' => DurationUnit::Hours, 'price' => 450, 'sort_order' => 1],
                    ['duration_value' => 24, 'duration_unit' => DurationUnit::Hours, 'price' => 850, 'sort_order' => 2],
                    ['duration_value' => 7, 'duration_unit' => DurationUnit::Days, 'price' => 2890, 'sort_order' => 3],
                    ['duration_value' => 1, 'duration_unit' => DurationUnit::Months, 'price' => 8990, 'sort_order' => 4],
                ],
            ],
        ])->map(function (array $attributes): Product {
            $slots = $attributes['slots'];
            unset($attributes['slots']);

            $product = Product::query()->create($attributes);
            $product->slots()->createMany($slots);

            return $product;
        });

        $products->each(function (Product $product, int $index): void {
            $accountsCount = $index === 0 ? 4 : 3;

            foreach (range(1, $accountsCount) as $number) {
                Account::query()->create([
                    'product_id' => $product->id,
                    'username' => Str::slug($product->slug, '_') . "_{$number}",
                    'password' => 'UnlockDemo' . ($index + 1) . $number . '!',
                    'status' => AccountStatus::Available,
                ]);
            }
        });
    }
}
