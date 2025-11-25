@extends('layouts.student')

@section('title', 'Student Dashboard')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Hello, {{ Auth::user()->name }}! 👋</h1>
        <p class="page-subtitle">Track and manage your scholarship claims</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-4">
        <div class="stat-card">
            <div class="stat-label">Total Scholarships</div>
            <div class="stat-value">{{ $claims->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Claimed</div>
            <div class="stat-value" style="color: #16a34a;">{{ $claims->where('claim_status', 'claimed')->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Pending</div>
            <div class="stat-value" style="color: #ca8a04;">{{ $claims->where('claim_status', 'pending')->count() }}</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Not Claimed</div>
            <div class="stat-value" style="color: #dc2626;">{{ $claims->where('claim_status', 'not_claimed')->count() }}</div>
        </div>
    </div>

    <!-- Current Semester Claims -->
    <div class="card">
        <h2 style="font-size: 1.25rem; font-weight: 700; color: #1F2937; margin-bottom: 1.5rem;">
            <i class="fas fa-graduation-cap text-red-600 mr-2"></i>Semester {{ $currentSemester }}, {{ $currentYear }}
        </h2>

        <div class="space-y-2">
            @forelse($claims as $claim)
                <div class="scholarship-item">
                    <div class="scholarship-info">
                        <div class="scholarship-name">{{ $claim->scholarship->name ?? 'Unknown Scholarship' }}</div>
                        <div class="scholarship-desc">{{ $claim->scholarship->description ?? 'No description available' }}</div>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <span class="badge badge-{{ $claim->claim_status }}">
                            {{ ucfirst($claim->claim_status) }}
                        </span>
                        
                        <div class="action-buttons">
                            <button class="btn-icon btn-icon-check" onclick="updateClaim({{ $claim->id }}, 'claimed')" title="Mark as Claimed">
                                <i class="fas fa-check"></i>
                            </button>
                            <button class="btn-icon btn-icon-x" onclick="updateClaim({{ $claim->id }}, 'not_claimed')" title="Mark as Not Claimed">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <p style="color: #6B7280; text-align: center; padding: 2rem;">No scholarships available for this semester.</p>
            @endforelse
        </div>
    </div>

    <script>
        function updateClaim(claimId, status) {
            fetch(`/student/claims/${claimId}/update`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    claim_status: status
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Error updating claim: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error updating claim');
            });
        }
    </script>
@endsection

