@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>可填報的報表</h4>
                </div>

                <div class="card-body">
                    @if(!auth()->user()->department_id)
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            您尚未被指派至任何部門，無法填報報表。請聯繫管理員設定您的部門。
                        </div>
                    @elseif($reportTypes->count() == 0)
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            目前沒有需要您部門填報的報表。
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>報表名稱</th>
                                        <th>頻率</th>
                                        <th>說明</th>
                                        <th>狀態</th>
                                        <th>操作</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reportTypes as $reportType)
                                        <tr>
                                            <td>
                                                <strong>{{ $reportType->name }}</strong>
                                                @if($reportType->description)
                                                    <br><small class="text-muted">{{ Str::limit($reportType->description, 100) }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="badge bg-primary">{{ $reportType->frequency_text }}</span>
                                            </td>
                                            <td>
                                                @if($reportType->instructions)
                                                    <small>{{ Str::limit($reportType->instructions, 150) }}</small>
                                                @else
                                                    <span class="text-muted">無特殊說明</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($reportType->start_date && $reportType->start_date->isFuture())
                                                    <span class="badge bg-secondary">尚未開始</span>
                                                @elseif($reportType->end_date && $reportType->end_date->isPast())
                                                    <span class="badge bg-danger">已截止</span>
                                                @else
                                                    <span class="badge bg-success">可填報</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if(!($reportType->start_date && $reportType->start_date->isFuture()) && !($reportType->end_date && $reportType->end_date->isPast()))
                                                    <a href="{{ route('reports.create', $reportType) }}" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-upload"></i> 上傳報表
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{ $reportTypes->links() }}
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection