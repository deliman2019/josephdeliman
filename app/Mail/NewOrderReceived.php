<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Tells the shop a customer placed an order that is waiting to be confirmed.
 */
class NewOrderReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: "New order {$this->order->reference} · ".Product::peso($this->order->total));
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.orders.received', with: ['order' => $this->order->loadMissing('items')]);
    }
}
