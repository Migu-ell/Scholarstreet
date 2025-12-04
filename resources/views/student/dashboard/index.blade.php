@extends('layouts.student')

@section('title', 'Student Dashboard')

@section('content')
    <div class="page-header">
        <h1 class="page-title">Hello, {{ $scholar ? $scholar->full_name : $user->name }}! 👋</h1>
        <p class="page-subtitle">Welcome to your ScholarStreet Dashboard</p>
    </div>

    @if($scholar)
        <!-- Scholar Info Card -->
        <div class="card mb-6">
            <h2 style="font-size: 1.25rem; font-weight: 700; color: #1F2937; margin-bottom: 1.5rem;">
                <i class="fas fa-user-graduate text-red-600 mr-2"></i>Your Scholarship Information
            </h2>
            
            <div class="info-grid">
                <!-- Personal Info -->
                <div class="info-section">
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-id-card mr-2"></i>Student ID</span>
                        <span class="info-value">{{ $scholar->student_id }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-user mr-2"></i>Full Name</span>
                        <span class="info-value">{{ $scholar->full_name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-envelope mr-2"></i>Email</span>
                        <span class="info-value">{{ $scholar->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-phone mr-2"></i>Contact</span>
                        <span class="info-value">{{ $scholar->contact_number ?? 'Not set' }}</span>
                    </div>
                </div>
                
                <!-- Academic Info -->
                <div class="info-section">
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-graduation-cap mr-2"></i>Course</span>
                        <span class="info-value">{{ $scholar->course }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-layer-group mr-2"></i>Year Level</span>
                        <span class="info-value">{{ $scholar->year_level }}{{ $scholar->year_level == 1 ? 'st' : ($scholar->year_level == 2 ? 'nd' : ($scholar->year_level == 3 ? 'rd' : 'th')) }} Year</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-award mr-2"></i>Scholarship Type</span>
                        <span class="info-value">{{ $scholar->scholarship_type }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-money-bill-wave mr-2"></i>Amount</span>
                        <span class="info-value font-bold" style="color: #16a34a;">₱{{ number_format($scholar->scholarship_amount, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Status Badge -->
            <div class="mt-6 pt-4 border-t border-gray-200">
                <div class="flex items-center gap-3">
                    <span class="text-sm font-medium text-gray-600">Status:</span>
                    @if($scholar->status === 'active')
                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                            <i class="fas fa-check-circle mr-1"></i>Active Scholar
                        </span>
                    @elseif($scholar->status === 'graduated')
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold">
                            <i class="fas fa-graduation-cap mr-1"></i>Graduated
                        </span>
                    @else
                        <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-sm font-semibold">
                            {{ ucfirst($scholar->status) }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Scholarship Claim Section -->
        @if($scholar->status === 'active')
        <div class="card mb-6">
            <h2 style="font-size: 1.25rem; font-weight: 700; color: #1F2937; margin-bottom: 1rem;">
                <i class="fas fa-hand-holding-usd text-red-600 mr-2"></i>Scholarship Claim
            </h2>
            
            @php
                $semesterLabel = $currentSemester == 1 ? '1st Semester' : '2nd Semester';
                $academicYear = $currentYear . '-' . ($currentYear + 1);
            @endphp
            
            <div class="p-4 rounded-lg" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border: 1px solid #f59e0b;">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <p class="text-amber-800 font-semibold text-lg">{{ $semesterLabel }}, A.Y. {{ $academicYear }}</p>
                        <p class="text-amber-700 text-sm mt-1">
                            @if($currentClaim && $currentClaim->claim_status === 'claimed')
                                <i class="fas fa-check-circle text-green-600 mr-1"></i>
                                You have claimed your scholarship for this semester.
                            @else
                                <i class="fas fa-info-circle mr-1"></i>
                                Have you received your scholarship allowance? Click the button to confirm.
                            @endif
                        </p>
                    </div>
                    
                    <div>
                        @if($currentClaim && $currentClaim->claim_status === 'claimed')
                            <span class="inline-flex items-center px-4 py-2 bg-green-100 text-green-800 rounded-lg font-semibold">
                                <i class="fas fa-check-circle mr-2"></i>Claimed
                            </span>
                        @else
                            <form id="claimForm" action="{{ route('student.claim.store') }}" method="POST">
                                @csrf
                                <button type="button" onclick="confirmClaim()" class="inline-flex items-center px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition shadow-lg hover:shadow-xl">
                                    <i class="fas fa-check mr-2"></i>I Have Claimed My Scholarship
                                </button>
                            </form>
                            <script>
                            function confirmClaim() {
                                Swal.fire({
                                    title: 'Confirm Scholarship Claim',
                                    html: 'Are you sure you have received your scholarship allowance of <strong>₱{{ number_format($scholar->scholarship_amount, 2) }}</strong> for <strong>{{ $semesterLabel }}</strong>?',
                                    icon: 'question',
                                    showCancelButton: true,
                                    confirmButtonColor: '#16a34a',
                                    cancelButtonColor: '#6b7280',
                                    confirmButtonText: 'Yes, I Have Claimed It',
                                    cancelButtonText: 'Cancel'
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        document.getElementById('claimForm').submit();
                                    }
                                });
                            }
                            </script>
                        @endif
                    </div>
                </div>
            </div>
            
            <p class="text-xs text-gray-500 mt-3">
                <i class="fas fa-info-circle mr-1"></i>
                Only click "I Have Claimed" after you have actually received your scholarship allowance.
            </p>
        </div>
        @endif

        <!-- Recent Notifications -->
        <div class="card" x-data="{ expanded: false }">
            <div class="flex items-center justify-between mb-4">
                <h2 style="font-size: 1.25rem; font-weight: 700; color: #1F2937;">
                    <i class="fas fa-bell text-red-600 mr-2"></i>Recent Notifications
                    @if($notifications->count() > 0)
                        <span class="text-sm font-normal text-gray-500">({{ $notifications->count() }})</span>
                    @endif
                </h2>
                @if($notifications->count() > 3)
                <button @click="expanded = !expanded" class="text-sm text-red-600 hover:text-red-700 font-medium flex items-center gap-1">
                    <span x-text="expanded ? 'Show Less' : 'View All'"></span>
                    <i class="fas" :class="expanded ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                </button>
                @endif
            </div>

            @if($notifications->count() > 0)
                <div class="space-y-3">
                    @foreach($notifications as $index => $notification)
                        <div class="notification-item p-4 bg-gray-50 rounded-lg border border-gray-200"
                             x-show="expanded || {{ $index }} < 3"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0"
                             x-transition:enter-end="opacity-100">
                            <div class="flex justify-between items-start">
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ $notification->title }}</h4>
                                    <p class="text-sm text-gray-600 mt-1">{{ Str::limit($notification->message, 150) }}</p>
                                </div>
                                <span class="text-xs text-gray-500 whitespace-nowrap ml-4">
                                    {{ $notification->sent_at ? $notification->sent_at->diffForHumans() : 'Unknown' }}
                                </span>
                            </div>
                            @if($notification->channel)
                                <div class="mt-2">
                                    <span class="text-xs px-2 py-1 bg-blue-100 text-blue-700 rounded">
                                        via {{ ucfirst($notification->channel) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
                @if($notifications->count() > 3)
                <div class="mt-4 text-center" x-show="!expanded">
                    <p class="text-sm text-gray-500">+ {{ $notifications->count() - 3 }} more notification(s)</p>
                </div>
                @endif
            @else
                <p class="text-gray-500 text-center py-8">
                    <i class="fas fa-inbox text-4xl mb-3 block text-gray-300"></i>
                    No notifications yet.
                </p>
            @endif
        </div>

    @else
        <!-- No Scholar Record Found -->
        <div class="card text-center py-12">
            <i class="fas fa-exclamation-triangle text-5xl text-yellow-500 mb-4"></i>
            <h2 class="text-xl font-bold text-gray-800 mb-2">Scholar Record Not Found</h2>
            <p class="text-gray-600 mb-4">
                Your email ({{ $user->email }}) is not linked to any scholar record in our system.
            </p>
            <p class="text-sm text-gray-500">
                Please contact the Scholarship Office to verify your registration.
            </p>
        </div>
    @endif

    <style>
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
        }
        .info-section {
            background: #f9fafb;
            border-radius: 8px;
            padding: 1rem;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e5e7eb;
            gap: 1rem;
        }
        .info-row:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .info-row:first-child {
            padding-top: 0;
        }
        .info-label {
            color: #6b7280;
            font-size: 0.875rem;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .info-value {
            color: #1f2937;
            font-weight: 500;
            text-align: right;
            word-break: break-word;
        }
        .card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        .mb-6 {
            margin-bottom: 1.5rem;
        }
    </style>
@endsection

