<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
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
    public function rules(): array
    {
        return [
            'company' => 'nullable|string',
            'item_name' => 'nullable|string',
            'original_price' => 'nullable|string',
            'current_price' => 'nullable|string',
            'discount_percentage' => 'nullable|string',
            'return_period' => 'nullable|string',
            'delivery_date' => 'nullable|string',
            'rating' => 'nullable|string',
            'image' => 'nullable'
        ];
    }
}
