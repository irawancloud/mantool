<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotation - {{ $quotation->quotation_id }}</title>
    <script>
        window.onload = function() {
            if (window.location.search.includes('download=1')) {
                window.print();
            }
        }
    </script>
    <style>
        @media print {
            body {
                margin: 0;
                padding: 15px;
            }
            
            .no-print {
                display: none !important;
            }
            
            .page-break {
                page-break-before: always;
                page-break-inside: avoid;
                min-height: 100vh;
            }
            
            .financial-summary {
                page-break-inside: avoid;
                margin-top: 0;
            }
            
            .quotation-details {
                page-break-after: always;
            }
        }
        
        @media screen {
            body {
                padding: 20px;
            }
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 3px solid #2c5aa0;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #2c5aa0;
            font-size: 28px;
            margin: 0;
            text-transform: uppercase;
            font-weight: bold;
        }
        
        .header .company-name {
            font-size: 24px;
            color: #666;
            margin: 10px 0;
            font-weight: normal;
        }
        
        .quotation-info {
            display: flex;
            width: 100%;
            margin-bottom: 30px;
            gap: 20px;
            align-items: stretch;
        }
        
        .quotation-info .left,
        .quotation-info .right {
            flex: 1;
            display: flex;
        }
        
        .quotation-info .right .info-box {
            text-align: right;
        }
        
        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-left: 4px solid #2c5aa0;
            margin-bottom: 20px;
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }
        
        .info-box h3 {
            margin: 0 0 10px 0;
            color: #2c5aa0;
            font-size: 16px;
        }
        
        .info-box p {
            margin: 5px 0;
        }
        
        .quotation-details {
            margin: 30px 0;
        }
        
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .details-table th,
        .details-table td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        
        .details-table th {
            background-color: #2c5aa0;
            color: white;
            font-weight: bold;
        }
        
        .details-table tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .financial-summary {
            margin-top: 30px;
            border-top: 2px solid #2c5aa0;
            padding-top: 20px;
        }
        
        .financial-table {
            width: 100%;
            max-width: 400px;
            margin-left: auto;
        }
        
        .financial-table td {
            padding: 8px 12px;
            border-bottom: 1px solid #eee;
        }
        
        .financial-table .label {
            font-weight: bold;
            text-align: left;
            width: 60%;
        }
        
        .financial-table .value {
            text-align: right;
            width: 40%;
        }
        
        .total-row {
            border-top: 2px solid #2c5aa0;
            font-weight: bold;
            font-size: 16px;
        }
        
        .total-row td {
            padding: 12px;
            background-color: #f8f9fa;
        }
        
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
        
        .badge {
            background-color: #2c5aa0;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .text-success {
            color: #28a745;
            font-weight: bold;
        }
        
        .text-warning {
            color: #ffc107;
            font-weight: bold;
        }
        
        .text-info {
            color: #17a2b8;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Quotation</h1>
        <div class="company-name">Trinova Digital Inovasi Management Tools</div>
        <p style="margin: 5px 0; color: #666;">Professional Software Development & Supply Chain Solutions</p>
    </div>

    <div class="quotation-info">
        <div class="left">
            <div class="info-box">
                <h3>Quotation Information</h3>
                <p><strong>Quotation ID:</strong> <span class="badge">{{ $quotation->quotation_id }}</span></p>
                <p><strong>Date:</strong> {{ $quotation->quotation_date->format('F d, Y') }}</p>
                <p><strong>Created:</strong> {{ $quotation->created_at->format('F d, Y') }}</p>
            </div>
        </div>
        
        <div class="right">
            @if($quotation->customer)
            <div class="info-box">
                <h3>Customer Details</h3>
                <p><strong>{{ $quotation->customer->customer_name }}</strong></p>
                <p><strong>ID:</strong> {{ $quotation->customer->customer_id }}</p>
                @if($quotation->customer->email)
                    <p><strong>Email:</strong> {{ $quotation->customer->email }}</p>
                @endif
                @if($quotation->customer->phone_number)
                    <p><strong>Phone:</strong> {{ $quotation->customer->phone_number }}</p>
                @endif
                @if($quotation->customer->address)
                    <p><strong>Address:</strong> {{ $quotation->customer->address }}</p>
                @endif
            </div>
            @endif
        </div>
    </div>

    <div class="quotation-details">
        <table class="details-table">
            <thead>
                <tr>
                    <th style="width: 25%;">Project Information</th>
                    <th style="width: 75%;">Details</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Project Name</strong></td>
                    <td>{{ $quotation->project_name }}</td>
                </tr>
                <tr>
                    <td><strong>Project Category</strong></td>
                    <td>{{ $quotation->project_category }}</td>
                </tr>
                <tr>
                    <td><strong>Description</strong></td>
                    <td>
                        @switch($quotation->project_category)
                            @case('Website Personal')
                                Personal website development with modern design and responsive layout
                                @break
                            @case('Website Corporate')
                                Corporate website with professional design, CMS integration, and SEO optimization
                                @break
                            @case('TMS')
                                Transport Management System with fleet tracking, route optimization, and reporting
                                @break
                            @case('WMS')
                                Warehouse Management System with inventory control, order processing, and analytics
                                @break
                            @case('CRM')
                                Customer Relationship Management system with sales pipeline and customer analytics
                                @break
                            @case('HRIS')
                                Human Resource Information System with employee management and payroll integration
                                @break
                            @default
                                Custom software development solution tailored to client requirements
                        @endswitch
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Page 2 Content -->
    <div class="page-break">
        <div class="financial-summary">
            <h3 style="color: #2c5aa0; margin-bottom: 20px;">Financial Summary</h3>
            
            <table class="financial-table">
                <tr>
                    <td class="label">Project Amount:</td>
                    <td class="value text-success">{{ $quotation->formatted_amount }}</td>
                </tr>
                <tr>
                    <td class="label">Down Payment:</td>
                    <td class="value text-warning">{{ $quotation->formatted_down_payment }}</td>
                </tr>
                <tr>
                    <td class="label">Remaining Balance:</td>
                    <td class="value text-info">Rp {{ number_format($quotation->amount - $quotation->down_payment, 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row">
                    <td class="label">Payment Progress:</td>
                    <td class="value">
                        @php
                            $percentage = $quotation->amount > 0 ? ($quotation->down_payment / $quotation->amount) * 100 : 0;
                        @endphp
                        {{ number_format($percentage, 1) }}% paid
                    </td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 50px; padding: 20px; background-color: #f8f9fa; border-radius: 5px;">
            <h4 style="color: #2c5aa0; margin-bottom: 15px;">Terms & Conditions</h4>
            <ul style="margin: 0; padding-left: 20px; color: #666;">
                <li>This quotation is valid for 30 days from the date of issue</li>
                <li>Down payment is required to commence project development</li>
                <li>Final payment is due upon project completion and delivery</li>
                <li>All prices are in Indonesian Rupiah (IDR) and include applicable taxes</li>
                <li>Changes to project scope may affect the quoted amount</li>
            </ul>
        </div>
    </div>

    <div class="footer">
        <p><strong>Trinova Digital Inovasi Management Tools</strong></p>
        <p>Professional Software Development & Supply Chain Solutions</p>
        <p>Generated on {{ now()->format('F d, Y \a\t H:i') }} | Document: {{ $quotation->quotation_id }}</p>
    </div>
</body>
</html>