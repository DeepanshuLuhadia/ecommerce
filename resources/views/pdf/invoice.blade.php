<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_number }}</title>
    <style>
        body { font-family: sans-serif; color: #333; }
        .header { text-align: center; margin-bottom: 50px; }
        .invoice-box { max-width: 800px; margin: auto; }
        table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
        table td { padding: 10px; vertical-align: top; }
        table tr.heading td { background: #eee; border-bottom: 1px solid #ddd; font-weight: bold; }
        table tr.item td { border-bottom: 1px solid #eee; }
        table tr.total td:nth-child(2) { border-top: 2px solid #eee; font-weight: bold; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="header">
            <h1>{{ config('company.name') }}</h1>
            <p style="font-size: 12px; color: #666; margin-top: -10px;">
                {{ config('company.address') }}<br>
                Phone: {{ config('company.phone') }} | Email: {{ config('company.email') }}<br>
                GSTIN: {{ config('company.gstin') }}
            </p>
            <div style="margin-top: 20px; border-top: 1px solid #eee; padding-top: 20px;">
                <span style="font-size: 24px; font-weight: bold; color: #333;">INVOICE</span><br>
                <span style="color: #666;">#: {{ $order->order_number }}</span><br>
                <span style="color: #666;">Date: {{ $order->created_at->format('d M Y') }}</span>
            </div>
        </div>

        <table>
            <tr>
                <td>
                    <strong>Billed To:</strong><br>
                    {{ $order->user->name ?? 'Guest' }}<br>
                    {{ $order->shipping_address }}
                </td>
            </tr>
        </table>

        <table style="margin-top: 30px;">
            <tr class="heading">
                <td>Item</td>
                <td>Price</td>
                <td>Qty</td>
                <td>Total</td>
            </tr>

            @foreach($order->items as $item)
            <tr class="item">
                <td>{{ $item->product->name }}</td>
                <td>{{ $order->currency }} {{ number_format($item->price, 2) }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $order->currency }} {{ number_format($item->total, 2) }}</td>
            </tr>
            @endforeach

            <tr class="total">
                <td></td>
                <td></td>
                <td>Total:</td>
                <td>{{ $order->currency }} {{ number_format($order->total_amount, 2) }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
