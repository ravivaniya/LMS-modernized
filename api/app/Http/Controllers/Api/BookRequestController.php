<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BookRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Book Requests", description="Member book acquisition requests")
 */
class BookRequestController extends Controller
{
    /**
     * @OA\Get(
     *     path="/book-requests",
     *     tags={"Book Requests"},
     *     summary="List book requests",
     *     description="Admin / librarian see all; members see only their own.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer", default=1)),
     *     @OA\Response(response=200, description="Paginated list of book requests")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = BookRequest::with('user')->latest();

        if ($user->role === 'member') {
            $query->where('user_id', $user->id);
        }

        return response()->json($query->paginate(20));
    }

    /**
     * @OA\Post(
     *     path="/book-requests",
     *     tags={"Book Requests"},
     *     summary="Submit a book request",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(required=true,
     *         @OA\JsonContent(
     *             required={"title"},
     *             @OA\Property(property="title", type="string"),
     *             @OA\Property(property="author", type="string"),
     *             @OA\Property(property="publisher", type="string"),
     *             @OA\Property(property="edition", type="string")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Request submitted"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title'     => ['required', 'string', 'max:500'],
            'author'    => ['nullable', 'string', 'max:200'],
            'publisher' => ['nullable', 'string', 'max:200'],
            'edition'   => ['nullable', 'string', 'max:10'],
        ]);

        $bookRequest = BookRequest::create([
            ...$data,
            'user_id' => $request->user()->id,
        ]);

        return response()->json($bookRequest, 201);
    }

    /**
     * @OA\Put(
     *     path="/book-requests/{id}",
     *     tags={"Book Requests"},
     *     summary="Update request status",
     *     description="Admin / librarian only. Approve or reject a book request.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(required=true,
     *         @OA\JsonContent(
     *             required={"status"},
     *             @OA\Property(property="status", type="string", enum={"pending","approved","rejected"}),
     *             @OA\Property(property="notes", type="string")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Updated request"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function update(Request $request, BookRequest $bookRequest): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
            'notes'  => ['nullable', 'string'],
        ]);

        $bookRequest->update($data);
        return response()->json($bookRequest);
    }
}
