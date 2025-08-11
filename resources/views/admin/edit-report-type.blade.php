@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>編輯報表類型</h4>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('admin.report-types.update', $reportType) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">報表名稱 <span class="text-danger">*</span></label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                                   name="name" value="{{ old('name', $reportType->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">報表描述</label>
                            <textarea id="description" class="form-control @error('description') is-invalid @enderror" 
                                      name="description" rows="3">{{ old('description', $reportType->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="frequency" class="form-label">收集頻率 <span class="text-danger">*</span></label>
                            <select id="frequency" name="frequency" class="form-control @error('frequency') is-invalid @enderror" required>
                                <option value="">請選擇頻率</option>
                                <option value="yearly" {{ old('frequency', $reportType->frequency) == 'yearly' ? 'selected' : '' }}>年報</option>
                                <option value="half_yearly" {{ old('frequency', $reportType->frequency) == 'half_yearly' ? 'selected' : '' }}>半年報</option>
                                <option value="seasonal" {{ old('frequency', $reportType->frequency) == 'seasonal' ? 'selected' : '' }}>季報</option>
                                <option value="bi_monthly" {{ old('frequency', $reportType->frequency) == 'bi_monthly' ? 'selected' : '' }}>雙月報</option>
                                <option value="monthly" {{ old('frequency', $reportType->frequency) == 'monthly' ? 'selected' : '' }}>月報</option>
                                <option value="weekly" {{ old('frequency', $reportType->frequency) == 'weekly' ? 'selected' : '' }}>週報</option>
                                <option value="irregular" {{ old('frequency', $reportType->frequency) == 'irregular' ? 'selected' : '' }}>不定期</option>
                            </select>
                            @error('frequency')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">目標部門</label>
                            <small class="form-text text-muted">留空表示所有部門都需填報</small>
                            <div class="mb-2">
                                <button type="button" class="btn btn-sm btn-outline-primary" id="selectAllDepts">全選</button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="deselectAllDepts">全不選</button>
                            </div>
                            <div class="row mt-2">
                                @foreach($departments as $department)
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input dept-checkbox" type="checkbox" name="target_departments[]" 
                                                   value="{{ $department->id }}" id="dept_{{ $department->id }}"
                                                   {{ in_array($department->id, old('target_departments', $reportType->target_departments ?? [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="dept_{{ $department->id }}">
                                                {{ $department->name }}
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('target_departments')
                                <div class="text-danger">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">開始日期</label>
                                    <input id="start_date" type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                           name="start_date" value="{{ old('start_date', $reportType->start_date?->format('Y-m-d')) }}">
                                    @error('start_date')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">結束日期</label>
                                    <input id="end_date" type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                           name="end_date" value="{{ old('end_date', $reportType->end_date?->format('Y-m-d')) }}">
                                    @error('end_date')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="instructions" class="form-label">填報說明</label>
                            <textarea id="instructions" class="form-control @error('instructions') is-invalid @enderror" 
                                      name="instructions" rows="4">{{ old('instructions', $reportType->instructions) }}</textarea>
                            @error('instructions')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" 
                                       {{ old('is_active', $reportType->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    啟用此報表類型
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('admin.report-types') }}" class="btn btn-secondary me-2">取消</a>
                            <button type="submit" class="btn btn-primary">更新</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllBtn = document.getElementById('selectAllDepts');
    const deselectAllBtn = document.getElementById('deselectAllDepts');
    const checkboxes = document.querySelectorAll('.dept-checkbox');

    selectAllBtn.addEventListener('click', function() {
        checkboxes.forEach(checkbox => checkbox.checked = true);
    });

    deselectAllBtn.addEventListener('click', function() {
        checkboxes.forEach(checkbox => checkbox.checked = false);
    });
});
</script>
@endsection