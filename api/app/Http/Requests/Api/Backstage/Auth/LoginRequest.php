<?php

namespace App\Http\Requests\Api\Backstage\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class LoginRequest extends FormRequest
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
        if (config('captcha.disable')) {
            $captchaRule = [];
        } else {
            $captchaKey = $this->input('captcha.key');
            $captchaRule = [
                'captcha.code' => [
                    'required',
                    'string',
                    "captcha_api:$captchaKey,flat",
                ],
            ];
        }

        return [
            'account' => [
                'required',
                'string',
                'max:100',
            ],
            'password' => [
                'required',
                Password::defaults(),
            ],
            ...$captchaRule,
        ];
    }
}
