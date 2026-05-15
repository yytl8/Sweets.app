<!DOCTYPE html>
<html lang="ar">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلب رقم #{{ $order->id }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            direction: rtl;
            text-align: right;
            line-height: 1.6;
        }

        .header,
        .section {
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;
        }

        .text-center {
            text-align: center;
        }

        .text-end {
            text-align: left;
        }

        .fw-bold {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h2 class="header">تفاصيل الطلب #{{ $order->id }}</h2>

    <div class="section">
        <p><strong>اسم المستخدم:</strong> {{ $order->user->name ?? 'غير معروف' }}</p>
        <p><strong>تاريخ الطلب:</strong> {{ $order->created_at->format('d-m-Y') }}</p>
        <p><strong>حالة الطلب:</strong> {{ $order->status }}</p>
        <p><strong>حالة الدفع:</strong> {{ $order->payment_status ?? 'غير مدفوعة' }}</p>
        </div>

    <h4>تفاصيل المنتجات:</h4>
    <table>
        <thead>
            <tr>
                <th>المنتج</th>
                <th class="text-center">السعر</th>
                <th class="text-center">الكمية</th>
                <th class="text-center">الإجمالي</th>
                </tr>
            </thead>
        <tbody>
            @foreach ($order->orderItems as $item)
                <tr>
                    <td>
                        {{ $item->product->name ?? 'منتج محذوف' }}<br>
                        <small class="text-muted">المتجر:
                            {{ $item->product->store->name ?? 'غير متوفر' }}</small>
                        </td>
                    <td class="text-center">{{ number_format($item->price, 2) }} ر.س</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-center">{{ number_format($item->price * $item->quantity, 2) }}
                        ر.س</td>
                    </tr>
            @endforeach
            <tr>
                <td colspan="3" class="text-end fw-bold">الإجمالي الكلي:</td>
                <td class="text-center fw-bold">{{ number_format($order->total_price, 2) }} ر.س</td>
                </tr>
            </tbody>
        </table>
</body>

</html>
