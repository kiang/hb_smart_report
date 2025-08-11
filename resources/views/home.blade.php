@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Dashboard') }}</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <h3>Welcome, {{ Auth::user()->name }}!</h3>
                    
                    <div class="mt-4">
                        <h5>Your Roles:</h5>
                        @foreach(Auth::user()->roles as $role)
                            <span class="badge bg-primary">{{ $role->display_name }}</span>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        <h5>Available Actions:</h5>
                        <div class="list-group">
                            @if(Auth::user()->hasRole('admin'))
                                <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action">
                                    Admin Dashboard
                                </a>
                            @endif
                            
                            @if(Auth::user()->hasRole(['admin', 'manager']))
                                <a href="{{ route('manager.dashboard') }}" class="list-group-item list-group-item-action">
                                    Manager Dashboard
                                </a>
                            @endif
                            
                            @if(Auth::user()->hasPermission('users.read'))
                                <a href="/users" class="list-group-item list-group-item-action">
                                    View Users List
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
