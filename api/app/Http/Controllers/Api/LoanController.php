<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Loan\IssueLoanRequest;
use App\Http\Requests\Loan\ReturnLoanRequest;
use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use App\Notifications\BookReturnReminder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * @OA\Tag(name="Loans", description="Book loan management")
 */
class LoanController extends Controller
{
    /**
     * @OA\Get(
     *     path="/loans",
     *     tags={"Loans"},
     *     summary="List loans",
     *     description="Admin / librarian only. Supports ?status=active, ?user_id=, ?book_id= filters.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="status", in="query", @OA\Schema(type="string", enum={"active"})),
     *     @OA\Parameter(name="user_id", in="query", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="book_id", in="query", @OA\Schema(type="integer")),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer", default=1)),
     *     @OA\Response(response=200, description="Paginated loans")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $query = Loan::with(['book.author', 'user'])
            ->latest('issued_at');

        if ($request->query('status') === 'active') {
            $query->active();
        }
        if ($userId = $request->query('user_id')) {
            $query->where('user_id', $userId);
        }
        if ($bookId = $request->query('book_id')) {
            $query->where('book_id', $bookId);
        }

        return response()->json($query->paginate(20)->through(fn($l) => $this->formatLoan($l)));
    }

    /**
     * @OA\Post(
     *     path="/loans",
     *     tags={"Loans"},
     *     summary="Issue a loan",
     *     description="Admin / librarian only.",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(required=true,
     *         @OA\JsonContent(
     *             required={"book_id","user_id"},
     *             @OA\Property(property="book_id", type="integer"),
     *             @OA\Property(property="user_id", type="integer")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Loan issued"),
     *     @OA\Response(response=422, description="No copies available or user loan limit reached")
     * )
     */
    public function store(IssueLoanRequest $request): JsonResponse
    {
        $book = Book::findOrFail($request->book_id);
        $user = User::findOrFail($request->user_id);

        if ($book->copies_available <= 0) {
            return response()->json(['message' => 'No copies of this book are currently available.'], 422);
        }

        $maxLoans = config('library.max_active_loans');
        if ($user->activeLoans()->count() >= $maxLoans) {
            return response()->json(['message' => "User already has {$maxLoans} active loan(s)."], 422);
        }

        $loan = Loan::create([
            'book_id'   => $request->book_id,
            'user_id'   => $request->user_id,
            'issued_at' => now(),
            'due_at'    => now()->addDays(config('library.loan_duration_days')),
        ]);

        $book->decrement('copies_available');

        return response()->json($this->formatLoan($loan->load(['book.author', 'user'])), 201);
    }

    /**
     * @OA\Get(
     *     path="/loans/{id}",
     *     tags={"Loans"},
     *     summary="Get a loan",
     *     description="Admin / librarian only.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Loan detail"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(Loan $loan): JsonResponse
    {
        return response()->json($this->formatLoan($loan->load(['book.author', 'user'])));
    }

    /**
     * @OA\Get(
     *     path="/loans/user/{userId}",
     *     tags={"Loans"},
     *     summary="Get loans for a user",
     *     description="Members can only see their own. Admin / librarian can see any.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="userId", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="List of loans"),
     *     @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function forUser(int $userId, Request $request): JsonResponse
    {
        $authUser = $request->user();

        if ($authUser->role === 'member' && $authUser->id !== $userId) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $loans = Loan::with(['book.author', 'user'])
            ->where('user_id', $userId)
            ->latest('issued_at')
            ->get()
            ->map(fn($l) => $this->formatLoan($l));

        return response()->json($loans);
    }

    /**
     * @OA\Put(
     *     path="/loans/{id}/return",
     *     tags={"Loans"},
     *     summary="Return a book",
     *     description="Admin / librarian only.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(@OA\JsonContent(
     *         @OA\Property(property="fine", type="number", example=0)
     *     )),
     *     @OA\Response(response=200, description="Loan updated"),
     *     @OA\Response(response=422, description="Book already returned")
     * )
     */
    public function returnBook(ReturnLoanRequest $request, Loan $loan): JsonResponse
    {
        if ($loan->return_status === 1) {
            return response()->json(['message' => 'Book already returned.'], 422);
        }

        $loan->update([
            'returned_at'   => now(),
            'return_status' => 1,
            'fine'          => $request->fine,
        ]);

        $book = Book::find($loan->book_id);
        if ($book) {
            $book->increment('copies_available');
        }

        return response()->json($this->formatLoan($loan->load(['book.author', 'user'])));
    }

