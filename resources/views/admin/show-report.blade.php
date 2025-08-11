@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>報表詳情</h4>
                    <div>
                        <a href="{{ route('admin.reports') }}" class="btn btn-secondary">返回列表</a>
                    </div>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">報表類型</h6>
                            <p class="fs-6">{{ $report->reportType->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">報表標題</h6>
                            <p class="fs-6">{{ $report->title }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">上傳者</h6>
                            <p class="fs-6">{{ $report->user->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">部門</h6>
                            <p class="fs-6">{{ $report->department->name }}</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">報表日期</h6>
                            <p class="fs-6">{{ $report->report_date->format('Y年m月d日') }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">審核狀態</h6>
                            <p class="fs-6">
                                @if($report->status == 'pending')
                                    <span class="badge bg-warning">{{ $report->status_text }}</span>
                                @elseif($report->status == 'approved')
                                    <span class="badge bg-success">{{ $report->status_text }}</span>
                                @else
                                    <span class="badge bg-danger">{{ $report->status_text }}</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    @if($report->description)
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6 class="text-muted">報表描述</h6>
                                <p>{{ $report->description }}</p>
                            </div>
                        </div>
                    @endif

                    <div class="row mt-3">
                        <div class="col-12">
                            <h6 class="text-muted">檔案資訊</h6>
                            <div class="border rounded p-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>原始檔名：</strong> {{ $report->original_filename }}
                                    </div>
                                    <div class="col-md-6">
                                        <strong>檔案大小：</strong> {{ $report->file_size_formatted }}
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <strong>檔案類型：</strong> {{ $report->mime_type }}
                                    </div>
                                    <div class="col-md-6">
                                        <strong>上傳時間：</strong> {{ $report->created_at->format('Y-m-d H:i:s') }}
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <a href="{{ $report->download_url }}" class="btn btn-outline-primary">
                                        <i class="fas fa-download"></i> 下載檔案
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if($report->reviewed_at)
                        <div class="row mt-3">
                            <div class="col-12">
                                <h6 class="text-muted">審核資訊</h6>
                                <div class="border rounded p-3">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <strong>審核者：</strong> {{ $report->reviewer->name ?? '未知' }}
                                        </div>
                                        <div class="col-md-6">
                                            <strong>審核時間：</strong> {{ $report->reviewed_at->format('Y-m-d H:i:s') }}
                                        </div>
                                    </div>
                                    @if($report->review_notes)
                                        <div class="mt-2">
                                            <strong>審核備註：</strong>
                                            <p class="mb-0">{{ $report->review_notes }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($report->status == 'pending')
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-center gap-2">
                                    <form action="{{ route('admin.reports.approve', $report) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success" onclick="return confirm('確定要核准此報表嗎？')">核准報表</button>
                                    </form>
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">否決報表</button>
                                </div>
                            </div>
                        </div>

                        <!-- Reject Modal -->
                        <div class="modal fade" id="rejectModal" tabindex="-1">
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
                </div>
            </div>
        </div>
    </div>
</div>
@endsection