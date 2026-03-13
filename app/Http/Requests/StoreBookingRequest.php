<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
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
            'unit_id' => 'required|integer|exists:units,id'
        ];
    }

    public function messages()
    {
        return [
            'unit_id.required' => 'Silahkan untuk memilih unit rumah',
            'unit_id.exists' => 'Unit yang dipilih tidak valid atau tidak tersedia'
        ];
    }
}
