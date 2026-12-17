<?php

namespace App\Http\Requests\Backstage\User;

use App\Enums\Common\Gender;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StoreRequest extends FormRequest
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
            'account' => [
                'required',
                'string',
                'email',
                'max:100',
                Rule::unique(User::class, 'account'),
            ],
            'password' => [
                'required',
                'string',
                Password::defaults(),
            ],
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
            'enable_date' => [
                'nullable',
                'date_format:Y-m-d',
            ],
            'disable_date' => [
                'nullable',
                'date_format:Y-m-d',
                Rule::when($this->filled('enable_date'), ['after_or_equal:enable_date']),
            ],
            'is_enabled' => [
                'boolean',
            ],
            // 只有超級管理員可以設定
            'is_super_admin' => [
                Rule::prohibitedIf(! $this->user()->is_super_admin),
                'boolean',
            ],
            'remark' => [
                'nullable',
                'string',
                'max:10000',
            ],
        ];
    }
}
