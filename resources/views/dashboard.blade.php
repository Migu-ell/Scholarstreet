@extends('layouts.admin')

@section('title', 'Dashboard - ScholarStreet')

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb-modern">
    <span class="active">Dashboard</span>
</div>

<!-- Page Header -->
<div class="mb-8">
    <h1 class="heading-primary mb-2 flex items-center gap-3">
        <i class="fas fa-chart-line text-red-600"></i>
        Dashboard
    </h1>
    <p class="text-muted">Scholarship Management System Overview</p>
</div>

<!-- Statistics Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="stat-card primary card-modern">
        <div class="stat-icon"><i class="fas fa-graduation-cap"></i></div>
        <div class="stat-number">{{ $totalScholars }}</div>
        <div class="stat-label">Total Scholars</div>
    </div>
    
    <div class="stat-card success card-modern">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-number">{{ $activeScholars }}</div>
        <div class="stat-label">Active Scholars</div>
    </div>
    
    <div class="stat-card warning card-modern">
        <div class="stat-icon"><i class="fas fa-book"></i></div>
        <div class="stat-number">{{ $graduatedScholars }}</div>
        <div class="stat-label">Graduated</div>
    </div>
    
    <div class="stat-card info card-modern">
        <div class="stat-icon"><i class="fas fa-peso-sign"></i></div>
        <div class="stat-number">₱{{ number_format($totalAmount / 1000, 0) }}k</div>
        <div class="stat-label">Active Scholarship Amount</div>
    </div>
</div>

<!-- Claim Tracking Section -->
@if(isset($claimStats) && $claimStats['total'] > 0)
<div class="mb-8">
    <h2 class="heading-secondary mb-4 flex items-center gap-3">
        <i class="fas fa-hand-holding-usd text-green-600"></i>
        Claim Tracking 
        <span class="text-sm font-normal text-gray-500">(Semester {{ $claimStats['current_semester'] }}, {{ $claimStats['current_year'] }})</span>
    </h2>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
        <!-- Claimed -->
        <div class="bg-white rounded-lg border-l-4 border-green-500 p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-2xl font-bold text-green-600">{{ $claimStats['claimed'] }}</p>
                    <p class="text-sm text-gray-600">Claimed</p>
                </div>
                <div class="text-green-500 text-2xl opacity-30">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
        
        <!-- Not Claimed -->
        <div class="bg-white rounded-lg border-l-4 border-red-500 p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-2xl font-bold text-red-600">{{ $claimStats['not_claimed'] }}</p>
                    <p class="text-sm text-gray-600">Not Claimed</p>
                </div>
                <div class="text-red-500 text-2xl opacity-30">
                    <i class="fas fa-times-circle"></i>
                </div>
            </div>
        </div>
        
        <!-- Total Disbursed -->
        <div class="bg-white rounded-lg border-l-4 border-blue-500 p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-2xl font-bold text-blue-600">₱{{ number_format($claimStats['total_claimed_amount'], 0) }}</p>
                    <p class="text-sm text-gray-600">Total Disbursed</p>
                </div>
                <div class="text-blue-500 text-2xl opacity-30">
                    <i class="fas fa-peso-sign"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Progress Bar -->
    @php
        $claimPercentage = $claimStats['total'] > 0 ? round(($claimStats['claimed'] / $claimStats['total']) * 100) : 0;
    @endphp
    <div class="bg-white rounded-lg p-4 shadow-sm">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-medium text-gray-700">Claim Progress</span>
            <span class="text-sm font-bold text-green-600">{{ $claimPercentage }}% Claimed</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-3">
            <div class="bg-green-500 h-3 rounded-full transition-all" style="width: {{ $claimPercentage }}%"></div>
        </div>
        <p class="text-xs text-gray-500 mt-2">{{ $claimStats['claimed'] }} of {{ $claimStats['total'] }} scholars have claimed their scholarship this semester</p>
    </div>
</div>
@endif

<!-- Section Divider -->
<div class="section-divider"></div>

