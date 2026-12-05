<div style="font-family:Arial,sans-serif;color:#25272b;max-width:560px">
    <h2 style="color:#a94e0b">{{ config('app.name') }}</h2>
    <p>Hello {{ $order->name }},</p>
    <p>Your order <strong>{{ $order->number }}</strong> is now: <strong>{{ $order->statusLabel() }}</strong>.</p>
    <table width="100%" cellpadding="6" style="border-collapse:collapse">
        @foreach ($order->items as $item)
            <tr style="border-bottom:1px solid #ebe8e3"><td>{{ $item->name }} × {{ $item->qty }}</td><td align="right">৳{{ number_format($item->price * $item->qty) }}</td></tr>
        @endforeach
        @if ($order->discount)<tr><td>Discount</td><td align="right">−৳{{ number_format($order->discount) }}</td></tr>@endif
        <tr><td>Delivery</td><td align="right">৳{{ number_format($order->shipping) }}</td></tr>
        <tr><td><strong>Total</strong></td><td align="right"><strong>৳{{ number_format($order->total) }}</strong></td></tr>
    </table>
    <p>Payment: {{ $order->payment_method }} ({{ $order->paymentLabel() }})</p>
    <p><a href="{{ route('frontend.track_order', ['order' => $order->number]) }}">Track your order</a></p>
</div>
