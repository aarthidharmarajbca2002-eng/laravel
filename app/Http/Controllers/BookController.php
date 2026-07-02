<?php
namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // 1. READ: Display a listing of books
    public function index()
    {
        $books = Book::latest()->get();
        return view("books.index", compact("books"));
    }

    // 2. BORROW: Show the borrowing screen for available books
    public function borrow()
    {
        $books = Book::latest()->get();
        return view("books.borrow", compact("books"));
    }

    // 3. BORROW ACTION: Borrow a book and decrement available copies
    public function borrowBook(Book $book)
    {
        if ($book->total_copies < 1) {
            return back()->with("error", "This book is currently unavailable.");
        }

        $book->decrement("total_copies");

        return back()->with(
            "success",
            'You have borrowed "' . $book->title . '" successfully!',
        );
    }

    // 3. RETURN ACTION: Return a book and increment available copies
    public function returnBook(Book $book)
    {
        $book->increment("total_copies");

        return back()->with(
            "success",
            'You have returned "' . $book->title . '" successfully!',
        );
    }

    // 4. CREATE: Show the form to add a book
    public function create()
    {
        return view("books.create");
    }

    // 3. STORE: Save the new book to database
    public function store(Request $request)
    {
        $validated = $request->validate([
            "title" => "required|string|max:255",
            "author" => "required|string|max:255",
            "isbn" => "required|string|unique:books,isbn",
            "total_copies" => "required|integer|min:1",
        ]);

        Book::create($validated);

        return redirect()
            ->route("books.index")
            ->with("success", "Book added successfully!");
    }

    // 4. EDIT: Show form to edit an existing book
    public function edit(Book $book)
    {
        return view("books.edit", compact("book"));
    }

    // 5. UPDATE: Save changes to the book
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            "title" => "required|string|max:255",
            "author" => "required|string|max:255",
            "isbn" => "required|string|unique:books,isbn," . $book->id,
            "total_copies" => "required|integer|min:1",
        ]);

        $book->update($validated);

        return redirect()
            ->route("books.index")
            ->with("success", "Book updated successfully!");
    }

    // 6. DELETE: Remove the book from database
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()
            ->route("books.index")
            ->with("success", "Book deleted successfully!");
    }
}
