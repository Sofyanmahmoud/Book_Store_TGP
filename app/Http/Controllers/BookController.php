<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of books with filters
     */
    public function index(Request $request)
    {
        $query = Book::with(['category', 'user']);
        
        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        // Search by title
        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }
        
        // Filter by year
        if ($request->has('year')) {
            $query->where('publish_year', $request->year);
        }
        
        // Filter by price range
        if ($request->has('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        
        if ($request->has('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }
        
        // Filter by ISBN
        if ($request->has('isbn')) {
            $query->where('isbn', $request->isbn);
        }
        
        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $allowedSortFields = ['title', 'price', 'publish_year', 'created_at'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        }
        
        $perPage = $request->get('per_page', 15);
        $books = $query->paginate($perPage);
        
        return response()->json($books);
    }

    /**
     * Display the specified book
     */
    public function show(string $id)
    {
        $book = Book::with(['category', 'user.author'])->findOrFail($id);
        
        return response()->json($book);
    }

    /**
     * Get all categories for filtering
     */
    public function categories()
    {
        $categories = Category::withCount('books')->get();
        
        return response()->json($categories);
    }
}
