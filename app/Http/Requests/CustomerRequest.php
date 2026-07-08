<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'first_name' => ['required'],
            'last_name' => ['required'],
            'phone' => ['required', 'min:7'],
            'email' => ['required', 'email'],
            'status' => ['required', 'boolean'],

            'shippingAddress.address1' => ['required'],
            'shippingAddress.address2' => ['sometimes', 'nullable', 'string'],
            'shippingAddress.city' => ['required'],
            'shippingAddress.state' => ['sometimes', 'nullable', 'string'],
            'shippingAddress.zipcode' => ['required'],
            'shippingAddress.country_code' => ['sometimes', 'nullable', 'string'],

            'billingAddress.address1' => ['required'],
            'billingAddress.address2' => ['sometimes', 'nullable', 'string'],
            'billingAddress.city' => ['required'],
            'billingAddress.state' => ['sometimes', 'nullable', 'string'],
            'billingAddress.zipcode' => ['required'],
            'billingAddress.country_code' => ['sometimes', 'nullable', 'string'],
        ];
    }
}
