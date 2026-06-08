<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Loan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Reports", description="Loan and fine reports (admin / librarian)")
 */
class ReportController extends Controller
{
    /**
     * @OA\Get(
     *     path="/reports/loans",
     *     tags={"Reports"},
     *     summary="Loan report",
     *     description="Paginated loan history. Filterable by date range.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="from", in="query", description="Start date (YYYY-MM-DD)", @OA\Schema(type="string", format="date")),
     *     @OA\Parameter(name="to", in="query", description="End date (YYYY-MM-DD)", @OA\Schema(type="string", format="date")),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer", default=1)),
     *     @OA\Response(response=200, description="Paginated loan report")
     * )
     */
    public function loans(Request $request): JsonResponse
    {
        $query = Loan::with(['book.author', 'user'])->latest('issued_at');

        if ($from = $request->query('from')) {
            $query->where('issued_at', '>=', $from);
        }
        if ($to = $request->query('to')) {
            $query->where('issued_at', '<=', $to);
        }

        return response()->json($query->paginate(50)->through(fn($loan) => [
            'id'            => $loan->id,
            'book_id'       => $loan->book_id,
            'book_title'    => $loan->book?->title,
            'book_author'   => $loan->book?->author?->name,
            'user_name'     => $loan->user?->name,
            'member_id'     => $loan->user?->member_id,
            'issued_at'     => $loan->issued_at?->toDateString(),
            'due_at'        => $loan->due_at?->toDateString(),
            'returned_at'   => $loan->returned_at?->toDateString(),
            'return_status' => $loan->return_status,
            'fine'          => $loan->fine,
            'fine_paid'     => $loan->fine_paid,
            'renewal_count' => $loan->renewal_count,
            'is_overdue'    => $loan->isOverdue(),
        ]));
    }

    /**
     * @OA\Get(
     *     path="/reports/fines",
     *     tags={"Reports"},
     *     summary="Fines report",
     *     description="Paginated list of loans with fines. Filter by ?paid=yes|no.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="paid", in="query", @OA\Schema(type="string", enum={"yes","no"})),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer", default=1)),
     *     @OA\Response(response=200, description="Paginated fines report")
     * )
     */
    public function fines(Request $request): JsonResponse
    {
        $query = Loan::with(['book', 'user'])
            ->where('fine', '>', 0)
            ->latest('issued_at');

        if ($request->query('paid') === 'yes') {
            $query->where('fine_paid', true);
        } elseif ($request->query('paid') === 'no') {
            $query->where('fine_paid', false);
        }

        return response()->json($query->paginate(50)->through(fn($loan) => [
            'id'           => $loan->id,
            'book_id'      => $loan->book_id,
            'book_title'   => $loan->book?->title,
            'user_name'    => $loan->user?->name,
            'member_id'    => $loan->user?->member_id,
            'due_at'       => $loan->due_at?->toDateString(),
            'returned_at'  => $loan->returned_at?->toDateString(),
            'fine'         => $loan->fine,
            'fine_paid'    => $loan->fine_paid,
            'fine_paid_at' => $loan->fine_paid_at?->toDateString(),
        ]));
    }
}
