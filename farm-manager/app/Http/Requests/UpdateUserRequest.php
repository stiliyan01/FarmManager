<?php

namespace App\Http\Requests;

use App\Enums\Role;
use App\Rules\UniqueEmail;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', new UniqueEmail($this->route('user')->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', Rule::enum(Role::class)],
            'region_id' => ['nullable', 'required_if:role,registrar,inspector', 'exists:regions,id'],
            'password' => ['nullable', Password::defaults()],
        ];
    }
}
