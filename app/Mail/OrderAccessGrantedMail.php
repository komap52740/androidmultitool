<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderAccessGrantedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order,
        public ?Setting $settings = null,
    ) {
        $this->order = $order->loadMissing('product', 'account');
        $this->settings = $settings ?? Setting::current();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Доступ к {$this->order->product->name} активирован",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.orders.access-granted',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
