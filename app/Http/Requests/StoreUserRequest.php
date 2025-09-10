<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
            'first_name'   => 'required|string|max:30|min:3',
            'last_name'    => 'required|string|max:255|min:3',
            'email'        => 'required|email|unique:users,email',
            'phone_number' => [ 'required',
                                'regex:/^01[0125][0-9]{8}$/',
                                'unique:users,phone_number',
                            ],
            'address'      => 'required|string|max:255',
            'country'      => 'required|string|max:100',
            'city'         => 'required|string|max:100',
            'password'     =>  ['required','string','min:8','regex:/^(?=.*[_$@]).{8,}$/'],
            'DOB'          => 'required|date|before:today',
            'role' => 'user'
        ];
    }

     public function messages(): array
    {
        return [
            'first_name.required' => 'Please enter your first name.',
            'first_name.string'   => 'First name must be a valid text.',
            'first_name.max'      => 'First name is too long.',

            'last_name.required' => 'Please enter your last name.',
            'last_name.string'   => 'Last name must be a valid text.',
            'last_name.max'      => 'Last name is too long.',

            'email.required' => 'Please enter your email.',
            'email.email'    => 'Invalid email format.',
            'email.unique'   => 'This email is already taken.',

            'phone_number.required' => 'Please enter your phone number.',
            'phone_number.regex'    => 'Invalid phone number. Must start with 010, 011, 012, or 015 and be 11 digits.',
            'phone_number.unique'   => 'Phone number is already taken.',

            'address.string' => 'Address must be a valid text.',
            'address.max'    => 'Address is too long.',

            'country.string' => 'Country must be a valid text.',
            'country.max'    => 'Country name is too long.',

            'city.string' => 'City must be a valid text.',
            'city.max'    => 'City name is too long.',

            'password.required' => 'Please enter your password.',
            'password.string'   => 'Password must be a valid text.',
            'password.min'      => 'Password must be at least 8 characters.',
            'password.regex'    => 'Password must contain at least one special character: _ $ @.',

            'DOB.required' => 'Please enter your date of birth.',
            'DOB.date'     => 'Date of birth is invalid.',
            'DOB.before'   => 'Date of birth must be before today.',
        ];
    }
}