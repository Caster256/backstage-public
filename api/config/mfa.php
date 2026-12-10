<?php

return [
    'enabled' => (bool) env('MFA_ENABLED', false),
    'otp' => [
        // otp code length
        'length' => (int) env('MFA_OTP_LENGTH', 6),
        // otp lifetime (unit: minute)
        'expires_in' => (int) env('MFA_OTP_EXPIRES_IN', 5),
    ],
];
