<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.6;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #333;
        }
        .header-left h1 {
            font-size: 28px;
            color: #1a1a1a;
            margin-bottom: 5px;
        }
        .header-left p {
            color: #666;
            font-size: 11px;
        }
        .header-right {
            text-align: right;
        }
        .header-right h2 {
            font-size: 20px;
            color: #1a1a1a;
            margin-bottom: 10px;
        }
        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .info-box {
            flex: 1;
            margin-right: 20px;
        }
        .info-box:last-child {
            margin-right: 0;
        }
        .info-box h3 {
            font-size: 14px;
            color: #1a1a1a;
            margin-bottom: 10px;
            text-transform: uppercase;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .info-box p {
            margin: 5px 0;
            color: #666;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        thead {
            background-color: #f5f5f5;
        }
        th {
            padding: 12px;
            text-align: left;
            font-weight: bold;
            color: #1a1a1a;
            border-bottom: 2px solid #333;
            font-size: 11px;
            text-transform: uppercase;
        }
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #ddd;
            font-size: 11px;
        }
        tbody tr:hover {
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .total-section {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
        }
        .total-box {
            width: 300px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #ddd;
        }
        .total-row.final {
            border-top: 2px solid #333;
            border-bottom: 2px solid #333;
            margin-top: 10px;
            padding-top: 15px;
            padding-bottom: 15px;
            font-size: 16px;
            font-weight: bold;
        }
        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #666;
            font-size: 10px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-pending { background-color: #fef3c7; color: #92400e; }
        .status-processing { background-color: #dbeafe; color: #1e40af; }
        .status-shipped { background-color: #e9d5ff; color: #6b21a8; }
        .status-delivered { background-color: #d1fae5; color: #065f46; }
        .status-cancelled { background-color: #fee2e2; color: #991b1b; }
        .status-returned { background-color: #fed7aa; color: #9a3412; }
        .status-refunded { background-color: #e5e7eb; color: #374151; }
        .status-failed { background-color: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="header-left">
                <h1>INVOICE</h1>
                <p>{{ config('app.name') }}</p>
            </div>
            <div class="header-right">
                <h2>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</h2>
                <p>Date: {{ $order->created_at?->format('F d, Y') ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="info-section">
            <div class="info-box">
                <h3>Bill To</h3>
                <p><strong>{{ $order->user->name ?? 'N/A' }}</strong></p>
                <p>{{ $order->user->email ?? 'N/A' }}</p>
            </div>
            <div class="info-box">
                <h3>Order Information</h3>
                <p><strong>Order Date:</strong> {{ $order->created_at?->format('F d, Y H:i') ?? 'N/A' }}</p>
                <p><strong>Status:</strong> 
                    <span class="status-badge status-{{ str_replace('_', '-', $order->status) }}">
                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                    </span>
                </p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th class="text-center">Quantity</th>
                    <th class="text-right">Unit Price</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($order->items as $item)
                    <tr>
                        <td>{{ $item->product->name ?? 'Product Deleted' }}</td>
                        <td class="text-center">{{ $item->quantity ?? 0 }}</td>
                        <td class="text-right">${{ number_format($item->price ?? 0, 2) }}</td>
                        <td class="text-right">${{ number_format(($item->price ?? 0) * ($item->quantity ?? 0), 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No items found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="total-section">
            <div class="total-box">
                <div class="total-row final">
                    <span>Total Amount:</span>
                    <span>${{ number_format($order->total_amount ?? 0, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>Thank you for your business!</p>
            <p>{{ config('app.name') }} - {{ config('app.url') }}</p>
        </div>
    </div>
</body>
</html>

