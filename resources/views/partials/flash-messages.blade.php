{{-- resources/views/partials/flash-messages.blade.php --}}

{{-- SUCCESS (Thành công - Xanh lá) --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" 
         style="border-left: 4px solid #16a34a; background-color: #f0fdf4;" role="alert">
        <div class="d-flex align-items-center gap-2">
            <span class="fs-5">✅</span>
            <div class="text-success-emphasis fw-medium">{{ session('success') }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- ERROR (Thất bại / Lỗi - Đỏ) --}}
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 mb-4" 
         style="border-left: 4px solid #dc2626; background-color: #fef2f2;" role="alert">
        <div class="d-flex align-items-center gap-2">
            <span class="fs-5">❌</span>
            <div class="text-danger-emphasis fw-medium">{{ session('error') }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- WARNING (Cảnh báo - Vàng) --}}
@if (session('warning'))
    <div class="alert alert-warning alert-dismissible fade show shadow-sm border-0 mb-4" 
         style="border-left: 4px solid #d97706; background-color: #fffbeb;" role="alert">
        <div class="d-flex align-items-center gap-2">
            <span class="fs-5">⚠️</span>
            <div class="text-warning-emphasis fw-medium">{{ session('warning') }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- INFO (Thông tin - Xanh dương) --}}
@if (session('info'))
    <div class="alert alert-info alert-dismissible fade show shadow-sm border-0 mb-4" 
         style="border-left: 4px solid #0891b2; background-color: #f0f9ff;" role="alert">
        <div class="d-flex align-items-center gap-2">
            <span class="fs-5">ℹ️</span>
            <div class="text-info-emphasis fw-medium">{{ session('info') }}</div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif