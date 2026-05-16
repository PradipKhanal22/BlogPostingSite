<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
            'button_text' => 'nullable|string|max:100',
            'button_link' => 'nullable|string|max:2048',
            'is_active' => 'nullable|boolean',
            'display_order' => 'required|integer|min:0',
        ];
    }
}
