<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_id }} - {{ $invoice->customer->customer_name }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 14px;
            line-height: 1.5;
            color: #333;
            background: #fff;
            margin: 0;
            padding: 0;
        }

        .invoice-container {
            width: 100%;
            max-width: none;
            margin: 0;
            padding: 10px;
        }

        .invoice-header {
            width: 95%;
            margin-bottom: 10px;
            border-bottom: 2px solid #007bff;
            padding: 10px;
        }

        .header-content {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .company-info {
            display: table-cell;
            vertical-align: top;
            width: 35%;
        }

        .company-name {
            font-size: 28px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 8px;
        }

        .company-address {
            font-size: 12px;
            color: #666;
            line-height: 1.4;
        }

        .invoice-title {
            display: table-cell;
            text-align: center;
            vertical-align: top;
            width: 30%;
        }

        .invoice-title h1 {
            font-size: 32px;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }

        .invoice-number {
            font-size: 16px;
            color: #666;
        }

        .status-section {
            display: table-cell;
            text-align: right;
            vertical-align: top;
            width: 30%;
            /* padding-right: 60px; */
        }

        .invoice-details {
            width: 95%;
            margin-bottom: 25px;
        }

        .details-content {
            display: table;
            width: 95%;
            table-layout: fixed;
            margin-left:10px;
        }

        .bill-to {
            display: table-cell;
            vertical-align: top;
            /* width: 95%; */
        }

        .invoice-info {
            display: table-cell;
            vertical-align: top;
            text-align: left;
            /* width: 50%; */
        }

        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 12px;
            text-transform: uppercase;
        }

        .customer-info {
            background: #f8f9fa;
            padding: 12px;
            border-left: 4px solid #007bff;
            /* margin-right: 5px; */
            width: 101%;
        }

        .customer-name {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .customer-details {
            font-size: 13px;
            color: #666;
            line-height: 1.5;
        }

        .invoice-meta {
            text-align: right;
            margin-left: 5px;
        }

        .invoice-meta table {
            width: 100%;
            font-size: 13px;
            text-align: right;
        }

        .invoice-meta td {
            padding: 5px 0;
            vertical-align: top;
        }

        .invoice-meta .label {
            font-weight: bold;
            color: #666;
            width: 45%;
            margin-left:30px;
        }

        .invoice-content {
            margin-bottom: 25px;
            margin-left:10px;
        }

        .content-box {
            width: 93%;
            border: 1px solid #ddd;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 4px;
        }

        .content-text {
            font-size: 14px;
            line-height: 1.6;
            color: #555;
        }

        .tax-info {
            /* margin: 18px 0; */
            margin-left:10px;
        }

        .tax-item {
            display: inline-block;
            margin-right: 18px;
            padding: 4px 8px;
            background: #e9ecef;
            border-radius: 3px;
            font-size: 9px;
        }

        .tax-applied {
            background: #d4edda;
            color: #155724;
        }

        .invoice-calculation {
            margin-bottom: 25px;
        }

        .calculation-table {
            width: 95%;
            border-collapse: collapse;
            margin-bottom: 18px;
            margin-left:10px;
        }

        .calculation-table th, .calculation-table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            font-size: 14px;
        }

        .calculation-table th {
            background: #007bff;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }

        .calculation-table .amount-column {
            text-align: right;
            width: 25%;
        }

        .calculation-table .total-row {
            background: #f8f9fa;
            font-weight: bold;
            border-top: 2px solid #007bff;
        }

        .calculation-table .total-row td {
            padding: 12px 10px;
            font-size: 16px;
        }

        .amount-words {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
            width: 92%;
            margin-left:10px;
        }

        .amount-words-title {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #856404;
        }

        .amount-words-text {
            font-size: 12px;
            font-weight: bold;
            color: #856404;
            text-transform: uppercase;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .status-draft { background: #6c757d; color: white; }
        .status-sent { background: #17a2b8; color: white; }
        .status-paid { background: #28a745; color: white; }
        .status-overdue { background: #dc3545; color: white; }
        .status-cancelled { background: #343a40; color: white; }

        .signature-section {
            margin-top: 40px;
            width: 100%;
        }

        .signature-content {
            display: table;
            width: 100%;
            table-layout: fixed;
        }

        .signature-box {
            display: table-cell;
            text-align: left;
            width: 50%;
        }

        .signature-box .title {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 10px;
            margin-left:10px;
        }

        .signature-box .ttd {
            margin-left:10px;

        }

        .signature-box .name {
            font-size: 13px;
            margin-left:10px;
            /* border-top: 1px solid #333;
            padding-top: -20px;
            display: inline-block;
            min-width: 150px;
             */
        }

        .invoice-footer {
            margin-top: 20px;
            border-top: 1px solid #ddd;
            padding-top: 20px;
            font-size: 12px;
            color: #666;
            text-align: center;
        }

        /* PDF specific adjustments */
        @page {
            margin: 20mm 15mm;
            size: A4 portrait;
        }

        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Invoice Header -->
        <div class="invoice-header">
            <div class="header-content">
                <div class="company-info">
                    <div class="company-name">Irawan</div>
                    <div class="company-address">
                        Jalan Raya Cileles, Tenjo City Residence 3<br>
                        Blok i2/29, Kabupaten Bogor<br>
                        Telp: 085780605338<br>
                        Email: irawanbellamy@gmail.com
                    </div>
                </div>
                <div class="invoice-title">
                    <h1>INVOICE</h1>
                    <div class="invoice-number">{{ $invoice->invoice_id }}</div>
                </div>
                <div class="status-section">
                    <span class="status-badge status-{{ strtolower($invoice->invoice_status) }}">
                        {{ $invoice->invoice_status }}
                    </span>
                </div>
            </div>
        </div>
        {{-- <hr style="border: none; border-top: 2px solid #007bff; margin-top: 10px; margin-bottom:20px;padding-right:60px;"> --}}

        <!-- Invoice Details -->
        <div class="invoice-details">
            <div class="details-content">
                <div class="bill-to">
                    <div class="section-title">Bill To :</div>
                    <div class="customer-info">
                        <div class="customer-name">{{ $invoice->customer->customer_name }}</div>
                        <div class="customer-details">
                            <strong>Customer ID:</strong> {{ $invoice->customer->customer_id }}<br>
                            @if($invoice->customer->customer_address)
                                <strong>Alamat:</strong> {{ $invoice->customer->customer_address }}<br>
                            @endif
                            @if($invoice->customer->customer_phone)
                                <strong>Telepon:</strong> {{ $invoice->customer->customer_phone }}<br>
                            @endif
                            <strong>Email:</strong> {{ $invoice->customer->customer_email }}
                        </div>
                    </div>
                </div>   
            </div>
        </div>

        <!-- Invoice Content -->
        <div class="invoice-content">
            <div class="section-title">Deskripsi Pekerjaan / Produk :</div>
            <div class="content-box">
                <div class="content-text">
                    {{ $invoice->invoice_content }}
                </div>
            </div>
        </div>

        <!-- Tax Information -->
        {{-- @if($invoice->ppn || $invoice->pph23)
        <div class="tax-info">
            <div class="section-title">Informasi Pajak :</div>
            @if($invoice->ppn)
                <span class="tax-item tax-applied"> PPN 11%</span>
            @endif
            @if($invoice->pph23)
                <span class="tax-item tax-applied"> PPH23 2%</span>
            @endif
        </div>
        @endif --}}

        <!-- Invoice Calculation -->
        <div class="invoice-calculation">
            <table class="calculation-table">
                <thead>
                    <tr>
                        <th>Deskripsi</th>
                        <th class="amount-column">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Jumlah Dasar</td>
                        <td class="amount-column">{{ $invoice->formatted_amount }}</td>
                    </tr>
                    @if($invoice->ppn)
                    <tr>
                        <td>PPN 11%</td>
                        <td class="amount-column">Rp {{ number_format($invoice->invoice_amount * 0.11, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    @if($invoice->pph23)
                    <tr>
                        <td>PPH23 2% (dipotong)</td>
                        <td class="amount-column">-Rp {{ number_format($invoice->invoice_amount * 0.02, 0, ',', '.') }}</td>
                    </tr>
                    @endif
                    <tr class="total-row">
                        <td><strong>TOTAL</strong></td>
                        <td class="amount-column"><strong>{{ $invoice->formatted_total_amount }}</strong></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="invoice-content">
            <div class="section-title">Term of Payment :</div>
            <div class="content-box">
                <div class="content-text">
                    Tanggal Invoice : {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d-M-Y') }}<br>
                    Jatuh Tempo : {{ \Carbon\Carbon::parse($invoice->invoice_due_date)->format('d-M-Y') }}<br>
                </div>
            </div>
        </div>

        <!-- Amount in Words -->
        <div class="amount-words">
            <div class="amount-words-title">Terbilang:</div>
            <div class="amount-words-text">{{ $totalAmountInWords }}</div>
        </div>

        <!-- Signature Section -->
        <div class="signature-section">
            <div class="signature-content">
                {{-- <div class="signature-box">
                    <div class="title">Diterima Oleh:</div>
                    <div class="name">(.............................)</div>
                </div> --}}
                <div class="signature-box">
                    <div class="title">Hormat Saya,</div>
                    <img class="ttd" src="{{ public_path('assets/images/ttd_crop.png') }}" alt="Signature" style="width:70px; height:auto; margin-left:10px;">
                    <div class="name">( Irawan )</div>
                </div>
            </div>
        </div>

        <!-- Invoice Footer -->
        <div class="invoice-footer">
            <p><strong>Catatan:</strong> Harap lakukan pembayaran sebelum tanggal jatuh tempo untuk menghindari denda keterlambatan.</p>
            <p>Invoice ini dibuat secara otomatis pada {{ now()->setTimezone('Asia/Jakarta')->format('d F Y H:i') }} WIB</p>
        </div>
    </div>
</body>
</html>