    /**
     * @OA\Put(
     *     path="/loans/{id}/renew",
     *     tags={"Loans"},
     *     summary="Renew a loan",
     *     description="Admin / librarian only. Extends due date; capped by max_renewals config.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Loan renewed"),
     *     @OA\Response(response=422, description="Already returned or max renewals reached")
     * )
     */
    public function renew(Loan $loan): JsonResponse
    {
        if ($loan->return_status === 1) {
            return response()->json(['message' => 'Book already returned.'], 422);
        }

        $maxRenewals = config('library.max_renewals');
        if ($loan->renewal_count >= $maxRenewals) {
            return response()->json(['message' => "Maximum renewals ({$maxRenewals}) reached."], 422);
        }

        $loan->update([
            'due_at'        => Carbon::parse($loan->due_at)->addDays(config('library.renewal_days')),
            'renewal_count' => $loan->renewal_count + 1,
        ]);

        return response()->json($this->formatLoan($loan->load(['book.author', 'user'])));
    }

    /**
     * @OA\Post(
     *     path="/loans/{id}/notify",
     *     tags={"Loans"},
     *     summary="Send return reminder to borrower",
     *     description="Admin / librarian only.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Reminder sent",
     *         @OA\JsonContent(@OA\Property(property="message", type="string", example="Reminder sent."))
     *     )
     * )
     */
    public function notify(Loan $loan): JsonResponse
    {
        if ($loan->return_status === 1) {
            return response()->json(['message' => 'Book already returned.'], 422);
        }

        $loan->user->notify(new BookReturnReminder($loan));

        return response()->json(['message' => 'Reminder sent.']);
    }

    /**
     * @OA\Put(
     *     path="/loans/{id}/pay-fine",
     *     tags={"Loans"},
     *     summary="Mark fine as paid",
     *     description="Admin / librarian only.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Fine marked paid"),
     *     @OA\Response(response=422, description="No fine or fine already paid")
     * )
     */
    public function payFine(Loan $loan): JsonResponse
    {
        if ($loan->fine <= 0) {
            return response()->json(['message' => 'No fine on this loan.'], 422);
        }

        if ($loan->fine_paid) {
            return response()->json(['message' => 'Fine already marked as paid.'], 422);
        }

        $loan->update([
            'fine_paid'    => true,
            'fine_paid_at' => now(),
        ]);

        return response()->json($this->formatLoan($loan->load(['book.author', 'user'])));
    }

    /**
     * @OA\Get(
     *     path="/loans/{id}/receipt",
     *     tags={"Loans"},
     *     summary="Get loan receipt",
     *     description="Admin / librarian only.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Loan receipt")
     * )
     */
    public function receipt(Loan $loan): JsonResponse
    {
        $loan->load(['book.author', 'user']);

        return response()->json([
            'loan_id'       => $loan->id,
            'book_id'       => $loan->book_id,
            'book_title'    => $loan->book->title,
            'book_author'   => $loan->book->author?->name,
            'user_name'     => $loan->user->name,
            'user_id'       => $loan->user->member_id ?? $loan->user_id,
            'issued_at'     => $loan->issued_at->toDateString(),
            'due_at'        => $loan->due_at->toDateString(),
            'returned_at'   => $loan->returned_at?->toDateString(),
            'return_status' => $loan->return_status,
            'fine'          => $loan->fine,
            'fine_paid'     => $loan->fine_paid,
            'renewal_count' => $loan->renewal_count,
            'library_name'  => config('library.app_name'),
        ]);
    }

    private function formatLoan(Loan $loan): array
    {
        return [
            'id'            => $loan->id,
            'book_id'       => $loan->book_id,
            'book_title'    => $loan->book?->title,
            'book_author'   => $loan->book?->author?->name,
            'user_id'       => $loan->user_id,
            'user_name'     => $loan->user?->name,
            'member_id'     => $loan->user?->member_id,
            'issued_at'     => $loan->issued_at?->toDateString(),
            'due_at'        => $loan->due_at?->toDateString(),
            'returned_at'   => $loan->returned_at?->toDateString(),
            'return_status' => $loan->return_status,
            'fine'          => $loan->fine,
            'fine_paid'     => $loan->fine_paid,
            'fine_paid_at'  => $loan->fine_paid_at?->toDateString(),
            'renewal_count' => $loan->renewal_count,
            'is_overdue'    => $loan->isOverdue(),
            'days_overdue'  => $loan->daysOverdue(),
        ];
    }
}
