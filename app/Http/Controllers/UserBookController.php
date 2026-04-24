<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserBookController extends Controller
{
    /**
     * Tampilkan katalog buku untuk user (read-only) dengan pencarian sederhana.
     */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $books = Book::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('author', 'like', "%{$q}%")
                    ->orWhere('publisher', 'like', "%{$q}%");
            })
            ->orderBy('title')
            ->get();

        return view('user.catalog.index', compact('books', 'q'));
    }
}
