@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>部門管理</h4>
                    <a href="{{ route('admin.departments.create') }}" class="btn btn-primary">新增部門</a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>編號</th>
                                    <th>部門名稱</th>
                                    <th>部門代碼</th>
                                    <th>使用者數量</th>
                                    <th>建立時間</th>
                                    <th>操作</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($departments as $department)
                                    <tr>
                                        <td>{{ $department->id }}</td>
                                        <td>{{ $department->name }}</td>
                                        <td>{{ $department->code ?? '無' }}</td>
                                        <td>{{ $department->users_count }}</td>
                                        <td>{{ $department->created_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <a href="{{ route('admin.departments.show', $department) }}" class="btn btn-sm btn-info">檢視</a>
                                            <a href="{{ route('admin.departments.edit', $department) }}" class="btn btn-sm btn-warning">編輯</a>
                                            <form action="{{ route('admin.departments.destroy', $department) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('確定要刪除此部門嗎？')">刪除</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">沒有部門資料</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $departments->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection