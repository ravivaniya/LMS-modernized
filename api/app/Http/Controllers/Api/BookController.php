<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Books", description="Book catalogue management")
 */
class BookController extends Controller
{
    /**
     * @OA\Get(
     *     path="/books",
     *     tags={"Books"},
     *     summary="List books",
     *     description="Paginated list of books. Supports search via ?q= and ?by= (title|author|isbn|all).",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="q", in="query", description="Search term", @OA\Schema(type="string")),
     *     @OA\Parameter(name="by", in="query", description="Search field", @OA\Schema(type="string", enum={"title","author","isbn","all"}, default="all")),
     *     @OA\Parameter(name="page", in="query", @OA\Schema(type="integer", default=1)),
     *     @OA\Response(response=200, description="Paginated book list")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $query = Book::with(['author', 'publisher', 'bookType', 'category']);

        if ($q = $request->query('q')) {
            $by = $request->query('by', 'all');
            $query->search($q, $by);
        }

        $books = $query->paginate(20)->through(fn($book) => $this->formatBook($book));

        return response()->json($books);
    }

    /**
     * @OA\Post(
     *     path="/books",
     *     tags={"Books"},
     *     summary="Create a book",
     *     description="Admin / librarian only.",
     *     security={{"sanctum":{}}},
     *     @OA\RequestBody(required=true,
     *         @OA\JsonContent(
     *             required={"title"},
     *             @OA\Property(property="title", type="string"),
     *             @OA\Property(property="author_id", type="integer"),
     *             @OA\Property(property="publisher_id", type="integer"),
     *             @OA\Property(property="book_type_id", type="integer"),
     *             @OA\Property(property="category_id", type="integer"),
     *             @OA\Property(property="edition", type="string"),
     *             @OA\Property(property="pages", type="integer"),
     *             @OA\Property(property="price", type="number"),
     *             @OA\Property(property="source", type="string"),
     *             @OA\Property(property="copies_total", type="integer", default=1)
     *         )
     *     ),
     *     @OA\Response(response=201, description="Book created"),
     *     @OA\Response(response=403, description="Forbidden")
     * )
     */
    public function store(StoreBookRequest $request): JsonResponse
    {
        $data = $request->validated();
        $copies = (int) ($data['copies_total'] ?? 1);
        $data['copies_total']     = $copies;
        $data['copies_available'] = $copies;

        $book = Book::create($data);
        return response()->json($this->formatBook($book->load(['author', 'publisher', 'bookType', 'category'])), 201);
    }

    /**
     * @OA\Get(
     *     path="/books/{id}",
     *     tags={"Books"},
     *     summary="Get a book",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Book detail"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(Book $book): JsonResponse
    {
        $book->load(['author', 'publisher', 'bookType', 'category']);
        return response()->json($this->formatBook($book));
    }

    /**
     * @OA\Put(
     *     path="/books/{id}",
     *     tags={"Books"},
     *     summary="Update a book",
     *     description="Admin / librarian only.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(@OA\JsonContent(
     *         @OA\Property(property="title", type="string"),
     *         @OA\Property(property="copies_total", type="integer")
     *     )),
     *     @OA\Response(response=200, description="Updated book"),
     *     @OA\Response(response=422, description="Validation error")
     * )
     */
    public function update(UpdateBookRequest $request, Book $book): JsonResponse
    {
        $data = $request->validated();

        if (isset($data['copies_total'])) {
            $newTotal = (int) $data['copies_total'];
            $activeCount = $book->activeLoans()->count();

            if ($newTotal < $activeCount) {
                return response()->json([
                    'message' => "Cannot reduce copies to {$newTotal}; {$activeCount} copies currently on loan.",
                ], 422);
            }

            $data['copies_available'] = $newTotal - $activeCount;
        }

        $book->update($data);
        return response()->json($this->formatBook($book->load(['author', 'publisher', 'bookType', 'category'])));
    }

    /**
     * @OA\Delete(
     *     path="/books/{id}",
     *     tags={"Books"},
     *     summary="Delete a book",
     *     description="Admin / librarian only. Fails if the book has active loans.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=204, description="Deleted"),
     *     @OA\Response(response=422, description="Book has active loans")
     * )
     */
    public function destroy(Book $book): JsonResponse
    {
        if ($book->activeLoans()->exists()) {
            return response()->json(['message' => 'Cannot delete a book with active loans.'], 422);
        }
        $book->delete();
        return response()->json(null, 204);
    }

    private function formatBook(Book $book): array
    {
        return [
            'id'               => $book->id,
            'title'            => $book->title,
            'author'           => $book->author?->name,
            'publisher'        => $book->publisher?->name,
            'book_type'        => $book->bookType?->name,
            'category'         => $book->category?->name,
            'author_id'        => $book->author_id,
            'publisher_id'     => $book->publisher_id,
            'book_type_id'     => $book->book_type_id,
            'category_id'      => $book->category_id,
            'edition'          => $book->edition,
            'pages'            => $book->pages,
            'price'            => $book->price,
            'source'           => $book->source,
            'copies_total'     => $book->copies_total,
            'copies_available' => $book->copies_available,
        ];
    }
}
