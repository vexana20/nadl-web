<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Status Pesanan</title>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #0a0a0a;">
    <div style="max-width: 600px; margin: 0 auto; background-color: #141414; border-radius: 16px; overflow: hidden; margin-top: 40px; margin-bottom: 40px;">
        
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #c9a962, #a88b45); padding: 30px; text-align: center;">
            <h1 style="margin: 0; color: #000; font-size: 28px; font-weight: 800; letter-spacing: 4px;">NADL</h1>
            <p style="margin: 8px 0 0 0; color: rgba(0,0,0,0.7); font-size: 12px; letter-spacing: 2px;">Y2K STREETWEAR</p>
        </div>
        
        <!-- Content -->
        <div style="padding: 40px 30px;">
            <h2 style="color: #ffffff; margin: 0 0 10px 0; font-size: 22px;">Update Status Pesanan</h2>
            <p style="color: rgba(255,255,255,0.6); margin: 0 0 30px 0;">Pesanan #{{ $order->code }}</p>
            
            <!-- Status Badge -->
            <div style="text-align: center; padding: 25px; background: rgba(201, 169, 98, 0.1); border-radius: 12px; margin-bottom: 30px;">
                @php
                    $statusColor = match($order->status) {
                        'paid' => '#10b981',
                        'processing' => '#3b82f6',
                        'shipped' => '#8b5cf6',
                        'completed' => '#14b8a6',
                        'cancelled' => '#ef4444',
                        default => '#f59e0b',
                    };
                    $statusLabel = match($order->status) {
                        'pending' => 'Menunggu Pembayaran',
                        'paid' => 'Pembayaran Berhasil',
                        'processing' => 'Sedang Diproses',
                        'shipped' => 'Dalam Pengiriman',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => ucfirst($order->status),
                    };
                @endphp
                <span style="display: inline-block; padding: 12px 24px; background-color: {{ $statusColor }}; color: white; border-radius: 50px; font-weight: 600; font-size: 14px;">
                    {{ $statusLabel }}
                </span>
            </div>
            
            <p style="color: rgba(255,255,255,0.8); font-size: 16px; line-height: 1.6; margin-bottom: 30px;">
                {{ $statusMessage }}
            </p>
            
            <!-- Order Details -->
            <div style="background: rgba(255,255,255,0.05); border-radius: 12px; padding: 20px; margin-bottom: 30px;">
                <h3 style="color: #c9a962; margin: 0 0 15px 0; font-size: 14px; letter-spacing: 1px;">DETAIL PESANAN</h3>
                
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="color: rgba(255,255,255,0.5); padding: 8px 0; font-size: 14px;">Kode Pesanan</td>
                        <td style="color: #ffffff; padding: 8px 0; font-size: 14px; text-align: right; font-weight: 600;">{{ $order->code }}</td>
                    </tr>
                    <tr>
                        <td style="color: rgba(255,255,255,0.5); padding: 8px 0; font-size: 14px;">Nama</td>
                        <td style="color: #ffffff; padding: 8px 0; font-size: 14px; text-align: right;">{{ $order->name }}</td>
                    </tr>
                    <tr>
                        <td style="color: rgba(255,255,255,0.5); padding: 8px 0; font-size: 14px;">Total</td>
                        <td style="color: #c9a962; padding: 8px 0; font-size: 16px; text-align: right; font-weight: 700;">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>
            
            <!-- Items -->
            <div style="background: rgba(255,255,255,0.05); border-radius: 12px; padding: 20px; margin-bottom: 30px;">
                <h3 style="color: #c9a962; margin: 0 0 15px 0; font-size: 14px; letter-spacing: 1px;">PRODUK</h3>
                
                @foreach($order->items as $item)
                <div style="display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <span style="color: rgba(255,255,255,0.8); font-size: 14px;">{{ $item->product_name }} x{{ $item->qty }}</span>
                    <span style="color: #ffffff; font-size: 14px;">Rp {{ number_format($item->line_total, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>
            
            @if($order->status === 'pending')
            <div style="text-align: center;">
                <a href="{{ route('payment.show', $order->code) }}" 
                   style="display: inline-block; padding: 16px 40px; background: linear-gradient(135deg, #c9a962, #a88b45); color: #000; text-decoration: none; border-radius: 50px; font-weight: 700; font-size: 14px;">
                    BAYAR SEKARANG
                </a>
                <p style="color: rgba(255,255,255,0.5); font-size: 12px; margin-top: 15px;">
                    ⚠️ Pesanan akan dibatalkan otomatis jika tidak dibayar dalam 1 jam
                </p>
            </div>
            @endif
        </div>
        
        <!-- Footer -->
        <div style="padding: 25px 30px; background: rgba(0,0,0,0.3); text-align: center;">
            <p style="color: rgba(255,255,255,0.4); font-size: 12px; margin: 0;">
                © {{ date('Y') }} NADL. Jika ada pertanyaan, hubungi kami.
            </p>
        </div>
    </div>
</body>
</html>
