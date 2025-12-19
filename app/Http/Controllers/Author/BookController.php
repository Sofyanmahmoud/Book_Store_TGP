<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        return User::findOrFail($user->id)->load('books');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $inputs = $request->validate([
            'title' => ['required','max:255'],
            'publish_year' => ['required','integer','min:1900','max:'.(date('Y'))],
            'price' => ['required','numeric','min:0'],
            'isbn' => ['required','unique:books,isbn'],
            'category_id' => ['required','exists:categories,id'],
            'stock' => ['sometimes','integer','min:0']
        ]);

        $user = Auth::user();
        $book = Book::create($inputs);
        $user->books()->attach($book->id);

        return response()->json($book, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = Auth::user();
        $book = $user->books()->findOrFail($id);
        return response()->json($book);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = Auth::user();
        $book = $user->books()->findOrFail($id);

        $inputs = $request->validate([
            'title' => ['sometimes','max:255'],
            'publish_year' => ['sometimes','integer','min:1900','max:'.(date('Y')+1)],
            'price' => ['sometimes','numeric','min:0'],
            'isbn' => ['sometimes','unique:books,isbn,'.$id],
            'category_id' => ['sometimes','exists:categories,id'],
            'stock' => ['sometimes','integer','min:0']
        ]);

        $book->update($inputs);

        return response()->json($book);
    }

    /**
     * Update stock specific method
     */
    public function updateStock(Request $request, string $id)
    {
        $request->validate([
            'stock' => ['required','integer','min:0']
        ]);

        $user = Auth::user();
        $book = $user->books()->findOrFail($id);

        $book->update(['stock' => $request->stock]);

        return response()->json([
            'message' => 'Stock updated successfully',
            'book' => $book
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = Auth::user();
        $book = $user->books()->findOrFail($id);

        // Detach from user first
        $user->books()->detach($id);

        // Then delete book
        $book->delete();

        return response()->json(['message' => 'Book deleted successfully']);
    }
}
