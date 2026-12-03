<?php

namespace App\Exceptions;

use App\Enums\Http\ResponseStatus;
use App\Traits\Http\ApiResponseTrait;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use League\Flysystem\UnableToWriteFile;
use SendGrid\Mail\TypeException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;
use Twilio\Exceptions\TwilioException;

class Handler extends ExceptionHandler
{
    use ApiResponseTrait;

    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        SendGridException::class,
        TwilioException::class,
        TypeException::class,
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            if (app()->bound('sentry')) {
                app('sentry')->captureException($e);
            }
        });
    }

    /**
     * {@inheritDoc}
     */
    public function report(Throwable $e)
    {
        if (
            $e instanceof \League\OAuth2\Server\Exception\OAuthServerException
            || $e instanceof \Laravel\Passport\Exceptions\OAuthServerException
        ) {
            $dontReportExceptionCodes = [
                6, // invalid user credentials
                8, // invalid refresh token
                9, // access denied
            ];

            if (in_array($e->getCode(), $dontReportExceptionCodes)) {
                return;
            }
        }

        parent::report($e);
    }

    /**
     * {@inheritDoc}
     */
    public function render($request, Throwable $e)
    {
        if ($this->shouldReturnJson($request, $e)) {
            return match (true) {
                $e instanceof AuthenticationException => $this->unauthenticatedResponse(),
                default => parent::render($request, $e),
            };
        }

        return parent::render($request, $e);
    }

    /**
     * {@inheritDoc}
     */
    protected function invalidJson($request, ValidationException $exception)
    {
        return $this->apiResponse(
            ResponseStatus::PARAMETER_VERIFICATION_FAILED,
            ResponseStatus::PARAMETER_VERIFICATION_FAILED->message(),
            $exception->errors(),
            $exception->status
        );
    }

    /**
     * {@inheritDoc}
     */
    protected function prepareJsonResponse($request, Throwable $e)
    {
        return match (true) {
            $e instanceof ApiHttpException => $this->apiResponse(
                $e->getStatus(),
                $e->getMessage(),
                $e->hasResult() ? $e->getResult() : $this->convertExceptionToArray($e),
                $e->getStatusCode(),
                $e->getHeaders(),
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
            ),
            $this->isHttpException($e) => $this->apiResponse(
                $e->getStatusCode(),
                ResponseStatus::tryFrom($e->getStatusCode())?->message() ?? $e->getMessage(),
                $this->convertExceptionToArray($e),
                $e->getStatusCode(),
                $e->getHeaders(),
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
            ),
            $e instanceof TwilioException => $this->apiResponse(
                ResponseStatus::FAILED_TO_SEND_SMS,
                ResponseStatus::FAILED_TO_SEND_SMS->message(),
                $this->convertExceptionToArray($e),
                Response::HTTP_INTERNAL_SERVER_ERROR,
                [],
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
            ),
            $e instanceof SendGridException => $this->apiResponse(
                ResponseStatus::FAILED_TO_SEND_EMAIL,
                ResponseStatus::FAILED_TO_SEND_EMAIL->message(),
                $this->convertExceptionToArray($e),
                Response::HTTP_INTERNAL_SERVER_ERROR,
                [],
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
            ),
            $e instanceof UnableToWriteFile => $this->apiResponse(
                ResponseStatus::FILE_UPLOAD_FAILED,
                ResponseStatus::FILE_UPLOAD_FAILED->message(),
                $this->convertExceptionToArray($e),
                Response::HTTP_INTERNAL_SERVER_ERROR,
                [],
                JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES
            ),
            default => $this->unexpectedErrorResponse($this->convertExceptionToArray($e)),
        };
    }

    /**
     * {@inheritDoc}
     */
    protected function convertExceptionToArray(Throwable $e)
    {
        return config('app.debug')
            ? [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => collect($e->getTrace())->map(fn ($trace) => Arr::except($trace, ['args']))->all(),
            ]
            : null;
    }
}
