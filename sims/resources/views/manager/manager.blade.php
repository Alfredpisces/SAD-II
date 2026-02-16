@extends('layouts.app')

@section('title', 'Dashboard - CaféEase')

@section('content')
    <!-- Header -->
    <div class="dashboard-header" style="border-left: 8px solid #FF9800;">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1>
                    @if (auth()->user()->isAdmin())
                        <i class="fas fa-cog me-2"></i>Admin Dashboard
                    @else
                        <i class="fas fa-chart-line me-2"></i>Manager Dashboard
                    @endif
                </h1>
                <p class="mb-0">
                    @if (auth()->user()->isAdmin())
                        Welcome, {{ auth()->user()->name }}! Manage the system and café operations
                    @else
                        Welcome, {{ auth()->user()->name }}! Monitor operations and analytics
                    @endif
                </p>
            </div>
            <div class="col-md-4 text-md-end">
                <p class="mb-0"><strong>{{ now()->format('l, F d, Y') }}</strong></p>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-box">
                <div class="stat-number">₱125,480</div>
                <div class="stat-label">Total Revenue (This Week)</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <div class="stat-number">2,847</div>
                <div class="stat-label">Total Orders (This Week)</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <div class="stat-number">12</div>
                <div class="stat-label">Staff Present Today</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box">
                <div class="stat-number">94.5%</div>
                <div class="stat-label">Customer Satisfaction</div>
            </div>
        </div>
    </div>

    <!-- Admin Only: User Management -->
    @if (auth()->user()->isAdmin())
        <div class="row mb-4">
            <div class="col-lg-12">
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title mb-0"><i class="fas fa-users-cog me-2"></i>User Management</h5>
                        <a href="{{ route('admin.users.create') }}" class="btn btn-sm btn-cafeease">
                            <i class="fas fa-user-plus"></i> Add User
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Maria Santos</td>
                                    <td>maria@cafeease.com</td>
                                    <td><span class="badge bg-success">Barista</span></td>
                                    <td>Jan 10, 2026</td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                                        <a href="#" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Juan Dela Cruz</td>
                                    <td>juan@cafeease.com</td>
                                    <td><span class="badge bg-info">Cashier</span></td>
                                    <td>Jan 10, 2026</td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                                        <a href="#" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-cafeease btn-sm w-100 mt-2">
                        View All Users
                    </a>
                </div>
            </div>
        </div>
    @endif

    <p class="text-center text-muted mt-5">
        <i class="fas fa-info-circle me-2"></i>Dashboard content loading...
    </p>
@endsection
