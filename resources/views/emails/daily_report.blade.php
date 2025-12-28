<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Sales Report</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #1a1a1a;
            background-color: #f5f5f5;
            padding: 40px 20px;
        }
        .email-wrapper {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }
        .header {
            padding: 40px 40px 32px;
            border-bottom: 1px solid #e5e5e5;
        }
        .header-title {
            font-size: 20px;
            font-weight: 600;
            color: #1a1a1a;
            letter-spacing: -0.02em;
            margin-bottom: 8px;
        }
        .header-date {
            font-size: 13px;
            color: #6b7280;
            font-weight: 400;
        }
        .content {
            padding: 40px;
        }
        .table-wrapper {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        thead {
            border-bottom: 2px solid #e5e5e5;
        }
        th {
            text-align: left;
            padding: 12px 0;
            font-weight: 600;
            color: #1a1a1a;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        td {
            padding: 12px 0;
            color: #374151;
            border-bottom: 1px solid #f3f4f6;
        }
        tbody tr:last-child td {
            border-bottom: none;
        }
        .text-right {
            text-align: right;
        }
        .total-row {
            border-top: 2px solid #e5e5e5;
            font-weight: 600;
            color: #1a1a1a;
        }
        .total-row td {
            padding-top: 16px;
            border-bottom: none;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6b7280;
            font-size: 14px;
        }
        .footer {
            padding: 32px 40px;
            border-top: 1px solid #e5e5e5;
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
        }
        .footer-text {
            margin-bottom: 4px;
        }
        .footer-text:last-child {
            margin-bottom: 0;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="header">
            <div class="header-title">Daily Sales Report</div>
            <div class="header-date">{{ \Carbon\Carbon::parse($today ?? now()->toDateString())->format('F j, Y') }}</div>
        </div>

        <div class="content">
            @if(isset($soldProducts) && $soldProducts->isNotEmpty())
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-right">Quantity</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($soldProducts as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td class="text-right">{{ number_format($product->total_sold) }}</td>
                                </tr>
                            @endforeach
                            <tr class="total-row">
                                <td>Total</td>
                                <td class="text-right">{{ number_format($totalQuantity ?? 0) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-state">
                    No products were sold today.
                </div>
            @endif
        </div>

        <div class="footer">
            <div class="footer-text">{{ config('app.name') }}</div>
            <div class="footer-text">Generated at {{ now()->format('g:i A') }}</div>
        </div>
    </div>
</body>
</html>
