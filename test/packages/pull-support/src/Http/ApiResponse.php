<?php

namespace Pull\Support\Http;

use Illuminate\Http\JsonResponse;

/**
 * STUB of the real pull/support trait. The real response envelope may differ.
 */
trait ApiResponse
{
    protected function success(mixed $data = null, int $status = 200): JsonResponse
    {
        return response()->json(['success' => true, 'data' => $data], $status);
    }

    protected function error(string $message, int $status = 404): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message], $status);
    }
}
