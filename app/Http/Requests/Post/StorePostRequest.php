<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'title'       => 'required|string|max:255',
            'content'     => 'required|string|min:5',
            'category_id' => 'required|exists:categories,id',
        ];
    }

    public function messages()
    {
        return [
            'title.required'   => 'عنوان المنشور مطلوب',
            'title.min'   => 'عنوان المنشور لايجب ان يزيد عن 255 حرف',
            'content.min'   => 'محتوى المنشور لايجب ان يقل عن 5 احرف',
            'content.required' => 'محتوى المنشور مطلوب',
            'category_id.exists' => 'القسم غير موجود',
        ];
    }
}
