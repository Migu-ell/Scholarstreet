@extends('layouts.admin')

@section('title', 'Dashboard - ScholarStreet')

@section('content')
<style>
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 1.75rem;
        border-left: 5px solid;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 80px;
        height: 80px;
        background: radial-gradient(circle, rgba(0,0,0,0.03) 0%, transparent 70%);
        border-radius: 50%;
        transform: translate(20px, -20px);
    }
    
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.12);
    }
    
    .stat-card.primary { border-left-color: #C62828; }
    .stat-card.success { border-left-color: #10B981; }
    .stat-card.warning { border-left-color: #F59E0B; }
    .stat-card.info { border-left-color: #3B82F6; }
    
    .stat-number {
        font-size: 2.75rem;
        font-weight: 700;
        line-height: 1;
        margin-bottom: 0.75rem;
    }
    
    .stat-card.primary .stat-number { color: #C62828; }
    .stat-card.success .stat-number { color: #10B981; }
    .stat-card.warning .stat-number { color: #F59E0B; }
    .stat-card.info .stat-number { color: #3B82F6; }
    
    .stat-label {
        font-size: 0.95rem;
        font-weight: 500;
        color: #6B7280;
        letter-spacing: 0.3px;
    }
    
    .stat-icon {
        position: absolute;
        top: 1.75rem;
        right: 1.75rem;
        font-size: 2.5rem;
        opacity: 0.1;
    }
</style>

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
    
    <div class="card-modern overflow-hidden">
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
</div>
@endif

@endsection