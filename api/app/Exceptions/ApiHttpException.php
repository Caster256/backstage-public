<?php

namespace App\Exceptions;

use App\Enums\Http\ResponseStatus;
use Symfony\Component\HttpKernel\Exception\HttpException;

class ApiHttpException extends HttpException
{
    private int $status;
    private mixed $result;

    public function __construct(
        int|ResponseStatus $status,
        int $statusCode,
        string $message = '',
        mixed $result = null,
        \Throwable $previous = null,
        array $headers = [],
        int $code = 0
    ) {
        if ($status instanceof ResponseStatus) {
            $message = $message ?: $status->message();
            $status = $status->value;
        }

        $this->status = $status;
        $this->result = $result;

        parent::__construct($statusCode, $message, $previous, $headers, $code);
    }

    public function getStatus(): int
    {
        return $this->status;
    }

    public function getResult(): mixed
    {
        return $this->result;
    }

    public function setResult(mixed $result): self
    {
        $this->result = $result;

        return $this;
    }

    public function hasResult(): bool
    {
        return !is_null($this->result);
    }
}
