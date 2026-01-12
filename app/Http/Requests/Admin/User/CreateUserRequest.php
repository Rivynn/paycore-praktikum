<?php

namespace App\Http\Requests\Admin\User;

use App\Enums\UserLevel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class CreateUserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'level' => ['required', new Enum(UserLevel::class)]
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
