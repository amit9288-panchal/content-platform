<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'  => 'required|string|max:255',
            'body'   => 'required|string',
            'status' => 'nullable|string|in:draft,published',
        ];
    }
}
