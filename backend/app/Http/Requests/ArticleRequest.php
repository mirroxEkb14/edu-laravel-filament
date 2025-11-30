<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for creating/editing an article in the user's cabinet.
 */
class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'        => ['required', 'string', 'max:255'],
            'content'      => ['required', 'string'],
            'is_published' => ['nullable', 'boolean'],
            'categories'   => ['array'],
            'categories.*' => ['integer', 'exists:categories,id'],
        ];
    }
}
