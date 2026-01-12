<?php

namespace App\Http\Requests\Admin\User;

use App\Enums\UserLevel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateUserRequest extends FormRequest
{
    public function rules(): array
    {
        $userId = $this->route("user")->id;
        return [
            'name'  => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'unique:users,email,' . $userId,
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
            ],
            'level' => ['required', new Enum(UserLevel::class)],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
