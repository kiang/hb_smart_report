@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>我的報表</h4>
                    <a href="{{ route('reports.index') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> 上傳新報表
                    </a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($reports->count() == 0)
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            您尚未上傳任何報表。
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>報表類型</th>
                                        <th>標題</th>
                                        <th>報表日期</th>
                                        <th>上傳時間</th>
                                        <th>狀態</th>
                                        <th>操作</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reports as $report)
                                        <tr>
                                            <td>{{ $report->reportType->name }}</td>
                                            <td>
                                                <strong>{{ $report->title }}</strong>
                                                @if($report->description)
                                                    <br><small class="text-muted">{{ Str::limit($report->description, 50) }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $report->report_date->format('Y-m-d') }}</td>
                                            <td>{{ $report->created_at->format('Y-m-d H:i') }}</td>
                                            <td>
                                                @if($report->status == 'pending')
                                                    <span class="badge bg-warning">{{ $report->status_text }}</span>
                                                @elseif($report->status == 'approved')
                                                    <span class="badge bg-success">{{ $report->status_text }}</span>
                                                @else
                                                    <span class="badge bg-danger">{{ $report->status_text }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('reports.show', $report) }}" class="btn btn-sm btn-info">檢視</a>
                                                <a href="{{ route('reports.download', $report) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-download"></i> 下載
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{ $reports->links() }}
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection