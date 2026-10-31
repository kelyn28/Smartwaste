<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    /**
     * Determine if the request includes a given relation (e.g. ?include=products or ?include=author).
     */
    public function include(string $relation): bool
    {
        $include = request()->query('include');

        if (!$include) {
            return false;
        }

        $includes = explode(',', $include);

        return in_array($relation, $includes);
    }

    protected function ok(string $message, mixed $data = null): JsonResponse
    {
        return $this->success($message, $data, 200);
    }

    protected function success(string $message, mixed $data = null, int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'data'    => $data,
            'message' => $message,
            'status'  => $statusCode,
        ], $statusCode);
    }

    protected function error(string $message, int $statusCode): JsonResponse
    {
        return response()->json([
            'message' => $message,
            'status'  => $statusCode,
        ], $statusCode);
    }

    /**
     * 403 Forbidden: the user is logged in but is not allowed to do this.
     */
    protected function notAuthorized(string $message): JsonResponse
    {
        return $this->error($message, 403);
    }
}