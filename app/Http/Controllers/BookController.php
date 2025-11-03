<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;

class BookController extends Controller
{
    //
    public function index(Request $request) // Menampilkan daftar buku dengan fitur pencarian
    {
        $query = Book::where('user_id', Auth::id());
        $search = $request->query('search');

        if($search) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
        }

        return response()->json($query->get());
    }

    public function show($id) // Menampilkan detail buku berdasarkan ID
    {
        $book = Book::where('user_id', Auth::id())->findOrFail($id);
        return response()->json($book);
    }

    public function store(Request $request) // Menambahkan buku baru
    {
        // Validasi input
        $request->validate([
            'title' => 'required|string',
            'author' => 'required|string',
            'year' => 'nullable|integer',
            'description' => 'nullable|string',
        ]);

        // Create book baru
        $book = Book::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'author' => $request->author,
            'year' => $request->year,
            'description' => $request->description,
        ]);

        return response()->json(['Massage' => 'Book created successfully', 'data' => $book], 201);
    }

    public function update(Request $request, $id) // Mengupdate data buku berdasarkan ID
    {
        $book = Book::where('user_id', Auth::id())->findOrFail($id);
        $book->update($request->all());

        return response()->json(['message' => 'Book updated', 'data' => $book]);
    }

    public function destroy($id) // Menghapus buku berdasarkan ID
    {
        $book = Book::where('user_id', Auth::id())->findOrFail($id);
        $book->delete();

        return response()->json(['message' => 'Book deleted']);
    }
}
