<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BulkStoreInvoiceRequest extends FormRequest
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
            '*.amount' => ['required', 'numeric', 'min:0'],
            '*.customerId' => ['required', 'integer', 'exists:customers,id'],
            '*.status' => ['required', 'string', 'in:B,V,P,b,v,p'],
            '*.billedDate' => ['required', 'date'],
            '*.paidDate' => ['nullable', 'date'],

        ];
    }
}