<!-- Quick Actions Section -->
<div class="mb-8">
    <h2 class="heading-secondary mb-6 flex items-center gap-3">
        <i class="fas fa-bolt text-yellow-500"></i>
        Quick Actions
    </h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Scholars Card -->
        <div class="card-modern p-6 hover:shadow-lg transition-all">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-book-reader text-red-600 text-xl"></i>
                </div>
                <h3 class="heading-tertiary">Manage Scholars</h3>
            </div>
            <p class="text-muted mb-4">Add new scholars, edit records, view details, and manage scholarship status.</p>
            <div class="flex flex-col gap-2">
                <a href="{{ route('scholars.index') }}" class="btn-primary text-center">
                    <i class="fas fa-list"></i>View All Scholars
                </a>
                <a href="{{ route('scholars.create') }}" class="btn-secondary text-center">
                    <i class="fas fa-plus"></i>Add Scholar
                </a>
            </div>
        </div>
        
        <!-- Notifications Card -->
        <div class="card-modern p-6 hover:shadow-lg transition-all">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-envelope text-blue-600 text-xl"></i>
                </div>
                <h3 class="heading-tertiary">Send Notifications</h3>
            </div>
            <p class="text-muted mb-4">Send email and SMS notifications about payments, deadlines, and announcements.</p>
            <div class="flex flex-col gap-2">
                <a href="{{ route('notifications.index') }}" class="btn-primary text-center">
                    <i class="fas fa-inbox"></i>Notification Center
                </a>
                <a href="{{ route('notifications.create') }}" class="btn-secondary text-center">
                    <i class="fas fa-pen"></i>New Message
                </a>
            </div>
        </div>
        
        <!-- Analytics Card -->
        <div class="card-modern p-6 hover:shadow-lg transition-all">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-map-pin text-green-600 text-xl"></i>
                </div>
                <h3 class="heading-tertiary">Location Analytics</h3>
            </div>
            <p class="text-muted mb-4">View geographic distribution of scholars with interactive maps and analysis.</p>
            <div class="flex flex-col gap-2">
                <a href="{{ route('analytics.locations') }}" class="btn-primary text-center">
                    <i class="fas fa-globe"></i>View Analytics
                </a>
            </div>
        </div>
        
        <!-- Claims Tracking Card -->
        <div class="card-modern p-6 hover:shadow-lg transition-all">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <i class="fas fa-hand-holding-usd text-purple-600 text-xl"></i>
                </div>
                <h3 class="heading-tertiary">Claims Tracking</h3>
            </div>
            <p class="text-muted mb-4">Monitor scholarship claims, track disbursements, and manage payment status.</p>
            <div class="flex flex-col gap-2">
                <a href="{{ route('analytics.claims') }}" class="btn-primary text-center">
                    <i class="fas fa-chart-pie"></i>View Claims
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Pending Notifications Alert -->
@if($pendingNotifications > 0)
<div class="mb-8 p-4 bg-amber-50 border-l-4 border-amber-400 rounded-lg flex items-center gap-4">
    <div class="text-amber-600 text-xl">
        <i class="fas fa-exclamation-triangle"></i>
    </div>
    <div class="flex-1">
        <p class="font-semibold text-amber-900">Pending Notifications</p>
        <p class="text-sm text-amber-700">You have {{ $pendingNotifications }} pending notification(s) that need attention.</p>
    </div>
    <a href="{{ route('notifications.index') }}" class="btn-primary ml-auto">
        <i class="fas fa-arrow-right"></i>Review
    </a>
</div>
@endif

<!-- Recent Scholars Section -->
@if($recentScholars->count() > 0)
<div class="mb-8">
    <h2 class="heading-secondary mb-6 flex items-center gap-3">
        <i class="fas fa-clock text-purple-600"></i>
        Recent Scholars
    </h2>
    
    <!-- Desktop Table -->
    <div class="card-modern overflow-hidden desktop-table">
        <table class="table-modern">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Student ID</th>
                    <th>Course</th>
                    <th>Scholarship</th>
                    <th>Status</th>
                    <th>Added</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentScholars as $scholar)
                <tr>
                    <td>
                        <div class="font-semibold">{{ $scholar->first_name }} {{ $scholar->last_name }}</div>
                    </td>
                    <td>{{ $scholar->student_id }}</td>
                    <td>{{ $scholar->course }}</td>
                    <td>₱{{ number_format($scholar->scholarship_amount, 2) }}</td>
                    <td>
                        @if($scholar->status == 'active')
                            <span class="badge-success"><i class="fas fa-check-circle mr-1"></i>Active</span>
                        @elseif($scholar->status == 'graduated')
                            <span class="badge-info"><i class="fas fa-graduation-cap mr-1"></i>Graduated</span>
                        @elseif($scholar->status == 'suspended')
                            <span class="badge-warning"><i class="fas fa-pause-circle mr-1"></i>Suspended</span>
                        @else
                            <span class="badge-danger"><i class="fas fa-times-circle mr-1"></i>{{ ucfirst($scholar->status) }}</span>
                        @endif
                    </td>
                    <td>{{ $scholar->created_at->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Mobile Cards -->
    <div class="mobile-cards" style="display: none;">
        @foreach($recentScholars as $scholar)
            <div class="mobile-card">
                <div class="mobile-card-header">
                    <div>
                        <div class="font-semibold text-gray-900">{{ $scholar->first_name }} {{ $scholar->last_name }}</div>
                        <div class="text-xs text-gray-500">{{ $scholar->student_id }}</div>
                    </div>
                    @if($scholar->status == 'active')
                        <span class="badge-success text-xs">Active</span>
                    @elseif($scholar->status == 'graduated')
                        <span class="badge-info text-xs">Graduated</span>
                    @elseif($scholar->status == 'suspended')
                        <span class="badge-warning text-xs">Suspended</span>
                    @else
                        <span class="badge-danger text-xs">{{ ucfirst($scholar->status) }}</span>
                    @endif
                </div>
                <dl class="mobile-card-info">
                    <dt>Course</dt>
                    <dd>{{ Str::limit($scholar->course, 18) }}</dd>
                    <dt>Amount</dt>
                    <dd class="text-green-600 font-semibold">₱{{ number_format($scholar->scholarship_amount, 2) }}</dd>
                    <dt>Added</dt>
                    <dd>{{ $scholar->created_at->format('M d, Y') }}</dd>
                </dl>
            </div>
        @endforeach
    </div>
</div>
@endif

@endsection