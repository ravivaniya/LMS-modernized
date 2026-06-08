<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

/**
 * @OA\Tag(name="Health", description="Service health check")
 */
class HealthController extends Controller
{
    /**
     * @OA\Get(
     *     path="/health",
     *     tags={"Health"},
     *     summary="Check API health",
     *     description="Returns the operational status of the API and its dependencies.",
     *     @OA\Response(
     *         response=200,
     *         description="All systems operational",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="healthy"),
     *             @OA\Property(property="timestamp", type="string", format="date-time"),
     *             @OA\Property(
     *                 property="checks",
     *                 type="object",
     *                 @OA\Property(property="database", type="string", example="ok")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=503,
     *         description="One or more services degraded",
     *         @OA\JsonContent(
     *             @OA\Property(property="status", type="string", example="degraded"),
     *             @OA\Property(property="timestamp", type="string", format="date-time"),
     *             @OA\Property(
     *                 property="checks",
     *                 type="object",
     *                 @OA\Property(property="database", type="string", example="error")
     *             )
     *         )
     *     )
     * )
     */
    public function __invoke(): JsonResponse
    {
        $checks = [];

        try {
            DB::connection()->getPdo();
            $checks['database'] = 'ok';
        } catch (\Throwable) {
            $checks['database'] = 'error';
        }

        $healthy = !in_array('error', $checks, true);

        return response()->json([
            'status'    => $healthy ? 'healthy' : 'degraded',
            'timestamp' => now()->toISOString(),
            'checks'    => $checks,
        ], $healthy ? 200 : 503);
    }
}
