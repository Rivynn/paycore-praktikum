<?php

namespace App\Http\Requests\Admin\Position;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePositionRequest extends FormRequest
{
    public function rules(): array
    {
        $positionId = $this->route('position')->id;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:positions,name,' . $positionId,
            ],
            'base_salary' => [
                'required',
                'numeric',
                'min:0',
            ],
            'position_allowance' => [
                'required',
                'numeric',
                'min:0',
            ],
            'meal_allowance' => [
                'required',
                'numeric',
                'min:0',
            ],
            ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'Nama Jabatan',
            'base_salary' => 'Gaji Pokok',
            'position_allowance' => 'Tunjangan Jabatan',
            'meal_allowance' => 'Uang Makan',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
