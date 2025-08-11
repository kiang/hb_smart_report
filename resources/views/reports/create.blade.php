@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>上傳報表 - {{ $reportType->name }}</h4>
                </div>

                <div class="card-body">
                    @if($reportType->instructions)
                        <div class="alert alert-info">
                            <h6><i class="fas fa-info-circle"></i> 填報說明</h6>
                            <div>{!! nl2br(e($reportType->instructions)) !!}</div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('reports.store', $reportType) }}" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">報表標題 <span class="text-danger">*</span></label>
                            <input id="title" type="text" class="form-control @error('title') is-invalid @enderror" 
                                   name="title" value="{{ old('title') }}" required 
                                   placeholder="請輸入此次報表的標題">
                            @error('title')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">報表說明</label>
                            <textarea id="description" class="form-control @error('description') is-invalid @enderror" 
                                      name="description" rows="3" 
                                      placeholder="請描述此報表的內容或相關說明（選填）">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="report_date" class="form-label">報表日期 <span class="text-danger">*</span></label>
                            <input id="report_date" type="date" class="form-control @error('report_date') is-invalid @enderror" 
                                   name="report_date" value="{{ old('report_date', date('Y-m-d')) }}" required>
                            <small class="form-text text-muted">此報表所屬的日期</small>
                            @error('report_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="file" class="form-label">上傳檔案 <span class="text-danger">*</span></label>
                            <input id="file" type="file" class="form-control @error('file') is-invalid @enderror" 
                                   name="file" required accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar,.png">
                            <small class="form-text text-muted">
                                支援格式：PDF, Word, Excel, PowerPoint, ZIP, RAR, PNG<br>
                                檔案大小限制：10MB
                            </small>
                            @error('file')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="card mb-3">
                            <div class="card-body bg-light">
                                <h6 class="card-title">報表資訊</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>報表類型：</strong> {{ $reportType->name }}<br>
                                        <strong>頻率：</strong> {{ $reportType->frequency_text }}<br>
                                        <strong>您的部門：</strong> {{ auth()->user()->department->name ?? '未設定' }}
                                    </div>
                                    <div class="col-md-6">
                                        @if($reportType->start_date)
                                            <strong>開始日期：</strong> {{ $reportType->start_date->format('Y-m-d') }}<br>
                                        @endif
                                        @if($reportType->end_date)
                                            <strong>截止日期：</strong> {{ $reportType->end_date->format('Y-m-d') }}<br>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('reports.index') }}" class="btn btn-secondary me-2">取消</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload"></i> 上傳報表
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('file');
    const maxSize = 10 * 1024 * 1024; // 10MB in bytes
    const allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip', 'rar', 'png'];

    fileInput.addEventListener('change', function() {
        const file = this.files[0];
        if (!file) return;

        // Check file size
        if (file.size > maxSize) {
            alert('檔案大小不可超過 10MB');
            this.value = '';
            return;
        }

        // Check file extension
        const fileName = file.name.toLowerCase();
        const fileExtension = fileName.split('.').pop();
        
        if (!allowedExtensions.includes(fileExtension)) {
            alert('不支援的檔案格式。僅支援：PDF, Word (.doc/.docx), Excel (.xls/.xlsx), PowerPoint (.ppt/.pptx), ZIP, RAR, PNG');
            this.value = '';
            return;
        }

        console.log('檔案驗證通過:', file.name);
    });
});
</script>
@endsection