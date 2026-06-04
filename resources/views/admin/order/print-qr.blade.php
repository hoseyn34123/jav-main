<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>QR Code سفارش #{{ $order->id }}</title>
    <style>
        @page {
            size: A6 portrait;
            margin: 0;
        }

        body {
            font-family: sans-serif;
            margin: 0;
            padding: 0;
            background: white;
            text-align: center;
        }

        .container {
            width: 100%;
            height: 100%;
            padding-top: 20mm;
            box-sizing: border-box;
        }

        .show-print {
            display: none;
        }

        @media print {
            .no-print {
                display: none;
            }

            .show-print {
                display: block;
                font-size: 10pt;
                margin-top: 10mm;
            }

            html, body {
                width: 105mm;
                height: 148mm;
            }
        }

        button {
            margin-top: 30px;
            font-size: 16px;
            padding: 10px 20px;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="container">
        {!! QrCode::size(200)->generate(route('order-confirm-delivery', $order->id) . '?token=' . $order->delivery_token) !!}
        <p class="show-print">برای تکمیل سفارش، کد بالا را با دوربین اسکن کنید.</p>
        <p class="no-print">روی دکمه زیر کلیک کنید، پرینت بگیرید و روی بسته بچسبانید.</p>
    </div>

    <button class="no-print" onclick="window.print()">🖨️ چاپ</button>

</body>
</html>
