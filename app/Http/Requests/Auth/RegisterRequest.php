<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'national_id' => ['required', 'digits:14'],
            'terms_accepted' => ['required', 'accepted'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->has('national_id')) {
                    return;
                }

                $exists = User::withTrashed()
                    ->where('national_id_hash', User::hashNationalId((string) $this->input('national_id')))
                    ->exists();

                if ($exists) {
                    $validator->errors()->add('national_id', 'الرقم القومي مسجل قبل كده');
                }
            },
        ];
    }
}
