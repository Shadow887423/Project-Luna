<?php

namespace App\Http\Controllers;

use App\Services\DatabaseHealthService;
use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    /**
     * Return a safe operational status without exposing infrastructure secrets.
     */
    public function __invoke(DatabaseHealthService $healthService): JsonResponse
    {
        $status = $healthService->check(inspectSchema: false);

        if (! $status['connected']) {
            return response()->json([
                'status' => 'degraded',
                'service' => 'project-luna',
            ], 503);
        }

        return response()->json([
            'status' => 'ok',
            'service' => 'project-luna',
        ], 200);
    }
}
