@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">{{ __('Admin Dashboard') }}</div>

                <div class="card-body">
                    <h2>Welcome to Admin Dashboard</h2>
                    <p>You have administrator privileges.</p>
                    
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Users Management</h5>
                                    <p class="card-text">Manage system users and their roles.</p>
                                    <a href="{{ route('admin.users') }}" class="btn btn-primary">Manage Users</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">Roles & Permissions</h5>
                                    <p class="card-text">Configure roles and permissions.</p>
                                    <a href="#" class="btn btn-primary">Manage Roles</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">System Settings</h5>
                                    <p class="card-text">Configure system settings.</p>
                                    <a href="#" class="btn btn-primary">Settings</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection