<?php

namespace App\Traits\Http;

use App\Enums\Http\ResponseStatus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

trait ApiResponseTrait
{
    /**
     * Return generic json response
     *
     * @param mixed $status
     * @param string $message
     * @param mixed $result
     * @param int $statusCode
     * @param array $headers
     * @param int $options
     * @return \Illuminate\Http\JsonResponse
     */
    protected function apiResponse(mixed $status, string $message, mixed $result = null, int $statusCode = 200, array $headers = [], int $options = 0) : JsonResponse
    {
        $data = [
            'status' => $status,
            'message' => $message,
        ];

        if (! is_null($result)) {
            $data['result'] = $result;
        }

        return response()->json(
            $data,
            $statusCode,
            $headers,
            $options
        );
    }

    /**
     * Return ok json response
     *
     * @param mixed $result
     * @param array $headers
     * @param int $options
     * @return \Illuminate\Http\JsonResponse
     */
    protected function okResponse(mixed $result = null, array $headers = [], int $options = 0) : JsonResponse
    {
        return $this->apiResponse(
            ResponseStatus::OK,
            ResponseStatus::OK->message(),
            $result,
            Response::HTTP_OK,
            $headers,
            $options
        );
    }

    /**
     * Return created json response
     *
     * @param mixed $result
     * @param array $headers
     * @param int $options
     * @return \Illuminate\Http\JsonResponse
     */
    protected function createdResponse(mixed $result = null, array $headers = [], int $options = 0) : JsonResponse
    {
        return $this->apiResponse(
            ResponseStatus::CREATED,
            ResponseStatus::CREATED->message(),
            $result,
            Response::HTTP_CREATED,
            $headers,
            $options
        );
    }

    /**
     * Return no content json response
     *
     * @param array $headers
     * @param int $options
     * @return \Illuminate\Http\JsonResponse
     */
    protected function noContentResponse(array $headers = [], int $options = 0) : JsonResponse
    {
        return response()->json(
            null,
            Response::HTTP_NO_CONTENT,
            $headers,
            $options
        );
    }

    /**
     * Return bad request json response
     *
     * @param mixed $result
     * @param array $headers
     * @param int $options
     * @return \Illuminate\Http\JsonResponse
     */
    protected function badRequestResponse(mixed $result = null, array $headers = [], int $options = 0) : JsonResponse
    {
        return $this->apiResponse(
            ResponseStatus::BAD_REQUEST,
            ResponseStatus::BAD_REQUEST->message(),
            $result,
            Response::HTTP_BAD_REQUEST,
            $headers,
            $options
        );
    }

    /**
     * Return unauthenticated json response
     *
     * @param mixed $result
     * @param array $headers
     * @param int $options
     * @return \Illuminate\Http\JsonResponse
     */
    protected function unauthenticatedResponse(mixed $result = null, array $headers = [], int $options = 0) : JsonResponse
    {
        return $this->apiResponse(
            ResponseStatus::UNAUTHENTICATED,
            ResponseStatus::UNAUTHENTICATED->message(),
            $result,
            Response::HTTP_UNAUTHORIZED,
            $headers,
            $options
        );
    }

    /**
     * Return forbidden json response
     *
     * @param mixed $result
     * @param array $headers
     * @param int $options
     * @return \Illuminate\Http\JsonResponse
     */
    protected function forbiddenResponse(mixed $result = null, array $headers = [], int $options = 0) : JsonResponse
    {
        return $this->apiResponse(
            ResponseStatus::FORBIDDEN,
            ResponseStatus::FORBIDDEN->message(),
            $result,
            Response::HTTP_FORBIDDEN,
            $headers,
            $options
        );
    }

    /**
     * Return not found json response
     *
     * @param mixed $result
     * @param array $headers
     * @param int $options
     * @return \Illuminate\Http\JsonResponse
     */
    protected function notFoundResponse(mixed $result = null, array $headers = [], int $options = 0) : JsonResponse
    {
        return $this->apiResponse(
            ResponseStatus::NOT_FOUND,
            ResponseStatus::NOT_FOUND->message(),
            $result,
            Response::HTTP_NOT_FOUND,
            $headers,
            $options
        );
    }

    /**
     * Return too many attempts json response
     *
     * @param array $headers
     * @param int $options
     * @return \Illuminate\Http\JsonResponse
     */
    protected function tooManyAttemptsResponse(array $headers = [], int $options = 0) : JsonResponse
    {
        return response()->json(
            null,
            Response::HTTP_TOO_MANY_REQUESTS,
            $headers,
            $options
        );
    }

    /**
     * Return unexpected error json response
     *
     * @param mixed $result
     * @param array $headers
     * @param int $options
     * @return \Illuminate\Http\JsonResponse
     */
    protected function unexpectedErrorResponse(mixed $result = null, array $headers = [], int $options = 0) : JsonResponse
    {
        return $this->apiResponse(
            ResponseStatus::UNEXPECTED_ERROR,
            ResponseStatus::UNEXPECTED_ERROR->message(),
            $result,
            Response::HTTP_INTERNAL_SERVER_ERROR,
            $headers,
            $options
        );
    }

    /**
     * Return bas gateway error json response
     *
     * @param mixed $result
     * @param array $headers
     * @param int $options
     * @return \Illuminate\Http\JsonResponse
     */
    protected function badGatewayResponse(mixed $result = null, array $headers = [], int $options = 0) : JsonResponse
    {
        return $this->apiResponse(
            ResponseStatus::BAD_GATEWAY_ERROR,
            ResponseStatus::BAD_GATEWAY_ERROR->message(),
            $result,
            Response::HTTP_BAD_GATEWAY,
            $headers,
            $options
        );
    }
}
