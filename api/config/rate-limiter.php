<?php

return [
    /**
     * 速率限制
     *
     * 限制在指定時間範圍內，可嘗試的次數
     *
     * max_attempts: 最大嘗試次數
     * interval: 時間範圍 (unit: minute)
     */

    // 後台
    'backstage' => [
        // 登入
        'login' => [
            'max_attempts' => (int) env('RATE_LIMITER_BACKSTAGE_LOGIN_MAX_ATTEMPTS', 3),
            'interval' => (int) env('RATE_LIMITER_BACKSTAGE_LOGIN_INTERVAL', 10),
        ],

        // 變更自己的密碼
        'update_password' => [
            'max_attempts' => (int) env('RATE_LIMITER_BACKSTAGE_UPDATE_PASSWORD_MAX_ATTEMPTS', 3),
            'interval' => (int) env('RATE_LIMITER_BACKSTAGE_UPDATE_PASSWORD_INTERVAL', 10),
        ],

        // 忘記密碼
        'forgot_password' => [
            'max_attempts' => (int) env('RATE_LIMITER_BACKSTAGE_FORGOT_PASSWORD_MAX_ATTEMPTS', 6),
            'interval' => (int) env('RATE_LIMITER_BACKSTAGE_FORGOT_PASSWORD_INTERVAL', 1),
        ],

        // 發送 email 驗證
        'send_email_verification' => [
            'max_attempts' => (int) env('RATE_LIMITER_BACKSTAGE_SEND_EMAIL_VERIFICATION_MAX_ATTEMPTS', 6),
            'interval' => (int) env('RATE_LIMITER_BACKSTAGE_SEND_EMAIL_VERIFICATION_INTERVAL', 1),
        ],

        // 發送手機驗證
        'send_cell_phone_verification' => [
            'max_attempts' => (int) env('RATE_LIMITER_BACKSTAGE_SEND_CELL_PHONE_VERIFICATION_MAX_ATTEMPTS', 6),
            'interval' => (int) env('RATE_LIMITER_BACKSTAGE_SEND_CELL_PHONE_VERIFICATION_INTERVAL', 1),
        ],

        // mfa
    ],
];
