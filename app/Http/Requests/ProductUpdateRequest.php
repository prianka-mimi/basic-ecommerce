<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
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
            'name'        => 'required|string|max:25|regex:/^[^0-9]/',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status'      => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'name.regex'   => 'The name must not start with a number.',
            'image.image'  => 'Please upload a valid image file.',
            'image.mimes'  => 'Allowed image types: jpeg, png, jpg, gif, svg.',
            'image.max'    => 'The image size must not exceed 2MB.',
        ];
    }
}
