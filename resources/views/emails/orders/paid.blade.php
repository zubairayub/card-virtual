<x-mail::message>
# Your card is ready!

Hi {{ $order->billing_name }},

Thank you for your order! Your custom card{{ $order->items->count() > 1 ? 's are' : ' is' }} attached to this email as PDF{{ $order->items->count() > 1 ? 's' : '' }}, ready to print or share digitally.

**Order number:** {{ $order->order_number }}

<x-mail::table>
| Item | Qty | Total |
|------|:---:|------:|
@foreach ($order->items as $item)
| {{ $item->name }} | {{ $item->quantity }} | ${{ number_format($item->total, 2) }} |
@endforeach
| | **Grand Total** | **${{ number_format($order->total, 2) }}** |
</x-mail::table>

@auth
<x-mail::button :url="route('account.orders.show', $order)">
View order in your account
</x-mail::button>
@endauth

If you have any questions about your order, just reply to this email and we'll be happy to help.

Thanks for choosing CardVirtual,<br>
The {{ \App\Models\Setting::get('site_name', 'CardVirtual') }} team
</x-mail::message>
