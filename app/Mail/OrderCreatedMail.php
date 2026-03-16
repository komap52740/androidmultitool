<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderCreatedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order,
        public ?Setting $settings = null,
    ) {
        $this->order = $order->loadMissing('product');
        $this->settings = $settings ?? Setting::current();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Заказ {$this->order->order_number} принят",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.orders.created',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
