<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Scholarship Claims Report - {{ date('Y-m-d') }}</title>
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
        
        /* Summary Stats */
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 9pt;
        }
        
        .summary-table td {
            width: 25%;
            text-align: center;
            padding: 10px 5px;
            border: 1px solid #000000;
            background: #f5f5f5;
        }
        
        .summary-number {
            font-size: 16pt;
            font-weight: bold;
            display: block;
            color: #000000;
        }
        
        .summary-label {
            font-size: 8pt;
            color: #333333;
            display: block;
            margin-top: 3px;
        }
        
        .summary-amount {
            font-size: 7pt;
            color: #666666;
            display: block;
            margin-top: 2px;
        }
        
        /* Data Table */
        table.data-table {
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
        
        td.nowrap {
            white-space: nowrap;
        }
        
        tbody tr {
            background: #ffffff;
        }
        
        tbody tr:nth-child(odd) {
            background: #fafafa;
        }
        
        /* Status */
        .status-claimed {
            font-weight: 600;
            color: #000000;
        }
        
        .status-not-claimed {
            font-weight: 600;
            color: #000000;
        }
        
        /* Amount formatting */
        .amount {
            text-align: right;
            font-family: DejaVu Sans, monospace;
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
        
        /* No data message */
        .no-data {
            text-align: center;
            padding: 40px;
            color: #333333;
            font-style: italic;
            border: 1px solid #cccccc;
            background: #fafafa;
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
            <div class="report-title">Scholarship Claims Report</div>
            <div class="report-subtitle">{{ $semesterText }}, {{ $academicYearText ?? "A.Y. {$currentYear}-" . ($currentYear + 1) }}</div>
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
            <div class="meta-row">
                <span class="meta-label">Academic Year:</span>
                <span class="meta-value">{{ $currentYear }}-{{ $currentYear + 1 }}</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Semester:</span>
                <span class="meta-value">{{ $semesterText }}</span>
            </div>
            @if($filterYearLevel || $filterScholarshipType || $filterCourse || $filterStatus)
            <div class="meta-row">
                <span class="meta-label">Filters Applied:</span>
                <span class="meta-value">
                    @if($filterYearLevel)Year Level: {{ $filterYearLevel }}; @endif
                    @if($filterCourse)Course: {{ $filterCourse }}; @endif
                    @if($filterScholarshipType)Type: {{ $filterScholarshipType }}; @endif
                    @if($filterStatus)Status: {{ ucfirst(str_replace('_', ' ', $filterStatus)) }}@endif
                </span>
            </div>
            @endif
            <div class="meta-row">
                <span class="meta-label">Total Records:</span>
                <span class="meta-value">{{ count($scholars) }} scholar(s)</span>
            </div>
            <div class="meta-row">
                <span class="meta-label">Report Type:</span>
                <span class="meta-value">Scholarship Claims Tracking</span>
            </div>
        </div>
    </div>

    <!-- Summary Statistics -->
    @php
        $total = $stats['claimed'] + $stats['not_claimed'];
        $rate = $total > 0 ? round(($stats['claimed'] / $total) * 100) : 0;
    @endphp
    <table class="summary-table">
        <tr>
            <td>
                <span class="summary-number">{{ $stats['claimed'] }}</span>
                <span class="summary-label">Claimed</span>
                <span class="summary-amount">PHP {{ number_format($stats['total_claimed_amount'], 2) }}</span>
            </td>
            <td>
                <span class="summary-number">{{ $stats['not_claimed'] }}</span>
                <span class="summary-label">Not Claimed</span>
                <span class="summary-amount">PHP {{ number_format($stats['total_unclaimed_amount'], 2) }}</span>
            </td>
            <td>
                <span class="summary-number">{{ $total }}</span>
                <span class="summary-label">Total Scholars</span>
                <span class="summary-amount">PHP {{ number_format($stats['total_claimed_amount'] + $stats['total_unclaimed_amount'], 2) }}</span>
            </td>
            <td>
                <span class="summary-number">{{ $rate }}%</span>
                <span class="summary-label">Claim Rate</span>
                <span class="summary-amount">&nbsp;</span>
            </td>
        </tr>
    </table>

    <!-- Data Table -->
    @if(count($scholars) > 0)
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">#</th>
                <th style="width: 12%;">SR Code</th>
                <th style="width: 18%;">Name</th>
                <th style="width: 15%;">Course</th>
                <th style="width: 8%;">Year</th>
                <th style="width: 17%;">Scholarship Type</th>
                <th style="width: 12%;">Amount</th>
                <th style="width: 13%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($scholars as $index => $scholar)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td class="nowrap">{{ $scholar['student_id'] }}</td>
                <td>{{ $scholar['full_name'] }}</td>
                <td>{{ $scholar['course'] ?? 'N/A' }}</td>
                <td>{{ $scholar['year_level'] ?? 'N/A' }}</td>
                <td>{{ $scholar['scholarship_type'] ?? 'N/A' }}</td>
                <td class="amount">PHP {{ number_format($scholar['scholarship_amount'] ?? 0, 2) }}</td>
                <td>
                    <span class="status-{{ $scholar['claim_status'] }}">
                        {{ $scholar['claim_status'] === 'claimed' ? 'CLAIMED' : 'NOT CLAIMED' }}
                    </span>
                </td>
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
