<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Scholar Location Report - {{ date('Y-m-d') }}</title>
    <style>
        @page {
            margin: 12mm 10mm 12mm 10mm;
        }
        
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 9pt;
            color: #000000;
            line-height: 1.3;
        }
        
        /* Official Header */
        .header {
            text-align: center;
            padding-bottom: 8px;
            margin-bottom: 15px;
            border-bottom: 3px double #000000;
        }
        
        .header-content {
            text-align: center;
        }
        
        .logo {
            width: 65px;
            height: auto;
            margin-bottom: 10px;
        }
        
        .republic {
            font-size: 9pt;
            font-weight: normal;
            color: #000000;
            margin: 2px 0;
            letter-spacing: 0.5px;
        }
        
        .school-name {
            font-size: 13pt;
            font-weight: bold;
            color: #000000;
            margin: 3px 0;
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }
        
        .school-tagline {
            font-size: 8pt;
            color: #000000;
            font-style: italic;
            margin: 2px 0 8px 0;
        }
        
        .school-address {
            font-size: 8pt;
            color: #333333;
            margin-bottom: 12px;
        }
        
        .report-title {
            font-size: 14pt;
            font-weight: bold;
            color: #000000;
            margin: 15px 0 3px 0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        
        .report-subtitle {
            font-size: 9pt;
            color: #333333;
            font-style: italic;
        }
        
        /* Meta Information */
        .meta {
            margin: 0 0 15px 0;
            padding: 0;
            font-size: 8pt;
            border: 1px solid #000000;
            background: #ffffff;
        }
        
        .meta-header {
            background: #f5f5f5;
            padding: 6px 10px;
            border-bottom: 1px solid #000000;
            font-weight: bold;
            font-size: 8pt;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .meta-body {
            padding: 8px 10px;
        }
        
        .meta-row {
            margin: 3px 0;
            display: block;
        }
        
        .meta-label {
            font-weight: bold;
            color: #000000;
            display: inline-block;
            min-width: 140px;
        }
        
        .meta-value {
            color: #333333;
        }
        
        /* Data Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            font-size: 8.5pt;
            border: 1px solid #000000;
            page-break-inside: auto;
        }
        
        thead {
            display: table-header-group;
        }
        
        tbody {
            display: table-row-group;
        }
        
        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
        
        thead tr {
            background-color: #f5f5f5 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        th {
            background-color: #f5f5f5;
            color: #000000;
            padding: 8px 6px;
            text-align: left;
            font-weight: bold;
            font-size: 8pt;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border: 1px solid #000000;
        }
        
        td {
            padding: 6px;
            border: 1px solid #cccccc;
            font-size: 8.5pt;
            vertical-align: top;
            color: #000000;
        }
        
        /* Prevent wrapping for specific columns */
        td.nowrap, .sr-code, .phone, .amount, .status {
            white-space: nowrap;
        }
        
        tbody tr {
            background: #ffffff;
        }
        
        tbody tr:nth-child(odd) {
            background: #fafafa;
        }
        
        /* Status - Simple Text */
        .status-active {
            font-weight: 600;
            color: #000000;
        }
        
        .status-graduated {
            font-weight: 600;
            color: #000000;
        }
        
        .status-inactive, .status-suspended {
            font-weight: 600;
            color: #000000;
        }
        
        /* Footer */
        .footer {
            margin-top: 30px;
            padding-top: 12px;
            border-top: 1px solid #000000;
            font-size: 8pt;
            color: #333333;
            text-align: center;
        }
        
        .footer-row {
            margin: 4px 0;
        }
        
        /* Amount formatting */
        .amount {
            text-align: right;
            font-family: DejaVu Sans, monospace;
        }
        
        /* No data message */
        .no-data {
            text-align: center;
            padding: 40px;
            color: #333333;
            font-style: italic;
            border: 1px solid #cccccc;
            background: #fafafa;
        }
        
        /* Page number */
        .page-number {
            text-align: center;
            font-size: 7pt;
            color: #666666;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <!-- Official Header -->
    <div class="header">
        <div class="header-content">
            <img src="{{ public_path('images/logo.png') }}" alt="University Seal" class="logo">
            <div class="republic">Republic of the Philippines</div>
            <div class="school-name">Batangas State University</div>
            <div class="school-tagline">The National Engineering University</div>
            <div class="school-address">Lipa City, Batangas, Philippines</div>
            <div class="report-title">Scholar Location Report</div>
            <div class="report-subtitle">Scholarship Management System</div>
        </div>
    </div>
    
    <!-- Report Information -->
    <div class="meta">
        <div class="meta-header">Report Information</div>
        <div class="meta-body">
            <div class="meta-row">
                <span class="meta-label">Date Generated:</span>
                <span class="meta-value">{{ date('F d, Y') }} at {{ date('h:i A') }}</span>
            </div>
            @if(isset($filterDescription) && $filterDescription !== 'all')
            <div class="meta-row">
                <span class="meta-label">Filter Applied:</span>
                <span class="meta-value">{{ str_replace('_', ' ', $filterDescription) }}</span>
            </div>
            @endif
            <div class="meta-row">
                <span class="meta-label">Total Records:</span>
                <span class="meta-value">{{ $scholars->count() }} scholar(s)</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Report Type:</span>
                <span class="meta-value">Scholar Analytics Report</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Academic Year:</span>
                <span class="meta-value">{{ date('Y') }}-{{ date('Y') + 1 }}</span>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    @if($scholars->count() > 0)
    @php
        // Custom column display names
        $columnNames = [
            'name' => 'Name',
            'student_id' => 'SR Code',
            'email' => 'Email',
            'phone' => 'Phone',
            'location' => 'Location',
            'city' => 'City',
            'province' => 'Province',
            'scholarship_type' => 'Scholarship Type',
            'scholarship_amount' => 'Amount',
            'status' => 'Status',
            'coordinates' => 'Coordinates',
        ];
    @endphp
    <table>
        <thead>
            <tr>
                @foreach($columns as $col)
                    <th>{{ $columnNames[$col] ?? ucfirst(str_replace('_', ' ', $col)) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($scholars as $scholar)
                <tr>
                    @foreach($columns as $col)
                        <td class="{{ in_array($col, ['student_id', 'phone', 'scholarship_amount', 'status']) ? 'nowrap' : '' }}">
                            @if($col === 'name')
                                {{ $scholar->full_name }}
                            @elseif($col === 'email')
                                {{ $scholar->email }}
                            @elseif($col === 'phone')
                                {{ $scholar->contact_number ?? 'N/A' }}
                            @elseif($col === 'student_id')
                                {{ $scholar->student_id }}
                            @elseif($col === 'location')
                                @php
                                    $location = $scholar->address;
                                    if ($scholar->city && !str_contains(strtolower($location ?? ''), strtolower($scholar->city))) {
                                        $location .= ', ' . $scholar->city;
                                    }
                                    if ($scholar->province && !str_contains(strtolower($location ?? ''), strtolower($scholar->province))) {
                                        $location .= ', ' . $scholar->province;
                                    }
                                @endphp
                                {{ trim($location, ', ') ?: 'N/A' }}
                            @elseif($col === 'city')
                                {{ $scholar->city ?? 'N/A' }}
                            @elseif($col === 'province')
                                {{ $scholar->province ?? 'N/A' }}
                            @elseif($col === 'scholarship_type')
                                {{ $scholar->scholarship_type ?? 'N/A' }}
                            @elseif($col === 'scholarship_amount')
                                <span class="amount">PHP {{ number_format($scholar->scholarship_amount, 2) }}</span>
                            @elseif($col === 'status')
                                <span class="status-{{ strtolower($scholar->status) }}">{{ strtoupper($scholar->status) }}</span>
                            @elseif($col === 'coordinates')
                                {{ $scholar->latitude ? number_format($scholar->latitude, 6) . ', ' . number_format($scholar->longitude, 6) : 'N/A' }}
                            @else
                                N/A
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
    @else
    <div class="no-data">
        <p>No scholars found matching the specified criteria.</p>
    </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <div class="footer-row">This is an official computer-generated document from Batangas State University Lipa - Campus.</div>
        <div class="footer-row">For verification purposes, contact the Scholarship and Financial Assistance Office.</div>
    </div>
</body>
</html>
