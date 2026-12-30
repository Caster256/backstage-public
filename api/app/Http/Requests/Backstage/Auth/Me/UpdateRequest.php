<?php

namespace App\Http\Requests\Backstage\Auth\Me;

use App\Enums\Common\Gender;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateRequest extends FormRequest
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
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'gender' => [
                'nullable',
                Rule::enum(Gender::class),
            ],
            'birth' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],
            // 變更密碼時才需要，是否正確由 controller 檢查，以便限制嘗試次數
            'current_password' => [
                'required_with:password',
                'nullable',
                'string',
            ],
            // 未填寫則不變更密碼
            'password' => [
                'nullable',
                'string',
                Password::defaults(),
                'different:current_password',
            ],
        ];
    }
}
