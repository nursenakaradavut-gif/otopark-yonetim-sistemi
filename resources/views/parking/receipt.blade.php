<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Otopark Makbuzu - {{ $record->vehicle->plate_number }}</title>
    <style>
        @page { margin: 0; }
        body { 
            font-family: 'DejaVu Sans', sans-serif; /* Türkçe karakter desteği */
            font-size: 12px; 
            margin: 0; 
            padding: 20px;
            color: #333;
        }
        .receipt-container {
            width: 100%;
            max-width: 300px;
            margin: auto;
            border: 1px solid #eee;
            padding: 15px;
        }
        .header {
            text-align: center;
            border-bottom: 2px dashed #444;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #1e40af;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 5px 0;
        }
        .label {
            color: #666;
            font-weight: bold;
            width: 40%;
        }
        .value {
            text-align: right;
            font-weight: bold;
        }
        .total-section {
            border-top: 2px dashed #444;
            padding-top: 10px;
            text-align: center;
        }
        .price {
            font-size: 22px;
            font-weight: 900;
            margin: 10px 0;
        }
        .qr-section {
            margin-top: 20px;
            text-align: center;
        }
        .footer {
            text-align: center;
            font-size: 10px;
            color: #999;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div class="header">
            <div class="logo">🅿️ OTO-PARK</div>
            <p style="margin: 5px 0;">Merkez Şubesi - İstanbul</p>
            <small>Fiş No: #000{{ $record->id }}</small>
        </div>

        <table class="info-table">
            <tr>
                <td class="label">ARAÇ PLAKA</td>
                <td class="value">{{ strtoupper($record->vehicle->plate_number) }}</td>
            </tr>
            <tr>
                <td class="label">PARK YERİ</td>
                <td class="value">{{ $record->slot->slot_number }}</td>
            </tr>
            <tr>
                <td class="label">GİRİŞ SAATİ</td>
                <td class="value">{{ \Carbon\Carbon::parse($record->entry_time)->format('d.m.Y H:i') }}</td>
            </tr>
            <tr>
                <td class="label">ÇIKIŞ SAATİ</td>
                <td class="value">{{ \Carbon\Carbon::parse($record->exit_time)->format('d.m.Y H:i') }}</td>
            </tr>
            <tr>
                <td class="label">TOPLAM SÜRE</td>
                <td class="value">{{ ceil(\Carbon\Carbon::parse($record->entry_time)->diffInMinutes($record->exit_time) / 60) }} Saat</td>
            </tr>
        </table>

        <div class="total-section">
            <p style="margin: 0; font-size: 10px;">ÖDENECEK TUTAR (KDV DAHİL)</p>
            <div class="price">{{ number_format($record->total_price, 2) }} TL</div>
        </div>

        <div class="qr-section">
            {!! QrCode::size(100)->generate($record->id) !!}
            <p style="font-size: 9px; font-weight: bold; margin-top: 5px;">Çıkışta bu kodu okutunuz</p>
        </div>

        <div class="footer">
            <p>Bizi tercih ettiğiniz için teşekkürler!</p>
            <p>www.otoparksistemi.test</p>
        </div>
    </div>
</body>
</html>