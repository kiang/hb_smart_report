@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>報表詳情</h4>
                    <div>
                        <a href="{{ route('reports.download', $report) }}" class="btn btn-outline-primary">
                            <i class="fas fa-download"></i> 下載檔案
                        </a>
                        <a href="{{ route('reports.my-reports') }}" class="btn btn-secondary">返回列表</a>
                    </div>
                </div>

                <div class="card-body">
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
                                <h6 class="text-muted">報表說明</h6>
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
                                        <strong>檔案名稱：</strong> {{ $report->original_filename }}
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
                                            <strong>審核者：</strong> {{ $report->reviewer->name ?? '系統' }}
                                        </div>
                                        <div class="col-md-6">
                                            <strong>審核時間：</strong> {{ $report->reviewed_at->format('Y-m-d H:i:s') }}
                                        </div>
                                    </div>
                                    @if($report->review_notes)
                                        <div class="mt-2">
                                            <strong>審核意見：</strong>
                                            <p class="mb-0">{{ $report->review_notes }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="row mt-3">
                        <div class="col-12">
                            <h6 class="text-muted">上傳者資訊</h6>
                            <div class="border rounded p-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>上傳者：</strong> {{ $report->user->name }}
                                    </div>
                                    <div class="col-md-6">
                                        <strong>部門：</strong> {{ $report->department->name }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection