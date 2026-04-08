<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Status Updated</title>
    <style>
        body { margin: 0; padding: 0; background: #f3f7ff; font-family: Arial, sans-serif; color: #191c1e; }
        .wrapper { width: 100%; padding: 24px 12px; box-sizing: border-box; }
        .card { max-width: 640px; margin: 0 auto; background: #ffffff; border: 1px solid #d5d7dd; border-radius: 16px; overflow: hidden; }
        .header { background: linear-gradient(135deg, #1d4ed8, #f97316); color: #ffffff; padding: 24px; }
        .header h1 { margin: 0 0 8px; font-size: 22px; }
        .header p { margin: 0; opacity: 0.95; }
        .section { padding: 20px 24px; border-top: 1px solid #edf0f5; }
        .label { display: inline-block; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.06em; color: #6b7280; margin-bottom: 6px; }
        .value { font-size: 15px; color: #111827; }
        .status-grid { display: table; width: 100%; }
        .status-col { display: table-cell; width: 50%; vertical-align: top; }
        .status-pill { display: inline-block; margin-top: 6px; padding: 8px 12px; border-radius: 999px; font-size: 13px; font-weight: 700; }
        .old { background: #dbeafe; color: #1d4ed8; }
        .new { background: #ffedd5; color: #c2410c; }
        .footer { padding: 16px 24px 24px; font-size: 12px; color: #6b7280; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="card">
        <div class="header">
            <h1>Order Status Updated</h1>
            <p>Hi {{ $customerName }}, your order has a new status.</p>
        </div>

        <div class="section">
            <div class="label">Order</div>
            <div class="value">#{{ $order->id }}</div>
        </div>

        <div class="section">
            <div class="status-grid">
                <div class="status-col">
                    <div class="label">Previous Status</div>
                    <div class="status-pill old">{{ $previousStatusLabel }}</div>
                </div>
                <div class="status-col">
                    <div class="label">Current Status</div>
                    <div class="status-pill new">{{ $currentStatusLabel }}</div>
                </div>
            </div>
        </div>

        @if($statusNote !== '')
            <div class="section">
                <div class="label">Note</div>
                <div class="value">{{ $statusNote }}</div>
            </div>
        @endif

        <div class="footer">
            Thank you for using TicketGoo. You can sign in anytime to view your updated order details.
        </div>
    </div>
</div>
</body>
</html>
