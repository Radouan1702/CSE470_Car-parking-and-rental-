@extends('layouts.carbook')

@section('title', 'Provider Dashboard')

@push('styles')
<style>
    .provider-header {
        background-image: url('{{ asset('carbook/images/bg_1.jpg') }}');
        background-size: cover;
        background-position: center;
        padding: 60px 0 220px 0;
        position: relative;
        overflow: visible;
    }
    
    .provider-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        z-index: 1;
    }
    
    .provider-header .container {
        position: relative;
        z-index: 2;
    }
    
    .provider-header h1 {
        color: #ffffff;
    }
    
    .provider-header h1 .brand-text {
        color: #01d28e;
    }
    
    .provider-header p {
        color: #ffffff;
        opacity: 0.9;
    }
    
    .provider-dashboard {
        background: #f8f9fa;
        padding: 0 0 60px 0;
        margin-top: -40px;
        position: relative;
        z-index: 3;
    }
    
    .stat-card {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        height: 100%;
        border-top: 4px solid #667eea;
        position: relative;
        overflow: hidden;
    }
    
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }
    
    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.15);
    }
    
    .stat-card.blue::before { background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%); }
    .stat-card.yellow::before { background: linear-gradient(90deg, #fa709a 0%, #fee140 100%); }
    .stat-card.green::before { background: linear-gradient(90deg, #30cfd0 0%, #330867 100%); }
    .stat-card.cyan::before { background: linear-gradient(90deg, #a8edea 0%, #fed6e3 100%); }
    
    .stat-icon {
        font-size: 42px;
        margin-bottom: 15px;
        opacity: 0.8;
    }
    
    .stat-value {
        font-size: 32px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 5px;
    }
    
    .stat-label {
        font-size: 14px;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .stat-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        margin-top: 8px;
    }
    
    .quick-actions {
        background: white;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        margin-bottom: 30px;
    }
    
    .action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 25px 15px;
        border: 2px dashed #dee2e6;
        border-radius: 10px;
        text-decoration: none;
        color: #495057;
        transition: all 0.3s ease;
        height: 140px;
    }
    
    .action-btn:hover {
        border-color: #1089ff;
        background: #e7f3ff;
        color: #1089ff;
        text-decoration: none;
        transform: translateY(-3px);
    }
    
    .action-btn i {
        font-size: 36px;
        margin-bottom: 10px;
    }
    
    .action-btn span {
        font-size: 14px;
        font-weight: 600;
    }
    
    .content-card {
        background: white;
        border-radius: 10px;
        padding: 25px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        margin-bottom: 30px;
    }
    
    .content-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f1f1f1;
    }
    
    .content-card-title {
        font-size: 18px;
        font-weight: 600;
        color: #1a1a1a;
        margin: 0;
    }
    
    .request-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        margin-bottom: 12px;
        transition: all 0.3s ease;
    }
    
    .request-item:hover {
        background: #e9ecef;
        transform: translateX(5px);
    }
    
    .request-user {
        display: flex;
        align-items: center;
    }
    
    .request-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 600;
        margin-right: 15px;
    }
    
    .request-details h6 {
        margin: 0 0 3px 0;
        font-size: 14px;
        font-weight: 600;
        color: #1a1a1a;
    }
    
    .request-details p {
        margin: 0;
        font-size: 12px;
        color: #6c757d;
    }
    
    .request-meta {
        text-align: right;
    }
    
    .request-amount {
        font-size: 16px;
        font-weight: 700;
        color: #28a745;
        margin-bottom: 3px;
    }
    
    .badge {
        padding: 5px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .badge-pending { background: #fff3cd; color: #856404; }
    .badge-accepted { background: #d4edda; color: #155724; }
    .badge-rejected { background: #f8d7da; color: #721c24; }
    
    .listing-item {
        display: flex;
        align-items: center;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 8px;
        margin-bottom: 12px;
        transition: all 0.3s ease;
    }
    
    .listing-item:hover {
        background: #e9ecef;
    }
    
    .listing-img {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        object-fit: cover;
        margin-right: 15px;
    }
    
    .listing-placeholder {
        width: 80px;
        height: 80px;
        border-radius: 8px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }
    
    .listing-placeholder i {
        font-size: 32px;
        color: white;
    }
    
    .listing-info {
        flex: 1;
    }
    
    .listing-info h6 {
        margin: 0 0 5px 0;
        font-size: 15px;
        font-weight: 600;
        color: #1a1a1a;
    }
    
    .listing-info p {
        margin: 0;
        font-size: 12px;
        color: #6c757d;
    }
    
    .listing-stats {
        text-align: right;
    }
    
    .listing-revenue {
        font-size: 18px;
        font-weight: 700;
        color: #28a745;
    }
    
    .listing-bookings {
        font-size: 12px;
        color: #6c757d;
    }
    
    .empty-state {
        text-align: center;
        padding: 50px 20px;
    }
    
    .empty-state i {
        font-size: 64px;
        color: #dee2e6;
        margin-bottom: 20px;
    }
    
    .empty-state h5 {
        color: #6c757d;
        margin-bottom: 10px;
    }
    
    .empty-state p {
        color: #adb5bd;
        margin-bottom: 20px;
    }
    
    .progress-wrapper {
        margin-bottom: 20px;
    }
    
    .progress-label {
        display: flex;
        justify-content: space-between;
        margin-bottom: 8px;
        font-size: 13px;
    }
    
    .progress {
        height: 10px;
        border-radius: 10px;
    }
    
    .table-responsive {
        margin-top: 20px;
    }
    
    .table {
        margin-bottom: 0;
    }
    
    .table thead th {
        border-bottom: 2px solid #dee2e6;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6c757d;
        font-weight: 600;
    }
    
    .table td {
        vertical-align: middle;
        padding: 15px 10px;
    }
    
    .btn-action {
        padding: 6px 15px;
        font-size: 12px;
        border-radius: 5px;
        margin: 0 2px;
        transition: all 0.3s ease;
    }
    
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 60px 0 40px;
        margin-bottom: 40px;
    }
    
    .page-header h1 {
        font-size: 36px;
        font-weight: 700;
        margin-bottom: 10px;
    }
    
    .page-header p {
        font-size: 16px;
        opacity: 0.9;
    }
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="provider-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 style="font-size: 42px; font-weight: 700; margin-bottom: 10px;">
                    <span style="color: #ffffff;">Car</span><span class="brand-text">PR</span> <span style="color: #ffffff;">Provider Dashboard</span>
                </h1>
                <p style="font-size: 18px; margin: 0;">Welcome back, <strong>{{ Auth::user()->name }}</strong>! Manage your parking listings and bookings.</p>
            </div>
            <div class="col-md-4 text-md-right">
                <a href="{{ route('parking.create') }}" class="btn btn-primary btn-lg" style="box-shadow: 0 4px 15px rgba(1, 210, 142, 0.3); font-weight: 600; background: #01d28e; border: none;">
                    <i class="fas fa-plus mr-2"></i> New Listing
                </a>
            </div>
        </div>
    </div>
</div>

<div class="provider-dashboard">
    <div class="container">
        
        <!-- Statistics Cards -->
        <div class="row mb-5">
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-card blue">
                    <div class="stat-icon" style="color: #4facfe;">
                        <i class="fas fa-home"></i>
                    </div>
                    <div class="stat-value">{{ $stats['total_listings'] }}</div>
                    <div class="stat-label">Total Listings</div>
                    <span class="stat-badge" style="background: #e7f7ff; color: #0066cc;">{{ $stats['active_listings'] }} Active</span>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-card yellow">
                    <div class="stat-icon" style="color: #fa709a;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-value">{{ $stats['pending_requests'] }}</div>
                    <div class="stat-label">Pending Requests</div>
                    @if($stats['today_requests'] > 0)
                        <span class="stat-badge" style="background: #fff3e0; color: #e65100;">+{{ $stats['today_requests'] }} Today</span>
                    @endif
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-card green">
                    <div class="stat-icon" style="color: #30cfd0;">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div class="stat-value">${{ number_format($stats['total_revenue'], 0) }}</div>
                    <div class="stat-label">Total Revenue (Completed)</div>
                    <span class="stat-badge" style="background: #e8f5e9; color: #2e7d32;">{{ $stats['accepted_requests'] }} Bookings</span>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="stat-card cyan">
                    <div class="stat-icon" style="color: #a8edea;">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-value">${{ number_format($stats['monthly_revenue'], 0) }}</div>
                    <div class="stat-label">This Month</div>
                    <span class="stat-badge" style="background: #424242; color: white;">{{ now()->format('M Y') }}</span>
                </div>
            </div>
        </div>

        @if($stats['pending_earnings'] > 0)
        <div class="alert" style="background: linear-gradient(135deg, #fff9e6 0%, #ffe8cc 100%); border-left: 4px solid #f39c12; margin-bottom: 30px; padding: 20px; border-radius: 8px;">
            <div style="display: flex; align-items: center;">
                <i class="fas fa-coins" style="font-size: 32px; color: #f39c12; margin-right: 20px;"></i>
                <div>
                    <h5 style="margin: 0 0 8px 0; color: #333; font-weight: 600;">
                        <i class="fas fa-clock mr-2"></i>Pending Earnings: ${{ number_format($stats['pending_earnings'], 2) }}
                    </h5>
                    <p style="margin: 0; color: #666; font-size: 14px;">
                        You have accepted bookings worth <strong>${{ number_format($stats['pending_earnings'], 2) }}</strong>. 
                        Complete these bookings to add them to your available balance.
                    </p>
                </div>
            </div>
        </div>
        @endif

        <!-- Quick Actions -->
        <div class="quick-actions">
            <h4 class="mb-4" style="font-size: 24px; font-weight: 600; color: #2c3e50;"><i class="fas fa-bolt mr-2 text-primary"></i> Quick Actions</h4>
            <div class="row">
                <div class="col-md-3 col-sm-6 mb-3">
                    <a href="{{ route('parking.create') }}" class="action-btn">
                        <i class="fas fa-plus-circle"></i>
                        <span>Add New Listing</span>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <a href="{{ route('parking.index') }}" class="action-btn">
                        <i class="fas fa-list-ul"></i>
                        <span>Manage Listings</span>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <a href="{{ route('parking.requests.all') }}" class="action-btn">
                        <i class="fas fa-bell"></i>
                        <span>View All Requests</span>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <a href="{{ route('provider.earnings.index') }}" class="action-btn">
                        <i class="fas fa-wallet"></i>
                        <span>My Earnings</span>
                    </a>
                </div>
                <div class="col-md-3 col-sm-6 mb-3">
                    <a href="{{ route('provider.bookings.index') }}" class="action-btn">
                        <i class="fas fa-user-cog"></i>
                        <span>Manage Customers</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Recent Booking Requests -->
            <div class="col-lg-6">
                <div class="content-card">
                    <div class="content-card-header">
                        <h5 class="content-card-title" style="font-size: 20px; font-weight: 600; color: #2c3e50;">
                            <i class="fas fa-bell mr-2 text-primary"></i> Recent Booking Requests
                        </h5>
                        @if($stats['pending_requests'] > 0)
                            <span class="badge badge-pending">{{ $stats['pending_requests'] }} Pending</span>
                        @endif
                    </div>
                    
                    @if($recentRequests->count() > 0)
                        <div class="requests-list">
                            @foreach($recentRequests->take(5) as $request)
                                <div class="request-item">
                                    <div class="request-user">
                                        <div class="request-avatar">
                                            {{ strtoupper(substr($request->user->name, 0, 1)) }}
                                        </div>
                                        <div class="request-details">
                                            <h6>{{ $request->user->name }}</h6>
                                            <p>
                                                <i class="icon-map-pin"></i> {{ Str::limit($request->parking->title, 25) }}
                                            </p>
                                            <p>
                                                <i class="icon-calendar"></i> {{ $request->start_datetime->format('M d, H:i') }} - {{ $request->end_datetime->format('H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="request-meta">
                                        <div class="request-amount">${{ number_format($request->total_fare, 2) }}</div>
                                        @if($request->status === 'pending')
                                            <span class="badge badge-pending">Pending</span>
                                        @elseif($request->status === 'accepted')
                                            <span class="badge badge-accepted">Accepted</span>
                                        @else
                                            <span class="badge badge-rejected">Rejected</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        @if($recentRequests->count() > 5)
                            <div class="text-center mt-3">
                                <a href="{{ route('parking.index') }}" class="btn btn-primary btn-sm">View All Requests</a>
                            </div>
                        @endif
                    @else
                        <div class="empty-state">
                            <i class="icon-inbox"></i>
                            <h5>No Booking Requests</h5>
                            <p>You haven't received any booking requests yet.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Top Performing Listings -->
            <div class="col-lg-6">
                <div class="content-card">
                    <div class="content-card-header">
                        <h5 class="content-card-title" style="font-size: 20px; font-weight: 600; color: #2c3e50;">
                            <i class="fas fa-star mr-2 text-warning"></i> Top Performing Listings
                        </h5>
                    </div>
                    
                    @if($topListings->count() > 0)
                        <div class="listings-list">
                            @foreach($topListings as $listing)
                                @php
                                    $revenue = $listing->requests->where('status', 'accepted')->sum('total_fare');
                                    $bookings = $listing->requests->where('status', 'accepted')->count();
                                @endphp
                                <div class="listing-item">
                                    @if($listing->photo_path)
                                        <img src="{{ asset('storage/' . $listing->photo_path) }}" alt="{{ $listing->title }}" class="listing-img">
                                    @else
                                        <div class="listing-placeholder">
                                            <i class="icon-home"></i>
                                        </div>
                                    @endif
                                    <div class="listing-info">
                                        <h6>{{ Str::limit($listing->title, 30) }}</h6>
                                        <p><i class="icon-map-pin"></i> {{ Str::limit($listing->full_address, 35) }}</p>
                                        <p class="listing-bookings">{{ $bookings }} bookings</p>
                                    </div>
                                    <div class="listing-stats">
                                        <div class="listing-revenue">${{ number_format($revenue, 0) }}</div>
                                        <a href="{{ route('parking.public.show', $listing) }}" class="btn btn-sm btn-outline-primary mt-2">View</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <i class="icon-home"></i>
                            <h5>No Listings Yet</h5>
                            <p>Create your first parking listing to get started.</p>
                            <a href="{{ route('parking.create') }}" class="btn btn-primary">Create Listing</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Booking Statistics -->
        @if($stats['total_requests'] > 0)
        <div class="row mt-4">
            <div class="col-lg-6">
                <div class="content-card">
                    <div class="content-card-header">
                        <h5 class="content-card-title">
                            <i class="icon-pie-chart mr-2 text-info"></i> Requests by Status
                        </h5>
                    </div>
                    
                    <div class="progress-wrapper">
                        <div class="progress-label">
                            <span><strong>Accepted</strong></span>
                            <span class="text-success">{{ $stats['accepted_requests'] }} ({{ $stats['total_requests'] > 0 ? round($stats['accepted_requests'] / $stats['total_requests'] * 100) : 0 }}%)</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-success" style="width: {{ $stats['total_requests'] > 0 ? ($stats['accepted_requests'] / $stats['total_requests'] * 100) : 0 }}%"></div>
                        </div>
                    </div>
                    
                    <div class="progress-wrapper">
                        <div class="progress-label">
                            <span><strong>Pending</strong></span>
                            <span class="text-warning">{{ $stats['pending_requests'] }} ({{ $stats['total_requests'] > 0 ? round($stats['pending_requests'] / $stats['total_requests'] * 100) : 0 }}%)</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-warning" style="width: {{ $stats['total_requests'] > 0 ? ($stats['pending_requests'] / $stats['total_requests'] * 100) : 0 }}%"></div>
                        </div>
                    </div>
                    
                    <div class="progress-wrapper">
                        <div class="progress-label">
                            <span><strong>Rejected</strong></span>
                            <span class="text-danger">{{ $stats['rejected_requests'] }} ({{ $stats['total_requests'] > 0 ? round($stats['rejected_requests'] / $stats['total_requests'] * 100) : 0 }}%)</span>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-danger" style="width: {{ $stats['total_requests'] > 0 ? ($stats['rejected_requests'] / $stats['total_requests'] * 100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="content-card">
                    <div class="content-card-header">
                        <h5 class="content-card-title">
                            <i class="icon-bar-chart mr-2 text-primary"></i> Monthly Revenue (Last 6 Months)
                        </h5>
                    </div>
                    
                    @if($monthlyRevenue->count() > 0)
                        @foreach($monthlyRevenue as $month)
                            <div class="progress-wrapper">
                                <div class="progress-label">
                                    <span><strong>{{ \Carbon\Carbon::parse($month->month)->format('M Y') }}</strong> - {{ $month->bookings }} bookings</span>
                                    <span class="text-success">${{ number_format($month->revenue, 2) }}</span>
                                </div>
                                <div class="progress">
                                    @php
                                        $maxRevenue = $monthlyRevenue->max('revenue');
                                        $percentage = $maxRevenue > 0 ? ($month->revenue / $maxRevenue * 100) : 0;
                                    @endphp
                                    <div class="progress-bar bg-primary" style="width: {{ $percentage }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="empty-state">
                            <i class="icon-bar-chart"></i>
                            <h5>No Revenue Data</h5>
                            <p>Revenue data will appear here once you have accepted bookings.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @endif

        <!-- Your Parking Listings -->
        <div class="content-card mt-4">
            <div class="content-card-header">
                <h5 class="content-card-title">
                    <i class="icon-list mr-2 text-success"></i> Your Parking Listings
                </h5>
                <a href="{{ route('parking.index') }}" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            
            @if($parkingListings->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Listing</th>
                                <th>Status</th>
                                <th>Pricing Range</th>
                                <th>Requests</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($parkingListings->take(5) as $listing)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($listing->photo_path)
                                                <img src="{{ asset('storage/' . $listing->photo_path) }}" alt="{{ $listing->title }}" style="width: 50px; height: 50px; border-radius: 8px; object-fit: cover; margin-right: 12px;">
                                            @else
                                                <div style="width: 50px; height: 50px; border-radius: 8px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; margin-right: 12px;">
                                                    <i class="icon-home text-white"></i>
                                                </div>
                                            @endif
                                            <div>
                                                <strong>{{ Str::limit($listing->title, 35) }}</strong>
                                                <br><small class="text-muted">{{ Str::limit($listing->full_address, 30) }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($listing->status === 'active')
                                            <span class="badge badge-accepted">Active</span>
                                        @else
                                            <span class="badge" style="background: #e9ecef; color: #495057;">Inactive</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($listing->pricing->count() > 0)
                                            <strong>${{ number_format($listing->pricing->min('hourly_rate'), 0) }} - ${{ number_format($listing->pricing->max('hourly_rate'), 0) }}</strong>/hr
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $listing->total_requests }}</strong> total
                                        @if($listing->pending_requests > 0)
                                            <br><span class="badge badge-pending">{{ $listing->pending_requests }} pending</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('parking.public.show', $listing) }}" class="btn btn-sm btn-info btn-action">
                                            <i class="icon-eye"></i> View
                                        </a>
                                        <a href="{{ route('parking.edit', $listing) }}" class="btn btn-sm btn-primary btn-action">
                                            <i class="icon-edit"></i> Edit
                                        </a>
                                        @if($listing->pending_requests > 0)
                                            <a href="{{ route('parking.requests', $listing) }}" class="btn btn-sm btn-success btn-action">
                                                <i class="icon-file-text"></i> Requests
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if($parkingListings->count() > 5)
                    <div class="text-center mt-3">
                        <a href="{{ route('parking.index') }}" class="btn btn-primary">View All {{ $parkingListings->count() }} Listings</a>
                    </div>
                @endif
            @else
                <div class="empty-state">
                    <i class="icon-home"></i>
                    <h5>No Parking Listings</h5>
                    <p>Get started by creating your first parking listing to start earning.</p>
                    <a href="{{ route('parking.create') }}" class="btn btn-primary btn-lg">
                        <i class="icon-plus mr-2"></i> Create Your First Listing
                    </a>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
