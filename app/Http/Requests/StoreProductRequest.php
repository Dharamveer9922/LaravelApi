<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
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
            'company' => 'required|string',
            'item_name' => 'required|string',
            'original_price' => 'required|string',
            'current_price' => 'required|string',
            'discount_percentage' => 'required|string',
            'return_period' => 'required|string',
            'delivery_date' => 'required|string',
            'rating' => 'required|string',
            'image' => 'nullable|image|max:2048',
        ];
    }
}
