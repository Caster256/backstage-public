<?php

namespace App\Enums\Http;

enum ResponseStatus: int
{
    case OK = 200;
    case CREATED = 201;
    case NO_CONTENT = 204;
    case BAD_REQUEST = 400;
    case UNAUTHENTICATED = 401;
    case FORBIDDEN = 403;
    case NOT_FOUND = 404;
    case UNPROCESSABLE_ENTITY = 422;
    case TOO_MANY_ATTEMPTS = 429;
    case UNEXPECTED_ERROR = 500;
    case BAD_GATEWAY_ERROR = 502;

    case PARAMETER_VERIFICATION_FAILED = 1000;
    case FILE_UPLOAD_FAILED = 1002;
    case FAILED_TO_SEND_SMS = 1004;
    case FAILED_TO_SEND_EMAIL = 1005;
    case USER_IS_DISABLED = 1017;
    case USER_IS_NOT_YET_ACTIVE = 1027;
    case USER_IS_EXPIRED = 1028;
    case ROLE_IS_IN_USE = 1029;

    case INVALID_USER = 5005;
    case INVALID_OTP = 5006;

    /**
     * Get the message.
     */
    public function message(): string
    {
        return match ($this) {
            self::OK => 'Success.',
            self::CREATED => 'Created.',
            self::NO_CONTENT => 'No content.',
            self::BAD_REQUEST => 'Bad request.',
            self::UNAUTHENTICATED => 'Unauthenticated.',
            self::FORBIDDEN => 'Forbidden.',
            self::NOT_FOUND => 'Not found.',
            self::UNPROCESSABLE_ENTITY => 'Unprocessable entity.',
            self::TOO_MANY_ATTEMPTS => 'Too many attempts.',
            self::UNEXPECTED_ERROR => 'Unexpected error.',
            self::BAD_GATEWAY_ERROR => 'Bad gateway error.',

            self::PARAMETER_VERIFICATION_FAILED => 'Parameter verification failed.',
            self::FILE_UPLOAD_FAILED => 'File upload failed.',
            self::FAILED_TO_SEND_SMS => 'Failed to send SMS.',
            self::FAILED_TO_SEND_EMAIL => 'Failed to send email.',
            self::USER_IS_DISABLED => 'User is disabled.',
            self::USER_IS_NOT_YET_ACTIVE => 'User is not yet active.',
            self::USER_IS_EXPIRED => 'User has expired.',
            self::ROLE_IS_IN_USE => 'Role is assigned to users.',
            self::INVALID_USER => 'Invalid user account or password.',
            self::INVALID_OTP => 'The OTP is invalid or expired.',
        };
    }
}
