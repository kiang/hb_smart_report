@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>報表審核</h4>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>編號</th>
                                    <th>報表類型</th>
                                    <th>標題</th>
                                    <th>上傳者</th>
                                    <th>部門</th>
                                    <th>報表日期</th>
                                    <th>狀態</th>
                                    <th>上傳時間</th>
                                    <th>操作</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($reports as $report)
                                    <tr>
                                        <td>{{ $report->id }}</td>
                                        <td>
                                            <a href="{{ route('admin.report-types.dashboard', $report->reportType) }}" class="text-decoration-none">
                                                {{ $report->reportType->name }}
                                            </a>
                                        </td>
                                        <td>{{ $report->title }}</td>
                                        <td>{{ $report->user->name }}</td>
                                        <td>{{ $report->department->name }}</td>
                                        <td>{{ $report->report_date->format('Y-m-d') }}</td>
                                        <td>
                                            @if($report->status == 'pending')
                                                <span class="badge bg-warning">{{ $report->status_text }}</span>
                                            @elseif($report->status == 'approved')
                                                <span class="badge bg-success">{{ $report->status_text }}</span>
                                            @else
                                                <span class="badge bg-danger">{{ $report->status_text }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $report->created_at->format('Y-m-d H:i') }}</td>
                                        <td>
                                            <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-sm btn-info">檢視</a>
                                            @if($report->status == 'pending')
                                                <form action="{{ route('admin.reports.approve', $report) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('確定要核准此報表嗎？')">核准</button>
                                                </form>
                                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $report->id }}">否決</button>
                                            @endif
                                        </td>
                                    </tr>

                                    <!-- Reject Modal -->
                                    @if($report->status == 'pending')
                                        <div class="modal fade" id="rejectModal{{ $report->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form action="{{ route('admin.reports.reject', $report) }}" method="POST">
                                                        @csrf
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">否決報表</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="mb-3">
                                                                <label for="review_notes" class="form-label">否決原因 <span class="text-danger">*</span></label>
                                                                <textarea name="review_notes" class="form-control" rows="4" required placeholder="請說明否決此報表的原因..."></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">取消</button>
                                                            <button type="submit" class="btn btn-danger">確定否決</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">沒有報表資料</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $reports->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection