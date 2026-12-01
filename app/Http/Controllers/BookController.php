<?php

namespace App\Http\Controllers;

use App\Http\Filters\BaseQueryFilter;
use App\Http\Requests\Books\BookFormRequest;
use App\Http\Requests\Books\GetBookFormRequest;
use App\Http\Requests\Books\NewBookCopiesFormRequest;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class BookController extends Controller
{
    public function getAll(GetBookFormRequest $request): JsonResponse {
        $filters = $request->validated();

        $bookQueryFilter = new BaseQueryFilter(Book::query(), 20);

        $books = $bookQueryFilter->apply($filters)->get();

        return response()->json($books, Response::HTTP_OK);
    }

    public function get(int $id): JsonResponse {
        $book = Book::find($id);

        return response()->json($book);
    }

    public function create(BookFormRequest $request): JsonResponse {
        $validated = $request->validated();

        $book = Book::create($validated);

        return response()->json($book, Response::HTTP_CREATED);
    }

    public function update(BookFormRequest $request, int $id): JsonResponse {
        $book = Book::find($id);

        if ($book) {
            $book->update($request->validated());

            return response()->json($book, Response::HTTP_OK);
        }

        return response()->json('', Response::HTTP_NOT_FOUND);
    }

    public function delete(int $id): Response {
        $book = Book::find($id);

        if ($book) {
            $book->delete();
        }

        return response("", 204);
    }

    public function newCopies(NewBookCopiesFormRequest $request, int $id): JsonResponse {
        $book = Book::find($id);

        if (! $book) {
            return response()->json(['message' => "Book $id was not found"], Response::HTTP_NOT_FOUND);
        }
            
        $book->increment("available_quantity", $request->quantity);

        return response()->json('', Response::HTTP_NO_CONTENT);
    }
}
