<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('payment_card_number')->nullable();
            $table->string('payment_recipient_name')->nullable();
            $table->string('payment_bank_name')->nullable();
            $table->string('payment_comment')->nullable();
            $table->string('sbp_phone')->nullable();
            $table->string('telegram_contact')->nullable();
            $table->string('support_email')->nullable();
            $table->string('admin_telegram_bot_token')->nullable();
            $table->string('admin_telegram_chat_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
