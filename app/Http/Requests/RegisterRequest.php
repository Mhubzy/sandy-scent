<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Override;

class RegisterRequest extends FormRequest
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
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'regex:/^[A-Za-z][A-Za-z0-9_]{2,29}$/', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone_number' => ['required', 'string', 'max:25', 'regex:/^(\+234|234|0)(70|71|72|80|81|90|91)\d{8}$/', 'unique:users' ],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    #[Override]
    protected function prepareForValidation(): void
    {
        $phone = $this->input('phone_number');
        if(!is_string($phone)){
            return;
        }

        //Removes the spaces and dashes
        $phone = preg_replace('/[\s-]+/', "", $phone);

        //A leading 0 becomes +234
        $phone = preg_replace('/^0/', '+234', $phone);

        //A leading 234 becomes +234
        $phone = preg_replace('/^234/', '+234', $phone);

        //Put the cleaned number back into the request
        $this->merge(['phone_number' => $phone]);

    }
}
