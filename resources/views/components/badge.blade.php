{{-- resources/views/components/badge.blade.php --}}
@props([ 
    'status' => 'draft', // Mặc định trạng thái là 'draft' nếu không truyền thuộc tính
]) 
  
@php 
    // Khớp trạng thái với các class Bootstrap 5 và nhãn tương ứng
    $config = match($status) { 
        'published' => ['class' => 'bg-success', 'label' => '✅ Đã xuất bản'], 
        'draft'     => ['class' => 'bg-warning text-dark', 'label' => '📝 Bản nháp'], 
        'archived'  => ['class' => 'bg-secondary', 'label' => '📦 Lưu trữ'], 
        default     => ['class' => 'bg-light text-dark', 'label' => '❓ ' . $status], 
    }; 
@endphp 
  
{{-- Hiển thị thẻ span badge --}}
<span class="badge {{ $config['class'] }} rounded-pill">
    {{ $config['label'] }}
</span>