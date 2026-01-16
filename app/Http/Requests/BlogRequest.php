<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BlogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'content' => ['required', 'string', 'min:1', 'max:1000'],
        ];
    }
    
    public function messages(): array
    {
        return [
            'content.required' => '投稿内容は必須です。',
            'content.min' => '投稿内容は1文字以上で入力してください。',
            'content.max' => '投稿内容は1,000文字以下で入力してください。',
        ];
    }
}