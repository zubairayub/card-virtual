<?php

namespace App\Jobs;

use App\Mail\OrderPaidMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CardRenderer;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProcessOrderDeliveryJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 30;

    public function __construct(public Order $order)
    {
    }

    public function handle(CardRenderer $renderer): void
    {
        $this->order->load('items');

        foreach ($this->order->items as $item) {
            try {
                $this->generatePdfForItem($item, $renderer);
            } catch (\Throwable $e) {
                Log::error('Failed to generate PDF for order item', [
                    'order_id' => $this->order->id,
                    'item_id' => $item->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        try {
            Mail::to($this->order->billing_email)
                ->send(new OrderPaidMail($this->order->fresh('items')));

            $this->order->update(['email_sent' => true]);
        } catch (\Throwable $e) {
            Log::error('Failed to send order email', [
                'order_id' => $this->order->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    protected function generatePdfForItem(OrderItem $item, CardRenderer $renderer): void
    {
        if ($item->generated_pdf_path && Storage::disk('local')->exists($item->generated_pdf_path)) {
            return;
        }

        $design = is_array($item->design_data) ? $item->design_data : [];
        $width = $item->width ?: ($design['width'] ?? 1050);
        $height = $item->height ?: ($design['height'] ?? 600);

        $cardHtml = $renderer->renderHtml(array_merge($design, ['width' => $width, 'height' => $height]));

        $widthPt = $width * 0.75;
        $heightPt = $height * 0.75;

        $html = view('pdf.card', [
            'order' => $this->order,
            'item' => $item,
            'cardHtml' => $cardHtml,
            'width' => $width,
            'height' => $height,
        ])->render();

        $pdf = Pdf::loadHTML($html)
            ->setPaper([0, 0, $widthPt, $heightPt], 'landscape')
            ->setOptions([
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'defaultFont' => 'sans-serif',
                'dpi' => 150,
            ]);

        $directory = "orders/{$this->order->order_number}";
        $filename = Str::slug($item->name) . '-' . $item->id . '.pdf';
        $path = "{$directory}/{$filename}";

        Storage::disk('local')->put($path, $pdf->output());

        $item->update(['generated_pdf_path' => $path]);
    }
}
