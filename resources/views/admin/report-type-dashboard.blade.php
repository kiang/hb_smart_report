@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>{{ $reportType->name }} - 部門上傳狀態</h4>
                    <div>
                        <a href="{{ route('admin.report-types.edit', $reportType) }}" class="btn btn-warning btn-sm">編輯報表類型</a>
                        <a href="{{ route('admin.report-types') }}" class="btn btn-secondary btn-sm">返回列表</a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Report Type Info -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="border rounded p-3 bg-light">
                                <div class="row">
                                    <div class="col-md-3">
                                        <strong>報表類型：</strong> {{ $reportType->name }}
                                    </div>
                                    <div class="col-md-2">
                                        <strong>頻率：</strong> {{ $reportType->frequency_text }}
                                    </div>
                                    <div class="col-md-2">
                                        <strong>狀態：</strong> 
                                        @if($reportType->is_active)
                                            <span class="badge bg-success">啟用</span>
                                        @else
                                            <span class="badge bg-secondary">停用</span>
                                        @endif
                                    </div>
                                    <div class="col-md-2">
                                        <strong>目標部門：</strong> {{ $departments->count() }}
                                    </div>
                                    <div class="col-md-3">
                                        <strong>總提交數：</strong> {{ $departments->sum('total_submissions') }}
                                    </div>
                                </div>
                                @if($reportType->description)
                                    <div class="row mt-2">
                                        <div class="col-md-12">
                                            <strong>說明：</strong> {{ $reportType->description }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Summary Statistics -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5 class="card-title text-primary">{{ $departments->count() }}</h5>
                                            <p class="card-text">可上傳部門</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5 class="card-title text-success">{{ $departments->where('has_submitted', true)->count() }}</h5>
                                            <p class="card-text">已上傳部門</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5 class="card-title text-warning">{{ $departments->sum('pending_count') }}</h5>
                                            <p class="card-text">待審核</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card text-center">
                                        <div class="card-body">
                                            <h5 class="card-title text-info">{{ $departments->sum('approved_count') }}</h5>
                                            <p class="card-text">已通過</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Department Status Table -->
                    @if($departments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>部門名稱</th>
                                        <th>使用者數</th>
                                        <th>上傳狀態</th>
                                        <th>提交次數</th>
                                        <th>最新上傳</th>
                                        <th>待審核</th>
                                        <th>已通過</th>
                                        <th>已否決</th>
                                        <th>操作</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($departments->sortBy('name') as $dept)
                                        <tr class="{{ $dept->has_submitted ? '' : 'table-light' }}">
                                            <td>
                                                <strong>{{ $dept->name }}</strong>
                                                @if(!$dept->has_submitted)
                                                    <br><small class="text-muted">尚未上傳</small>
                                                @endif
                                            </td>
                                            <td>{{ $dept->users_count }}</td>
                                            <td>
                                                @if($dept->has_submitted)
                                                    @if($dept->approved_count > 0)
                                                        <span class="badge bg-success">已完成</span>
                                                    @elseif($dept->pending_count > 0)
                                                        <span class="badge bg-warning">待審核</span>
                                                    @elseif($dept->rejected_count > 0)
                                                        <span class="badge bg-danger">被否決</span>
                                                    @endif
                                                @else
                                                    <span class="badge bg-secondary">未上傳</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($dept->total_submissions > 0)
                                                    <span class="badge bg-primary">{{ $dept->total_submissions }}</span>
                                                @else
                                                    <span class="text-muted">0</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($dept->latest_report)
                                                    {{ $dept->latest_report->created_at->format('Y-m-d H:i') }}
                                                    <br><small class="text-muted">{{ $dept->latest_report->title }}</small>
                                                @else
                                                    <span class="text-muted">無</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($dept->pending_count > 0)
                                                    <span class="badge bg-warning">{{ $dept->pending_count }}</span>
                                                @else
                                                    <span class="text-muted">0</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($dept->approved_count > 0)
                                                    <span class="badge bg-success">{{ $dept->approved_count }}</span>
                                                @else
                                                    <span class="text-muted">0</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($dept->rejected_count > 0)
                                                    <span class="badge bg-danger">{{ $dept->rejected_count }}</span>
                                                @else
                                                    <span class="text-muted">0</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($dept->latest_report)
                                                    <a href="{{ route('admin.reports.show', $dept->latest_report) }}" class="btn btn-sm btn-info">
                                                        <i class="fas fa-eye"></i> 檢視
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            此報表類型未指定任何目標部門。
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection