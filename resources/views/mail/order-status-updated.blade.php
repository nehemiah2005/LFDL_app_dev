@component('mail::message')
# Order update

Hi {{ $order->customer_name }},

Your LFDL order **#{{ $order->id }}** is now **{{ ucfirst($order->status) }}**.

Order total: **${{ number_format((float) $order->total, 2) }}**

Thanks for shopping with LFDL.
@endcomponent