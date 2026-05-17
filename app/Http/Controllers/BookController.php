<?php
namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();
        
        if ($request->search) {
            $query->where('title', 'like', '%'.$request->search.'%')
                  ->orWhere('author', 'like', '%'.$request->search.'%');
        }
        
        if ($request->year) {
            $query->where('year', $request->year);
        }
        
        $books = $query->latest()->paginate(10);
        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'year' => 'required|integer|min:1900|max:2026',
            'isbn' => 'required|unique:books,isbn|max:20',
            'description' => 'nullable'
        ]);

        Book::create($request->all());
        
        return redirect()->route('books.index')
                        ->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|max:255',
            'author' => 'required|max:255',
            'year' => 'required|integer|min:1900|max:2026',
            'isbn' => 'required|unique:books,isbn,'.$book->id,
            'description' => 'nullable'
        ]);

        $book->update($request->all());
        
        return redirect()->route('books.index')
                        ->with('success', 'Buku berhasil diupdate!');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        
        return redirect()->route('books.index')
                        ->with('success', 'Buku berhasil dihapus!');
    }
}