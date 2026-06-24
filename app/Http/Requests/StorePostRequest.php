<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    /**
     * Xác thực quyền truy cập request.
     * Đổi thành true để cho phép tất cả mọi người gửi form này.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Quy tắc validation dành cho việc tạo mới bài viết.
     */
    public function rules(): array
    {
        return [
            'title'   => ['required', 'string', 'min:5', 'max:255'],
            'content' => ['required', 'string', 'min:10'],
        ];
    }

    /**
     * Thông báo lỗi tùy chỉnh bằng tiếng Việt.
     */
    public function messages(): array
    {
        return [
            'title.required'   => 'Tiêu đề bài viết không được để trống.',
            'title.string'     => 'Tiêu đề bài viết phải là một chuỗi ký tự.',
            'title.min'        => 'Tiêu đề phải có ít nhất :min ký tự.',
            'title.max'        => 'Tiêu đề không được vượt quá :max ký tự.',
            'content.required' => 'Nội dung bài viết không được để trống.',
            'content.string'   => 'Nội dung bài viết phải là một chuỗi ký tự.',
            'content.min'      => 'Nội dung phải có ít nhất :min ký tự.',
        ];
    }

    /**
     * Tên hiển thị thân thiện của các trường (Dùng khi hiển thị lỗi tổng hợp).
     */
    public function attributes(): array
    {
        return [
            'title'   => 'tiêu đề',
            'content' => 'nội dung',
        ];
    }
}