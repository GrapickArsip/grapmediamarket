<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; }
        .header { border-bottom: 3px solid #2563eb; padding-bottom: 18px; margin-bottom: 24px; }
        .brand { font-size: 24px; font-weight: bold; color: #172554; }
        .brand span { color: #2563eb; }
        .muted { color: #64748b; }
        .right { text-align: right; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #eff6ff; color: #1e3a8a; text-align: left; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 10px; }
        .total { font-size: 16px; font-weight: bold; background: #eff6ff; }
        .status { display: inline-block; padding: 6px 10px; background: #eff6ff; color: #1d4ed8; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td style="border:0"><div class="brand">GRAP<span>MEDIA</span></div><div class="muted">Jasa Digital Profesional</div></td>
                <td class="right" style="border:0"><strong>INVOICE</strong><br>{{ $order->invoice_number }}<br><span class="muted">{{ $order->created_at->format('d M Y') }}</span></td>
            </tr>
        </table>
    </div>

    <table>
        <tr>
            <td style="border:0"><strong>Ditagihkan kepada</strong><br>{{ $order->customer_name }}<br>{{ $order->customer_email }}<br>{{ $order->customer_phone }}</td>
            <td class="right" style="border:0"><strong>Status pembayaran</strong><br><span class="status">{{ $order->payment_status }}</span></td>
        </tr>
    </table>

    <h3>Rincian layanan</h3>
    <table>
        <thead><tr><th>Layanan</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
        <tbody>
            @foreach($order->items as $item)
                <tr><td>{{ $item->service_name }}</td><td>{{ $item->quantity }}</td><td>Rp{{ number_format($item->price, 0, ',', '.') }}</td><td>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td></tr>
            @endforeach
            <tr><td colspan="3" class="right"><strong>Subtotal</strong></td><td>Rp{{ number_format($order->subtotal, 0, ',', '.') }}</td></tr>
            <tr><td colspan="3" class="right"><strong>Diskon</strong></td><td>Rp{{ number_format($order->discount, 0, ',', '.') }}</td></tr>
            <tr class="total"><td colspan="3" class="right">TOTAL</td><td>Rp{{ number_format($order->total, 0, ',', '.') }}</td></tr>
        </tbody>
    </table>

    <p class="muted" style="margin-top:30px">Terima kasih telah mempercayakan kebutuhan Anda kepada GRAPMEDIA.</p>
</body>
</html>
