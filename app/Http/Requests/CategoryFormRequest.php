<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isRequired = request()->isMethod("POST") ? "required|" : "";

        return [
            'name' => $isRequired . 'string',
            'slug' => 'nullable|string',
            'description' => 'nullable|string',
            'imageUrl' => $isRequired . 'image|mimes:webp,jpeg,png,jpg,gif|max:2048',
            'isMega' => 'nullable|boolean'
        ];
    }

    public function prepareForValidation()
    {
        $this->merge([
            'slug' => \Illuminate\Support\Str::slug($this->input('name')),
            'isMega' => $this->boolean('isMega'),
        ]);
    }
}