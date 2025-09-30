<!DOCTYPE html>
<html>
<head>
    <title>{{ $scholar->full_name }} - ScholarStreet</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
        .header { background: #2563eb; color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .content { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .btn { background: #2563eb; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px; display: inline-block; margin-right: 10px; }
        .btn:hover { background: #1d4ed8; }
        .btn-secondary { background: #6b7280; }
        .btn-secondary:hover { background: #4b5563; }
        .btn-success { background: #059669; }
        .btn-success:hover { background: #047857; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; margin: 20px 0; }
        .info-section { background: #f9fafb; padding: 20px; border-radius: 8px; border-left: 4px solid #2563eb; }
        .info-label { font-weight: bold; color: #374151; margin-bottom: 5px; }
        .info-value { color: #1f2937; margin-bottom: 15px; }
        .status-active { color: #059669; font-weight: bold; }
        .status-graduated { color: #2563eb; font-weight: bold; }
        .status-suspended { color: #dc2626; font-weight: bold; }
        .requirements { background: #fef3c7; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .requirement-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid #e5e7eb; }
        .requirement-item:last-child { border-bottom: none; }
        .requirement-status { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-submitted { background: #dbeafe; color: #1e40af; }
        .status-verified { background: #d1fae5; color: #065f46; }
        .status-missing { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="header">
        <h1>👤 {{ $scholar->full_name }}</h1>
        <p>Scholar Details - {{ $scholar->scholarship_type }}</p>
        <p>Status: <span class="status-{{ $scholar->status }}">{{ ucfirst($scholar->status) }}</span></p>
    </div>
    
    <div class="content">
        <!-- Action Buttons -->
        <div style="margin-bottom: 30px;">
            <a href="{{ route('scholars.index') }}" class="btn btn-secondary">← Back to Scholars</a>
            <a href="{{ route('scholars.edit', $scholar) }}" class="btn">✏️ Edit Scholar</a>
            @if($scholar->status == 'active')
                <form action="{{ route('scholars.graduate', $scholar) }}" method="POST" style="display: inline;" onsubmit="return confirm('Mark this scholar as graduated?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-success">🎓 Mark as Graduated</button>
                </form>
            @endif
        </div>

        <!-- Scholar Information Grid -->
        <div class="info-grid">
            <!-- Personal Information -->
            <div class="info-section">
                <h3>👤 Personal Information</h3>
                <div class="info-label">Full Name</div>
                <div class="info-value">{{ $scholar->full_name }}</div>
                
                <div class="info-label">Student ID</div>
                <div class="info-value">{{ $scholar->student_id }}</div>
                
                <div class="info-label">Email Address</div>
                <div class="info-value">{{ $scholar->email }}</div>
                
                <div class="info-label">Phone Number</div>
                <div class="info-value">{{ $scholar->phone }}</div>
            </div>

            <!-- Academic Information -->
            <div class="info-section">
                <h3>📚 Academic Information</h3>
                <div class="info-label">Course/Program</div>
                <div class="info-value">{{ $scholar->course }}</div>
                
                <div class="info-label">Year Level</div>
                <div class="info-value">{{ $scholar->year_level }}{{ $scholar->year_level == 1 ? 'st' : ($scholar->year_level == 2 ? 'nd' : ($scholar->year_level == 3 ? 'rd' : 'th')) }} Year</div>
                
                <div class="info-label">Start Date</div>
                <div class="info-value">{{ $scholar->start_date->format('F j, Y') }}</div>
                
                @if($scholar->end_date)
                <div class="info-label">End Date</div>
                <div class="info-value">{{ $scholar->end_date->format('F j, Y') }}</div>
                @endif
            </div>
        </div>

        <!-- Scholarship Information -->
        <div class="info-section" style="margin: 20px 0;">
            <h3>🎓 Scholarship Information</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
                <div>
                    <div class="info-label">Scholarship Type</div>
                    <div class="info-value">{{ $scholar->scholarship_type }}</div>
                </div>
                <div>
                    <div class="info-label">Amount</div>
                    <div class="info-value" style="font-size: 18px; font-weight: bold; color: #059669;">₱{{ number_format($scholar->scholarship_amount, 2) }}</div>
                </div>
                <div>
                    <div class="info-label">Status</div>
                    <div class="info-value status-{{ $scholar->status }}">{{ ucfirst($scholar->status) }}</div>
                </div>
            </div>
        </div>

        <!-- Requirements Status -->
        <div class="requirements">
            <h3>📋 Document Requirements Status</h3>
            <div class="requirement-item">
                <span>📄 Enrollment Certificate</span>
                <span class="requirement-status status-{{ $scholar->getRequirementStatus('enrollment_certificate') }}">
                    {{ ucfirst($scholar->getRequirementStatus('enrollment_certificate')) }}
                </span>
            </div>
            <div class="requirement-item">
                <span>📊 Copy of Grades</span>
                <span class="requirement-status status-{{ $scholar->getRequirementStatus('grades_copy') }}">
                    {{ ucfirst($scholar->getRequirementStatus('grades_copy')) }}
                </span>
            </div>
            <div class="requirement-item">
                <span>🏘️ Barangay Certificate</span>
                <span class="requirement-status status-{{ $scholar->getRequirementStatus('barangay_certificate') }}">
                    {{ ucfirst($scholar->getRequirementStatus('barangay_certificate')) }}
                </span>
            </div>
            <div class="requirement-item">
                <span>💰 Parent's Income Certificate</span>
                <span class="requirement-status status-{{ $scholar->getRequirementStatus('parent_income_cert') }}">
                    {{ ucfirst($scholar->getRequirementStatus('parent_income_cert')) }}
                </span>
            </div>
            <div class="requirement-item">
                <span>🆔 School ID Copy</span>
                <span class="requirement-status status-{{ $scholar->getRequirementStatus('school_id_copy') }}">
                    {{ ucfirst($scholar->getRequirementStatus('school_id_copy')) }}
                </span>
            </div>
        </div>

        @if($scholar->notes)
        <!-- Notes -->
        <div class="info-section">
            <h3>📝 Additional Notes</h3>
            <div class="info-value">{{ $scholar->notes }}</div>
        </div>
        @endif

        <!-- Notifications History -->
        @if($scholar->notifications->count() > 0)
        <div class="info-section">
            <h3>📨 Notification History</h3>
            @foreach($scholar->notifications as $notification)
                <div style="border-bottom: 1px solid #e5e7eb; padding: 10px 0;">
                    <strong>{{ $notification->subject }}</strong><br>
                    <small style="color: #6b7280;">{{ $notification->created_at->format('M j, Y g:i A') }} - {{ ucfirst($notification->status) }}</small>
                </div>
            @endforeach
        </div>
        @endif
    </div>
</body>
</html>