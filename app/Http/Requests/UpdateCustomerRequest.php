<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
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
        $method = $this->method();

        if ($method == 'PUT') {
            return [
                'name' => 'required|string',
                'email' => 'required|email|unique:customers,email,' . $this->customer->id,
                'city' => 'required|string',
                'address' => 'required|string',
                'type' => 'required|in:I,B,i,b',
                'state' => 'required|string',
                'postalCode' => 'required|string',
            ];
        } else {
            return [
                'name' => 'sometimes|string',
                'email' => 'sometimes|email|unique:customers,email,' . $this->customer->id,
                'city' => 'sometimes|string',
                'address' => 'sometimes|string',
                'type' => 'sometimes|in:I,B,i,b',
                'state' => 'sometimes|string',
                'postalCode' => 'sometimes|string',
            ];
        }
    }
}
