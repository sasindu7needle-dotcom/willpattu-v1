<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveExperienceContentItemRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'meta' => ['required', 'string', 'max:160'],
            'text' => ['required', 'string', 'max:1500'],
            'image' => ['required', 'integer', Rule::in(config('park.content_images'))],
            'category' => ['required', 'string', Rule::in(array_keys(config('park.experience_categories')))],
        ];
    }
}
