<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('duration_6_hours')->default(6);
            $table->unsignedInteger('duration_24_hours')->default(24);
            $table->unsignedInteger('duration_7_days')->default(24 * 7);
            $table->unsignedInteger('duration_30_days')->default(24 * 30);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('period_label')->nullable();
            $table->unsignedInteger('period_duration_hours')->nullable();
        });

        $snapshots = [
            '6_hours' => ['label' => '6 часов', 'hours' => 6],
            '24_hours' => ['label' => '24 часа', 'hours' => 24],
            '7_days' => ['label' => '7 дней', 'hours' => 24 * 7],
            '30_days' => ['label' => '30 дней', 'hours' => 24 * 30],
        ];

        DB::table('orders')
            ->select(['id', 'period'])
            ->orderBy('id')
            ->get()
            ->each(function (object $order) use ($snapshots): void {
                $snapshot = $snapshots[$order->period] ?? ['label' => (string) $order->period, 'hours' => 24];

                DB::table('orders')
                    ->where('id', $order->id)
                    ->update([
                        'period_label' => $snapshot['label'],
                        'period_duration_hours' => $snapshot['hours'],
                    ]);
            });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'period_label',
                'period_duration_hours',
            ]);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'duration_6_hours',
                'duration_24_hours',
                'duration_7_days',
                'duration_30_days',
            ]);
        });
    }
};
