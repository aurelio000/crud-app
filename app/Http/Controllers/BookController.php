<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Jika admin, tampilkan semua buku
        // Jika user biasa, tampilkan buku yang dibuatnya
        if (Auth::user()->role === 'admin') {
            $books = Book::latest()->paginate(10);
        } else {
            $books = Book::where('user_id', Auth::id())->latest()->paginate(10);
        }
        
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publication_year' => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'isbn' => 'required|string|unique:books,isbn|max:20',
            'description' => 'nullable|string',
            'status' => 'required|in:available,borrowed,maintenance'
        ]);

        $validated['user_id'] = Auth::id();
        
        Book::create($validated);
        
        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        // Authorization: hanya admin atau pembuat yang bisa edit
        if (Auth::user()->role !== 'admin' && $book->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        return view('books.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        // Authorization
        if (Auth::user()->role !== 'admin' && $book->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publication_year' => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'isbn' => 'required|string|max:20|unique:books,isbn,' . $book->id,
            'description' => 'nullable|string',
            'status' => 'required|in:available,borrowed,maintenance'
        ]);

        $book->update($validated);
        
        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        // Authorization
        if (Auth::user()->role !== 'admin' && $book->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $book->delete();
        
        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}