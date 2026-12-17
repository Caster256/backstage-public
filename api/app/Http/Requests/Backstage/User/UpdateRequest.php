<?php

namespace App\Http\Requests\Backstage\User;

use App\Enums\Common\Gender;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateRequest extends FormRequest
{
    /**
     * 只有超級管理員可以修改超級管理員
     */
    public function authorize(): bool
    {
        return $this->user()->is_super_admin || ! $this->route('user')->is_super_admin;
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
                Rule::unique(User::class, 'account')->ignore($this->route('user')),
            ],
            // 未填寫則不變更密碼
            'password' => [
                'nullable',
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
            // 啟用與終止日期需一起傳入，才能比較先後
            'enable_date' => [
                'present_with:disable_date',
                'nullable',
                'date_format:Y-m-d',
            ],
            'disable_date' => [
                'present_with:enable_date',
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
