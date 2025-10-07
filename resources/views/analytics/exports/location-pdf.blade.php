<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Scholar Location Report - {{ date('Y-m-d') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 10pt;
        }
        h1 {
            color: #1d56e6;
            border-bottom: 3px solid #1d56e6;
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-size: 18pt;
        }
        .meta {
            margin-bottom: 20px;
            padding: 10px;
            background: #f0f0f0;
            border-left: 4px solid #1d56e6;
            font-size: 9pt;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #1d56e6;
            color: white;
            padding: 8px;
            text-align: left;
            font-weight: 600;
            font-size: 9pt;
        }
        td {
            padding: 6px 8px;
            border-bottom: 1px solid #ddd;
            font-size: 8pt;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8pt;
            color: #666;
        }
    </style>
</head>
<body>
    <h1>📍 Scholar Location Report</h1>
    
    <div class="meta">
        <strong>Generated:</strong> {{ date('F d, Y h:i A') }}<br>
        @if($searchTerm)
            <strong>Search Filter:</strong> "{{ $searchTerm }}"<br>
        @endif
        <strong>Total Scholars:</strong> {{ $scholars->count() }}
    </div>

    <table>
        <thead>
            <tr>
                @foreach($columns as $col)
                    <th>{{ ucfirst(str_replace('_', ' ', $col)) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($scholars as $scholar)
                <tr>
                    @foreach($columns as $col)
                        <td>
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
                                    // Only append city/province if they're not already in address
                                    if ($scholar->city && !str_contains(strtolower($location), strtolower($scholar->city))) {
                                        $location .= ', ' . $scholar->city;
                                    }
                                    if ($scholar->province && !str_contains(strtolower($location), strtolower($scholar->province))) {
                                        $location .= ', ' . $scholar->province;
                                    }
                                @endphp
                                {{ trim($location, ', ') }}
                            @elseif($col === 'city')
                                {{ $scholar->city ?? 'N/A' }}
                            @elseif($col === 'province')
                                {{ $scholar->province ?? 'N/A' }}
                            @elseif($col === 'scholarship_type')
                                {{ optional($scholar->scholarshipType)->name ?? 'N/A' }}
                            @elseif($col === 'scholarship_amount')
                                ₱{{ number_format($scholar->scholarship_amount, 2) }}
                            @elseif($col === 'status')
                                {{ ucfirst($scholar->status) }}
                            @elseif($col === 'coordinates')
                                {{ number_format($scholar->latitude, 6) }}, {{ number_format($scholar->longitude, 6) }}
                            @else
                                N/A
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>ScholarStreet © {{ date('Y') }} | Generated automatically from Location Analytics</p>
    </div>

    <script>
        // Auto-print dialog on load (optional - remove if you don't want this)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
