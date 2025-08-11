@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ config('app.name', 'Laravel') }}</div>

                <div class="card-body">
                    <h1 class="h4 mb-3">歡迎使用 {{ config('app.name', 'Laravel') }}</h1>
                    
                    @if (Route::has('login'))
                        <div class="text-center">
                            @auth
                                <a href="{{ url('/home') }}" class="btn btn-primary">儀表板</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary me-2">登入</a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="btn btn-secondary">註冊</a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection