<?php

namespace App\Http\Controllers;

use App\Consts\HttpCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

abstract class Controller
{
    /**
     * Resolve a safe page size shared by paginated endpoints
     *
     * @param Request $request The request data
     */
    protected function perPage(Request $request): int
    {
        return min(max($request->integer('per_page', 10), 1), 100);
    }

    /**
     * Resolve a safe ordering column from the request
     *
     * @param Request $request The request data
     * @param array<string> $columns The columns allowed for ordering
     * @param string $defaultColumn The default ordering column
     */
    protected function orderColumn(Request $request, array $columns, string $defaultColumn): string
    {
        $column = $request->query('order_by');

        return in_array($column, $columns, true) ? $column : $defaultColumn;
    }

    /**
     * Resolve a safe ordering direction from the request
     *
     * @param Request $request The request data
     */
    protected function orderDirection(Request $request): string
    {
        $direction = strtolower($request->query('order_direction', 'asc'));

        return in_array($direction, ['asc', 'desc'], true) ? $direction : 'asc';
    }

    /**
     * @param array $errors The error messages
     */
    protected function error(array $errors): JsonResponse
    {
        return response()->json(['errors' => $errors], HttpCode::UnprocessableEntity->value);
    }

    /**
     * @param string $message The error message
     */
    protected function generalError(string $message): JsonResponse
    {
        return $this->error(['general' => $message]);
    }

    /**
     * @param string $route The route name
     * @param mixed $parameters The route parameters
     * @param HttpCode $status The status code
     */
    protected function redirect(
        string $route,
        mixed $parameters = [],
        HttpCode $status = HttpCode::OK
    ): JsonResponse {
        return response()->json(['redirect' => route($route, $parameters)], $status->value);
    }
}
