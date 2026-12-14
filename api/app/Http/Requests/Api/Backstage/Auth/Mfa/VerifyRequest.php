<?php

namespace App\Http\Requests\Api\Backstage\Auth\Mfa;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'otp' => [
                'string',
                'nullable',
                Rule::requiredIf(config('mfa.enabled')),
            ],
        ];
    }
}
