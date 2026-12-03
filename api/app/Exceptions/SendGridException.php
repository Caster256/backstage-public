<?php

namespace App\Exceptions;

class SendGridException extends \Exception
{
    private int $statusCode;

    public function __construct(
        string $message,
        int $code,
        int $statusCode
    ) {
        $this->statusCode = $statusCode;

        parent::__construct($message, $code);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}
