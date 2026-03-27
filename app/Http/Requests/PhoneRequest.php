<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PhoneRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // authorize() → true (si no, no deja pasar nada)
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'phone_brand' => 'required|string|max:100',
            'phone_model' => 'required|string|max:100',
            'phone_price' => 'required|numeric|min:0',
            'phone_display_size' => 'required|integer|min:1',
            'phone_is_smartphone' => 'required|boolean'
        ];
    }
}