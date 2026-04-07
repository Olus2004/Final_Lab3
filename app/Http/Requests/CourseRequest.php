<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:1',
            'description' => 'nullable|string',
            'status'      => 'required|in:draft,published',
            'image'       => 'nullable|image|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'Vui lòng nhập tên khóa học.',
            'price.required' => 'Vui lòng nhập giá.',
            'price.min'      => 'Giá phải lớn hơn 0.',
            'status.required'=> 'Vui lòng chọn trạng thái.',
            'image.image'    => 'File phải là hình ảnh.',
            'image.max'      => 'Ảnh không được vượt quá 2MB.',
        ];
    }
}
