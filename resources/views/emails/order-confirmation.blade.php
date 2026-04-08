<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TicketGoo Booking Confirmation</title>
    <style>
        body { margin: 0; padding: 0; background: #f3f7ff; font-family: Arial, sans-serif; color: #191c1e; }
        .wrapper { width: 100%; padding: 24px 12px; box-sizing: border-box; }
        .card { max-width: 640px; margin: 0 auto; background: #ffffff; border: 1px solid #d5d7dd; border-radius: 16px; overflow: hidden; }
        .header { background: linear-gradient(135deg, #1d4ed8, #f97316); color: #ffffff; padding: 24px; }
        .header h1 { margin: 0 0 8px; font-size: 24px; }
        .header p { margin: 0; opacity: 0.95; }
        .section { padding: 20px 24px; border-top: 1px solid #edf0f5; }
        .section h2 { margin: 0 0 12px; font-size: 16px; color: #111827; }
        .meta { font-size: 14px; color: #374151; line-height: 1.65; }
        .meta strong { color: #111827; }
        .tickets { width: 100%; border-collapse: collapse; font-size: 14px; }
        .tickets th, .tickets td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #eef2f7; }
        .tickets th { color: #6b7280; font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: 0.04em; }
        .total { text-align: right; font-size: 18px; font-weight: 800; color: #1d4ed8; padding-top: 14px; }
        .footer { padding: 16px 24px 24px; font-size: 12px; color: #6b7280; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="card">
        <div class="header">
            <h1>Booking Confirmed</h1>
            <p>Hi {{ $customerName }}, your payment was successful and your booking is now confirmed.</p>
        </div>

        <div class="section">
            <h2>Order Details</h2>
            <div class="meta">
                <div><strong>Order ID:</strong> #{{ $order->id }}</div>
                <div><strong>Order Date:</strong> {{ optional($order->created_at)->format('Y-m-d H:i') }}</div>
                <div><strong>Event:</strong> {{ $eventTitle }}</div>
                <div><strong>Tickets:</strong> {{ $totalTickets }}</div>
            </div>
        </div>

        <div class="section">
            <h2>Ticket Summary</h2>
            <table class="tickets" role="presentation">
                <thead>
                <tr>
                    <th>Ticket</th>
                    <th>Qty</th>
                    <th>Unit</th>
                    <th>Total</th>
                </tr>
                </thead>
                <tbody>
                @foreach($lineItems as $item)
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>{{ currency_symbol($item['currency']) }}{{ number_format((float) $item['unit_price'], 2) }}</td>
                        <td>{{ currency_symbol($item['currency']) }}{{ number_format((float) $item['total_price'], 2) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div class="total">
                Final Total: {{ currency_symbol(optional($order->event)->currency_code) }}{{ number_format((float) $order->final_total, 2) }}
            </div>
        </div>

        <div class="footer">
            You can log in to TicketGoo anytime to track your order status and receive updates.
        </div>
    </div>
</div>
</body>
</html>
