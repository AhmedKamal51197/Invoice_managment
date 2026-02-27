<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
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
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'string', 'in:bank_transfer,check,cash,credit_card'],
            'reference_number' => ['required', 'string', 'max:255'],
        ];
    }
    public function messages()
    {
        return [
            'amount.required' => 'Amount is required',
            'amount.numeric' => 'Amount must be a number',
            'amount.min' => 'Amount must be at least 0.01',
            'payment_method.required' => 'Payment method is required',
            'payment_method.string' => 'Payment method must be a string',
            'payment_method.in' => 'Payment method must be bank_transfer, check, cash, or credit_card',
            'reference_number.required' => 'Reference number is required',
            'reference_number.string' => 'Reference number must be a string',
            'reference_number.max' => 'Reference number must be at most 255 characters',
        ];
    }
}