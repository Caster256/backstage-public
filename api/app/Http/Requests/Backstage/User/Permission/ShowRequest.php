<?php

namespace App\Http\Requests\Backstage\User\Permission;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ShowRequest extends FormRequest
{
    /**
     * 只有超級管理員可以操作超級管理員的帳號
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
        return [];
    }
}
