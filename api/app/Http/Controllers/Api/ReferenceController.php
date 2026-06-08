<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\BookType;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @OA\Tag(name="Reference Data", description="Authors, Publishers, Categories, Book Types")
 */
class ReferenceController extends Controller
{
    private function model(string $type): string
    {
        return match($type) {
            'authors'    => Author::class,
            'publishers' => Publisher::class,
            'categories' => Category::class,
            'book-types' => BookType::class,
        };
    }

    /**
     * @OA\Get(
     *     path="/{type}",
     *     tags={"Reference Data"},
     *     summary="List reference items",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="type", in="path", required=true,
     *         @OA\Schema(type="string", enum={"authors","publishers","categories","book-types"})
     *     ),
     *     @OA\Response(response=200, description="Ordered list of items")
     * )
     */
    public function index(string $type): JsonResponse
    {
        return response()->json($this->model($type)::orderBy('name')->get());
    }

    /**
     * @OA\Post(
     *     path="/{type}",
     *     tags={"Reference Data"},
     *     summary="Create a reference item",
     *     description="Admin / librarian only.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="type", in="path", required=true,
     *         @OA\Schema(type="string", enum={"authors","publishers","categories","book-types"})
     *     ),
     *     @OA\RequestBody(required=true,
     *         @OA\JsonContent(
     *             required={"name"},
     *             @OA\Property(property="name", type="string"),
     *             @OA\Property(property="email", type="string", format="email"),
     *             @OA\Property(property="mobile", type="string")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Item created"),
     *     @OA\Response(response=422, description="Name already exists or validation error")
     * )
     */
    public function store(Request $request, string $type): JsonResponse
    {
        $table = (new ($this->model($type)))->getTable();
        $data = $request->validate([
            'name'   => ["required", "string", "max:200", "unique:{$table},name"],
            'email'  => ['nullable', 'email', 'max:200'],
            'mobile' => ['nullable', 'string', 'max:20'],
        ]);

        $item = $this->model($type)::create($data);
        return response()->json($item, 201);
    }

    /**
     * @OA\Get(
     *     path="/{type}/{id}",
     *     tags={"Reference Data"},
     *     summary="Get a reference item",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="type", in="path", required=true,
     *         @OA\Schema(type="string", enum={"authors","publishers","categories","book-types"})
     *     ),
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Item detail"),
     *     @OA\Response(response=404, description="Not found")
     * )
     */
    public function show(string $type, int $id): JsonResponse
    {
        $item = $this->model($type)::findOrFail($id);
        return response()->json($item);
    }

    /**
     * @OA\Put(
     *     path="/{type}/{id}",
     *     tags={"Reference Data"},
     *     summary="Update a reference item",
     *     description="Admin / librarian only.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="type", in="path", required=true,
     *         @OA\Schema(type="string", enum={"authors","publishers","categories","book-types"})
     *     ),
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(@OA\JsonContent(
     *         @OA\Property(property="name", type="string"),
     *         @OA\Property(property="email", type="string", format="email"),
     *         @OA\Property(property="mobile", type="string")
     *     )),
     *     @OA\Response(response=200, description="Updated item")
     * )
     */
    public function update(Request $request, string $type, int $id): JsonResponse
    {
        $item = $this->model($type)::findOrFail($id);
        $table = $item->getTable();

        $data = $request->validate([
            'name'   => ["sometimes", "required", "string", "max:200", "unique:{$table},name,{$id}"],
            'email'  => ['nullable', 'email', 'max:200'],
            'mobile' => ['nullable', 'string', 'max:20'],
        ]);

        $item->update($data);
        return response()->json($item);
    }

    /**
     * @OA\Delete(
     *     path="/{type}/{id}",
     *     tags={"Reference Data"},
     *     summary="Delete a reference item",
     *     description="Admin / librarian only. Fails if any books still reference this item.",
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(name="type", in="path", required=true,
     *         @OA\Schema(type="string", enum={"authors","publishers","categories","book-types"})
     *     ),
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=204, description="Deleted"),
     *     @OA\Response(response=422, description="Still referenced by books")
     * )
     */
    public function destroy(string $type, int $id): JsonResponse
    {
        $item = $this->model($type)::findOrFail($id);

        if (method_exists($item, 'books') && $item->books()->exists()) {
            return response()->json(['message' => 'Cannot delete: items still reference this record.'], 422);
        }

        $item->delete();
        return response()->json(null, 204);
    }
}
