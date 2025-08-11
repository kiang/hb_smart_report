@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>部門詳情</h4>
                    <div>
                        <a href="{{ route('admin.departments.edit', $department) }}" class="btn btn-warning">編輯</a>
                        <a href="{{ route('admin.departments.index') }}" class="btn btn-secondary">返回列表</a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">部門名稱</h6>
                            <p class="fs-5">{{ $department->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">部門代碼</h6>
                            <p class="fs-5">{{ $department->code ?? '無' }}</p>
                        </div>
                    </div>

                    @if($department->description)
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6 class="text-muted">部門描述</h6>
                                <p>{{ $department->description }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="row mt-3">
                        <div class="col-md-6">
                            <h6 class="text-muted">使用者數量</h6>
                            <p class="fs-5">{{ $department->users()->count() }} 人</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">建立時間</h6>
                            <p class="fs-5">{{ $department->created_at->format('Y-m-d H:i:s') }}</p>
                        </div>
                    </div>

                    @if($department->users()->count() > 0)
                        <div class="mt-4">
                            <h6 class="text-muted">部門成員</h6>
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>姓名</th>
                                            <th>電子郵件</th>
                                            <th>角色</th>
                                            <th>加入時間</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($department->users as $user)
                                            <tr>
                                                <td>{{ $user->name }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>
                                                    @foreach($user->roles as $role)
                                                        <span class="badge bg-primary">{{ $role->name }}</span>
                                                    @endforeach
                                                </td>
                                                <td>{{ $user->created_at->format('Y-m-d') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection