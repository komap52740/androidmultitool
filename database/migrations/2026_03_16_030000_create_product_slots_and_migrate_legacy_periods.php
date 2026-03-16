<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_slots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('duration_value');
            $table->string('duration_unit');
            $table->unsignedInteger('price');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('product_slot_id')->nullable()->after('product_id')->constrained()->nullOnDelete();
            $table->unsignedInteger('period_duration_value')->nullable()->after('period_label');
            $table->string('period_duration_unit')->nullable()->after('period_duration_value');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('price_6_hours')->default(0)->change();
            $table->unsignedInteger('price_24_hours')->default(0)->change();
            $table->unsignedInteger('price_7_days')->default(0)->change();
            $table->unsignedInteger('price_30_days')->default(0)->change();
        });

        $productRows = DB::table('products')
            ->select([
                'id',
                'duration_6_hours',
                'price_6_hours',
                'duration_24_hours',
                'price_24_hours',
                'duration_7_days',
                'price_7_days',
                'duration_30_days',
                'price_30_days',
            ])
            ->orderBy('id')
            ->get();

        foreach ($productRows as $product) {
            $slots = [
                [
                    'sort_order' => 1,
                    'duration_value' => max(1, (int) ($product->duration_6_hours ?: 6)),
                    'duration_unit' => 'hours',
                    'price' => (int) $product->price_6_hours,
                ],
                [
                    'sort_order' => 2,
                    'duration_value' => max(1, (int) ($product->duration_24_hours ?: 24)),
                    'duration_unit' => 'hours',
                    'price' => (int) $product->price_24_hours,
                ],
                $this->legacySlotDefinition((int) ($product->duration_7_days ?: 24 * 7), (int) $product->price_7_days, 3, preferDays: true),
                $this->legacySlotDefinition((int) ($product->duration_30_days ?: 24 * 30), (int) $product->price_30_days, 4, preferDays: true),
            ];

            foreach ($slots as $slot) {
                DB::table('product_slots')->insert([
                    'product_id' => $product->id,
                    'duration_value' => $slot['duration_value'],
                    'duration_unit' => $slot['duration_unit'],
                    'price' => $slot['price'],
                    'sort_order' => $slot['sort_order'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $slotMap = DB::table('product_slots')
            ->select(['id', 'product_id', 'sort_order'])
            ->get()
            ->groupBy('product_id')
            ->map(fn ($rows) => collect($rows)->keyBy('sort_order'));

        $legacySortMap = [
            '6_hours' => 1,
            '24_hours' => 2,
            '7_days' => 3,
            '30_days' => 4,
        ];

        $orders = DB::table('orders')
            ->select(['id', 'product_id', 'period', 'period_label', 'period_duration_hours'])
            ->orderBy('id')
            ->get();

        foreach ($orders as $order) {
            $updates = [];

            $sortOrder = $legacySortMap[$order->period] ?? null;
            $slotId = $sortOrder ? data_get($slotMap, $order->product_id . '.' . $sortOrder . '.id') : null;

            if ($slotId) {
                $updates['product_slot_id'] = $slotId;
            }

            [$value, $unit] = $this->legacySnapshot(
                (string) ($order->period_label ?? ''),
                (int) ($order->period_duration_hours ?? 0),
            );

            $updates['period_duration_value'] = $value;
            $updates['period_duration_unit'] = $unit;

            DB::table('orders')
                ->where('id', $order->id)
                ->update($updates);
        }
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('product_slot_id');
            $table->dropColumn([
                'period_duration_value',
                'period_duration_unit',
            ]);
        });

        Schema::dropIfExists('product_slots');
    }

    protected function legacySlotDefinition(int $hours, int $price, int $sortOrder, bool $preferDays = false): array
    {
        if ($preferDays && $hours % 24 === 0) {
            return [
                'sort_order' => $sortOrder,
                'duration_value' => max(1, (int) ($hours / 24)),
                'duration_unit' => 'days',
                'price' => $price,
            ];
        }

        return [
            'sort_order' => $sortOrder,
            'duration_value' => max(1, $hours),
            'duration_unit' => 'hours',
            'price' => $price,
        ];
    }

    protected function legacySnapshot(string $label, int $hours): array
    {
        $normalizedLabel = mb_strtolower($label);

        if (str_contains($normalizedLabel, 'месяц')) {
            return [max(1, (int) round($hours / (24 * 30))), 'months'];
        }

        if (str_contains($normalizedLabel, 'дн') && $hours > 0 && $hours % 24 === 0) {
            return [max(1, (int) ($hours / 24)), 'days'];
        }

        return [max(1, $hours ?: 24), 'hours'];
    }
};
