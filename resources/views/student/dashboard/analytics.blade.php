@extends('layouts.student')

@section('title', 'My Scholarship Claims')

@section('content')
    <div class="page-header mb-8">
        <h1 class="page-title">My Scholarship Claims 📊</h1>
        <p class="page-subtitle">Track your scholarship claim history by semester</p>
    </div>

    @if(!$scholar)
        <div class="card" style="text-align: center; padding: 3rem;">
            <i class="fas fa-user-slash" style="font-size: 3rem; color: #9CA3AF; margin-bottom: 1rem;"></i>
            <h3 style="color: #374151; margin-bottom: 0.5rem;">No Scholar Record Found</h3>
            <p style="color: #6B7280;">Your account is not linked to a scholarship record.</p>
        </div>
    @else
        <!-- Scholarship Info Banner -->
        <div style="background: linear-gradient(135deg, #C62828 0%, #8B0000 100%); color: white; border-radius: 14px; padding: 1.5rem; margin-bottom: 2rem;">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <div>
                    <h3 style="margin: 0 0 0.5rem 0; font-size: 1.1rem; opacity: 0.9;">Your Scholarship</h3>
                    <p style="margin: 0; font-size: 1.25rem; font-weight: 700;">{{ $scholar->scholarship_type }}</p>
                </div>
                <div style="text-align: right;">
                    <p style="margin: 0 0 0.25rem 0; font-size: 0.9rem; opacity: 0.9;">Amount per Semester</p>
                    <p style="margin: 0; font-size: 1.5rem; font-weight: 700;">₱{{ number_format($scholar->scholarship_amount, 2) }}</p>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-4 gap-6 mb-8">
            <div class="stat-card" style="box-shadow: 0 8px 20px rgba(2,6,23,0.08); border-radius: 14px; padding: 1.5rem; background: white;">
                <div class="stat-label" style="color: #6B7280; font-size: 0.85rem; margin-bottom: 0.5rem;">Total Semesters Tracked</div>
                <div class="stat-value" style="font-size: 2rem; font-weight: 700; color: #1F2937;">{{ $stats['total'] }}</div>
            </div>
            <div class="stat-card" style="box-shadow: 0 8px 20px rgba(2,6,23,0.08); border-radius: 14px; padding: 1.5rem; background: white;">
                <div class="stat-label" style="color: #6B7280; font-size: 0.85rem; margin-bottom: 0.5rem;">Claimed ✓</div>
                <div class="stat-value" style="font-size: 2rem; font-weight: 700; color: #16a34a;">{{ $stats['claimed'] }}</div>
            </div>
            <div class="stat-card" style="box-shadow: 0 8px 20px rgba(2,6,23,0.08); border-radius: 14px; padding: 1.5rem; background: white;">
                <div class="stat-label" style="color: #6B7280; font-size: 0.85rem; margin-bottom: 0.5rem;">Not Claimed ✗</div>
                <div class="stat-value" style="font-size: 2rem; font-weight: 700; color: #dc2626;">{{ $stats['not_claimed'] }}</div>
            </div>
            <div class="stat-card" style="box-shadow: 0 8px 20px rgba(2,6,23,0.08); border-radius: 14px; padding: 1.5rem; background: white;">
                <div class="stat-label" style="color: #6B7280; font-size: 0.85rem; margin-bottom: 0.5rem;">Total Received</div>
                <div class="stat-value" style="font-size: 1.5rem; font-weight: 700; color: #059669;">₱{{ number_format($stats['total_amount'], 2) }}</div>
            </div>
        </div>

        <!-- Claim History -->
        <div class="card" style="box-shadow: 0 8px 20px rgba(2,6,23,0.08); border-radius: 14px; padding: 1.5rem;">
            <h3 style="font-size: 1.1rem; font-weight: 700; color: #1F2937; margin-bottom: 1.5rem; margin-top: 0;">
                <i class="fas fa-history text-red-600 mr-2"></i>Claim History by Semester
            </h3>

            @if($claimHistory->isEmpty())
                <div style="text-align: center; padding: 2rem; color: #6B7280;">
                    <i class="fas fa-inbox" style="font-size: 2rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                    <p style="margin: 0;">No claim records yet. Your claims will appear here once tracking begins.</p>
                </div>
            @else
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    @foreach($claimHistory as $claim)
                        <div style="display: flex; justify-content: space-between; align-items: center; padding: 1.25rem; border-radius: 10px; 
                            @if($claim['status'] === 'claimed')
                                background: #ECFDF5; border-left: 4px solid #16a34a;
                            @elseif($claim['status'] === 'not_claimed')
                                background: #FEE2E2; border-left: 4px solid #dc2626;
                            @else
                                background: #FEF3C7; border-left: 4px solid #ca8a04;
                            @endif
                        ">
                            <div>
                                <div style="font-weight: 600; color: #1F2937; font-size: 1rem;">
                                    {{ $claim['academic_year'] }}
                                </div>
                                <div style="color: #6B7280; font-size: 0.9rem; margin-top: 0.25rem;">
                                    {{ $claim['semester_label'] }}
                                </div>
                            </div>
                            <div style="text-align: right;">
                                @if($claim['status'] === 'claimed')
                                    <span style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: #16a34a; color: white; border-radius: 20px; font-weight: 600; font-size: 0.85rem;">
                                        <i class="fas fa-check-circle"></i> Claimed
                                    </span>
                                    <div style="color: #059669; font-weight: 600; margin-top: 0.5rem;">
                                        ₱{{ number_format($claim['amount'], 2) }}
                                    </div>
                                @elseif($claim['status'] === 'not_claimed')
                                    <span style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: #dc2626; color: white; border-radius: 20px; font-weight: 600; font-size: 0.85rem;">
                                        <i class="fas fa-times-circle"></i> Not Claimed
                                    </span>
                                @else
                                    <span style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: #ca8a04; color: white; border-radius: 20px; font-weight: 600; font-size: 0.85rem;">
                                        <i class="fas fa-clock"></i> Pending
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Info Note -->
        <div style="margin-top: 1.5rem; padding: 1rem; background: #EFF6FF; border-radius: 10px; border-left: 4px solid #3B82F6;">
            <p style="margin: 0; color: #1E40AF; font-size: 0.9rem;">
                <i class="fas fa-info-circle mr-2"></i>
                <strong>Note:</strong> Claim records are updated by the scholarship office. If you believe there's an error, please contact the office.
            </p>
        </div>
    @endif

    <div style="margin-top: 2rem;">
        <a href="{{ route('student.dashboard.index') }}" class="btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
@endsection
