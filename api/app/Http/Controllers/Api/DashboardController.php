<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\JsonResponse;

/**
 * @OA\Tag(name="Dashboard", description="Aggregate stats for admin and librarian")
 */
class DashboardController extends Controller
{
    /**
     * @OA\Get(
     *     path="/dashboard/stats",
     *     tags={"Dashboard"},
     *     summary="Get dashboard statistics",
     *     description="Admin / librarian only.",
     *     security={{"sanctum":{}}},
     *     @OA\Response(response=200, description="Dashboard stats",
     *         @OA\JsonContent(
     *             @OA\Property(property="total_books", type="integer"),
     *             @OA\Property(property="active_loans", type="integer"),
     *             @OA\Property(property="overdue_loans", type="integer"),
     *             @OA\Property(property="fines_outstanding", type="number"),
     *             @OA\Property(property="total_users", type="integer"),
     *             @OA\Property(property="users_by_role", type="object")
     *         )
     *     )
     * )
     */
    public function stats(): JsonResponse
    {
        return response()->json([
            'total_books'         => Book::count(),
            'active_loans'        => Loan::active()->count(),
            'overdue_loans'       => Loan::overdue()->count(),
            'fines_outstanding'   => Loan::withFine()->where('return_status', 0)->sum('fine'),
            'total_users'         => User::count(),
            'users_by_role'       => User::selectRaw('role, count(*) as count')
                                        ->groupBy('role')
                                        ->pluck('count', 'role'),
        ]);
    }
}
