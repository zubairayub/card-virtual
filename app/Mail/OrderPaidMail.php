<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OrderPaidMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your CardVirtual order is ready - #' . $this->order->order_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.orders.paid',
            with: [
                'order' => $this->order,
            ],
        );
    }

    public function attachments(): array
    {
        $attachments = [];
        foreach ($this->order->items as $item) {
            if ($item->generated_pdf_path && Storage::disk('local')->exists($item->generated_pdf_path)) {
                $attachments[] = Attachment::fromStorageDisk('local', $item->generated_pdf_path)
                    ->as(Str::slug($item->name) . '.pdf')
                    ->withMime('application/pdf');
            }
        }
        return $attachments;
    }
}
