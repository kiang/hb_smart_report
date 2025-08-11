@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>報表類型管理</h4>
                    <a href="{{ route('admin.report-types.create') }}" class="btn btn-primary">新增報表類型</a>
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
                                    <th>名稱</th>
                                    <th>頻率</th>
                                    <th>目標部門</th>
                                    <th>狀態</th>
                                    <th>建立時間</th>
                                    <th>操作</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reportTypes as $reportType)
                                    <tr>
                                        <td>{{ $reportType->id }}</td>
                                        <td>{{ $reportType->name }}</td>
                                        <td>{{ $reportType->frequency_text }}</td>
                                        <td>
                                            @if($reportType->target_departments)
                                                @foreach($reportType->getTargetDepartmentNames() as $deptName)
                                                    <span class="badge bg-info me-1">{{ $deptName }}</span>
                                                @endforeach
                                            @else
                                                <span class="text-muted">全部部門</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($reportType->is_active)
                                                <span class="badge bg-success">啟用</span>
                                            @else
                                                <span class="badge bg-secondary">停用</span>
                                            @endif
                                        </td>
                                        <td>{{ $reportType->created_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <a href="{{ route('admin.report-types.dashboard', $reportType) }}" class="btn btn-sm btn-info">儀表板</a>
                                            <a href="{{ route('admin.report-types.edit', $reportType) }}" class="btn btn-sm btn-warning">編輯</a>
                                            <form action="{{ route('admin.report-types.delete', $reportType) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('確定要刪除此報表類型嗎？')">刪除</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">沒有報表類型資料</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $reportTypes->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection