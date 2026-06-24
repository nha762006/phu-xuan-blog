<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    /**
     * Cho phép thực hiện request cập nhật.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Quy tắc validation dành cho việc cập nhật bài viết.
     */
    public function rules(): array
    {
        // Lấy dữ liệu Post hiện tại thông qua Route Model Binding
        $post = $this->route('post');

        return [
            'title'   => ['required', 'string', 'min:5', 'max:255'],
            'content' => ['required', 'string', 'min:10'],
            
            // Ví dụ cấu hình unique an toàn cho slug nếu có dùng về sau:
            // 'slug' => ['required', Rule::unique('posts', 'slug')->ignore($post->id)],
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
     * Tên hiển thị thân thiện của các trường.
     */
    public function attributes(): array
    {
        return [
            'title'   => 'tiêu đề',
            'content' => 'nội dung',
        ];
    }
}