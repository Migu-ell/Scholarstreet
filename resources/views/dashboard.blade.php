@extends('layouts.admin')

@section('title', 'Dashboard - ScholarStreet')

@section('content')
<style>

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border-left: 4px solid;
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .stat-card.scholars {
        border-left-color: #3b82f6;
    }

    .stat-card.active {
        border-left-color: #10b981;
    }

    .stat-card.graduated {
        border-left-color: #f59e0b;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        margin-bottom: 8px;
    }

    .scholars .stat-number { color: #3b82f6; }
    .active .stat-number { color: #10b981; }
    .graduated .stat-number { color: #f59e0b; }

    .stat-label {
        color: #64748b;
        font-size: 1rem;
        font-weight: 500;
    }

    .actions-section {
        margin-bottom: 30px;
    }

    .actions-title {
        font-size: 1.5rem;
        margin-bottom: 20px;
        color: #1e293b;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 10px;
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
    }

    .action-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        transition: all 0.2s;
    }

    .action-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(0,0,0,0.1);
    }

    .action-card h3 {
        font-size: 1.2rem;
        margin-bottom: 10px;
        color: #d10000;
        display: flex;
        align-items: center;
    }

    .action-card p {
        color: #64748b;
        margin-bottom: 15px;
        line-height: 1.5;
    }

    .btn {
        display: inline-block;
        padding: 10px 20px;
        background: #009933;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 500;
        transition: background 0.2s;
        margin-right: 10px;
        margin-bottom: 8px;
    }

    .btn:hover {
        background: #007722;
    }

    .btn-secondary {
        background: #64748b;
    }

    .btn-secondary:hover {
        background: #475569;
    }

    .recent-section {
        margin-bottom: 30px;
    }

    .recent-title {
        font-size: 1.5rem;
        margin-bottom: 20px;
        color: #1e293b;
    }

    .recent-list {
        background: white;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .recent-item {
        padding: 15px 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .recent-item:last-child {
        border-bottom: none;
    }

    .scholar-info {
        display: flex;
        flex-direction: column;
    }

    .scholar-name {
        font-weight: 600;
        color: #1e293b;
    }

    .scholar-details {
        color: #64748b;
        font-size: 0.9rem;
    }

    .status-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .status-active {
        background: #dcfce7;
        color: #166534;
    }

    .status-inactive {
        background: #fef3c7;
        color: #92400e;
    }

    .status-graduated {
        background: #dbeafe;
        color: #1e40af;
    }
</style>

<!-- Page Header -->
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-600 mt-1">Scholarship Management System Overview</p>
</div>

<!-- Statistics Grid -->
<div class="stats-grid">
            <div class="stat-card scholars">
                <div class="stat-number">{{ $totalScholars }}</div>
                <div class="stat-label">Total Scholars</div>
            </div>
            <div class="stat-card active">
                <div class="stat-number">{{ $activeScholars }}</div>
                <div class="stat-label">Active Scholars</div>
            </div>
            <div class="stat-card graduated">
                <div class="stat-number">{{ $graduatedScholars }}</div>
                <div class="stat-label">Graduated Scholars</div>
            </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="actions-section">
    <h2 class="actions-title">Quick Actions</h2>
    <div class="actions-grid">
        <div class="action-card">
            <h3>📚 Manage Scholars</h3>
            <p>Add new scholars, edit existing records, view scholar details, and manage scholarship status.</p>
            <a href="{{ route('scholars.index') }}" class="btn">View All Scholars</a>
            <a href="{{ route('scholars.create') }}" class="btn btn-secondary">Add New Scholar</a>
        </div>
        
        <div class="action-card">
            <h3>📧 Send Notifications</h3>
            <p>Send email and SMS notifications to scholars about payments, deadlines, and important announcements.</p>
            <a href="{{ route('notifications.index') }}" class="btn">Notification Center</a>
            <a href="{{ route('notifications.create') }}" class="btn btn-secondary">Quick Message</a>
        </div>

        <div class="action-card">
            <h3>📍 Location Analytics</h3>
            <p>View geographic distribution of scholars with interactive maps and regional analysis.</p>
            <br>
            <a href="{{ route('analytics.locations') }}" class="btn">View Map Analytics</a>
        </div>
        
        @if($pendingNotifications > 0)
        <div class="action-card" style="border-left: 4px solid #ef4444;">
            <h3>⚠️ Pending Notifications</h3>
            <p>You have {{ $pendingNotifications }} pending notification(s) that need attention.</p>
            <a href="{{ route('notifications.index') }}" class="btn" style="background: #ef4444;">Review Pending</a>
        </div>
        @endif
    </div>
</div>

<!-- Recent Scholars -->
@if($recentScholars->count() > 0)
<div class="recent-section">
    <h2 class="recent-title">📋 Recent Scholars</h2>
    <div class="recent-list">
        @foreach($recentScholars as $scholar)
        <div class="recent-item">
            <div class="scholar-info">
                <span class="scholar-name">{{ $scholar->first_name }} {{ $scholar->last_name }}</span>
                <span class="scholar-details">{{ $scholar->student_id }} • {{ $scholar->course }} • ₱{{ number_format($scholar->scholarship_amount, 2) }}</span>
            </div>
            <div>
                <span class="status-badge status-{{ $scholar->status }}">
                    @if($scholar->status == 'active') ✓ Active
                    @elseif($scholar->status == 'graduated') 🎓 Graduated
                    @elseif($scholar->status == 'inactive') ⏸️ Inactive
                    @else {{ ucfirst($scholar->status) }}
                    @endif
                </span>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

@endsection