<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota Service - {{ $serviceNote->note_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            line-height: 1.4;
            color: #000;
            background: #fff;
        }
        
        .nota-container {
            width: 80mm;
            margin: 0 auto;
            padding: 10px;
            border: 1px dashed #000;
        }
        
        .header {
            text-align: center;
            border-bottom: 1px solid #000;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        
        .shop-name {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .shop-address {
            font-size: 10px;
            margin-bottom: 2px;
        }
        
        .nota-info {
            margin-bottom: 15px;
        }
        
        .nota-info div {
            margin-bottom: 3px;
        }
        
        .customer-info {
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 10px 0;
            margin-bottom: 15px;
        }
        
        .device-info {
            margin-bottom: 15px;
        }
        
        .device-info div {
            margin-bottom: 3px;
        }
        
        .cost-info {
            border-top: 1px solid #000;
            padding-top: 10px;
            margin-top: 15px;
        }
        
        .total {
            font-weight: bold;
            font-size: 14px;
            text-align: right;
            margin-top: 5px;
        }
        
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            border-top: 1px dashed #000;
            padding-top: 10px;
        }
        
        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 30px;
        }
        
        .signature div {
            text-align: center;
            width: 45%;
        }
        
        .signature-line {
            border-bottom: 1px solid #000;
            height: 50px;
            margin-bottom: 5px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            border: 1px solid #000;
            font-size: 10px;
            font-weight: bold;
        }
        
        @media print {
            body {
                margin: 0;
            }
            .nota-container {
                border: none;
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="nota-container">
        <!-- Header -->
        <div class="header">
            <div class="shop-name">LAPTOP SERVICE CENTER</div>
            <div class="shop-address">Jl. Teknologi No. 123, Kota Digital</div>
            <div class="shop-address">Telp: (021) 1234-5678</div>
            <div class="shop-address">WA: 0812-3456-7890</div>
        </div>
        
        <!-- Nota Info -->
        <div class="nota-info">
            <div><strong>NOTA SERVICE</strong></div>
            <div>No: {{ $serviceNote->note_number }}</div>
            <div>Tgl: {{ $device->date_received->format('d/m/Y') }}</div>
            <div>Print: {{ $printDate }}</div>
        </div>
        
        <!-- Customer Info -->
        <div class="customer-info">
            <div><strong>DATA PELANGGAN</strong></div>
            <div>Nama: {{ $customer->name }}</div>
            <div>HP: {{ $customer->phone }}</div>
            @if($customer->email)
            <div>Email: {{ $customer->email }}</div>
            @endif
            @if($customer->address)
            <div>Alamat: {{ $customer->address }}</div>
            @endif
        </div>
        
        <!-- Device Info -->
        <div class="device-info">
            <div><strong>DATA PERANGKAT</strong></div>
            <div>Brand: {{ $brand->name }}</div>
            <div>Series: {{ $device->series }}</div>
            <div>S/N: {{ $device->serial_number }}</div>
            <div>Status: <span class="status-badge">{{ strtoupper(str_replace('_', ' ', $device->status)) }}</span></div>
        </div>
        
        <!-- Issue Description -->
        <div class="device-info">
            <div><strong>KERUSAKAN</strong></div>
            <div>{{ $device->reported_issue }}</div>
        </div>
        
        @if($device->technician_notes)
        <!-- Technician Notes -->
        <div class="device-info">
            <div><strong>CATATAN TEKNISI</strong></div>
            <div>{{ $device->technician_notes }}</div>
        </div>
        @endif
        
        @if($serviceNote->additional_notes)
        <!-- Additional Notes -->
        <div class="device-info">
            <div><strong>CATATAN TAMBAHAN</strong></div>
            <div>{{ $serviceNote->additional_notes }}</div>
        </div>
        @endif
        
        <!-- Cost Info -->
        <div class="cost-info">
            @if($device->estimated_cost && $device->estimated_cost != $serviceNote->final_cost)
            <div>Estimasi: Rp {{ number_format($device->estimated_cost, 0, ',', '.') }}</div>
            @endif
            <div class="total">Total: Rp {{ number_format($serviceNote->final_cost, 0, ',', '.') }}</div>
        </div>
        
        <!-- Dates -->
        <div style="margin-top: 15px; font-size: 10px;">
            <div>Tanggal Masuk: {{ $device->date_received->format('d/m/Y') }}</div>
            @if($device->estimated_completion)
            <div>Est. Selesai: {{ $device->estimated_completion->format('d/m/Y') }}</div>
            @endif
            @if($device->actual_completion)
            <div>Selesai: {{ $device->actual_completion->format('d/m/Y') }}</div>
            @endif
        </div>
        
        <!-- Signature -->
        <div class="signature">
            <div>
                <div class="signature-line"></div>
                <div>Teknisi</div>
            </div>
            <div>
                <div class="signature-line"></div>
                <div>Pelanggan</div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div>Terima kasih atas kepercayaan Anda!</div>
            <div>Garansi service 30 hari</div>
            <div>--- SIMPAN NOTA INI ---</div>
        </div>
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
