<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Tells the buyer their order was confirmed and will be delivered to their address.
 */
class OrderConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "Your JPeps order {$this->order->reference} is confirmed");
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.orders.confirmed', with: ['order' => $this->order->loadMissing('items')]);
    }
}
