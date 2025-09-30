<!DOCTYPE html>
<html>
<head>
    <title>ScholarStreet - Scholars</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
        .header { background: #2563eb; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .content { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .btn { background: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 20px; }
        .btn:hover { background: #1d4ed8; }
        .scholar-card { border: 1px solid #e5e7eb; padding: 15px; margin: 10px 0; border-radius: 4px; background: #f9fafb; }
        .scholar-name { color: #2563eb; text-decoration: none; }
        .scholar-name:hover { color: #1d4ed8; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎓 ScholarStreet - BSU Scholarship Management</h1>
        <p>Professional Scholar Management System</p>
        <p>Total Scholars: {{ $scholars->total() ?? 0 }}</p>
    </div>
    
    <div class="content">
        <a href="{{ route('scholars.create') }}" class="btn">➕ Add New Scholar</a>
        
        <h2>📋 Current Scholars</h2>
        @if($scholars->count() > 0)
            @foreach($scholars as $scholar)
                <div class="scholar-card">
                    <strong>👤 <a href="{{ route('scholars.show', $scholar) }}" class="scholar-name">{{ $scholar->full_name }}</a></strong><br>
                    🆔 Student ID: {{ $scholar->student_id }}<br>
                    📚 Course: {{ $scholar->course }}<br>
                    🎓 Scholarship: {{ $scholar->scholarship_type }} - ₱{{ number_format($scholar->scholarship_amount, 2) }}<br>
                    📊 Status: <span style="color: {{ $scholar->status == 'active' ? 'green' : 'blue' }}">{{ ucfirst($scholar->status) }}</span><br>
                    📧 Email: {{ $scholar->email }}<br>
                    📱 Phone: {{ $scholar->phone }}
                </div>
            @endforeach
        @else
            <div style="text-align: center; padding: 40px;">
                <h3>🎯 Ready to Add Your First Scholar!</h3>
                <p>Your ScholarStreet system is set up and ready to manage BSU scholars.</p>
                <a href="{{ route('scholars.create') }}" class="btn">🚀 Add First Scholar</a>
            </div>
        @endif
    </div>
</body>
</html>