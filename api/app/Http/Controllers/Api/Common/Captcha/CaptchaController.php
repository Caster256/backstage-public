<?php

namespace App\Http\Controllers\Api\Common\Captcha;

use App\Http\Controllers\Controller;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Mews\Captcha\Facades\Captcha;

class CaptchaController extends Controller
{
    use ApiResponseTrait;

    /**
     * 取得 captcha
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCaptcha(): JsonResponse
    {
        $config = 'flat';
        $captchaConfig = config("captcha.$config");
        $expire = $captchaConfig['expire'] ?? 60;

        return $this->okResponse([
            'captcha' => Captcha::create($config, true),
            'expire' => $expire,
        ]);
    }
}
