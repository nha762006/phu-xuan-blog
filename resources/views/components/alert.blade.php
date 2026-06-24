{{-- resources/views/components/alert.blade.php --}}
@props([ 
    'type' => 'info', // Gồm: success, danger, warning, info
    'dismissible' => false, 
]) 
  
@php 
    $colorClass = match($type) { 
        'success' => 'alert-success', 
        'danger'  => 'alert-danger', 
        'warning' => 'alert-warning', 
        default   => 'alert-info', 
    }; 
@endphp 
   
<div class="alert {{ $colorClass }} {{ $dismissible ? 'alert-dismissible fade show' : '' }} shadow-sm" role="alert">
    
    {{-- Named slot: $title - Chỉ hiển thị khi phía View có truyền dữ liệu vào thẻ <x-slot name="title"> --}}
    @if (isset($title) && $title->isNotEmpty()) 
        <h4 class="alert-heading fw-bold mb-2">{{ $title }}</h4>
    @endif 
  
    {{-- Default slot: $slot - Chứa toàn bộ nội dung chính nằm giữa 2 thẻ đóng mở component --}}
    <div>
        {{ $slot }} 
    </div>
  
    {{-- Nếu bật tính năng dismissible thì hiển thị nút X để tắt thông báo --}}
    @if ($dismissible) 
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    @endif 
</div>