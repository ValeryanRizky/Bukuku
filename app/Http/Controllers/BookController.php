<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'level' => 'required|string',
            'category' => 'required|string',
            'condition' => 'required|string',
            'year' => 'nullable|string',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $imagePath = null;
        if ($request->hasFile('cover_image')) {
            $imagePath = $request->file('cover_image')->store('covers', 'public');
        }

        Book::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'cover_image' => $imagePath,
            'level' => $request->level,
            'category' => $request->category,
            'condition' => $request->condition,
            'year' => $request->year,
            'description' => $request->description,
            'status' => 'Tersedia',
        ]);

        return redirect()->route('dashboard')->with('success', 'Buku berhasil didonasikan!');
    }

    public function myDonations(Request $request)
    {
        // Ambil semua buku milik user (untuk statistik)
        $allMyBooks = Book::where('user_id', Auth::id())->get();

        // Hitung klaim yang masih Menunggu untuk buku milik user
        $pendingClaimsCount = \App\Models\Claim::whereHas('book', function ($q) {
            $q->where('user_id', Auth::id());
        })->where('status', 'Menunggu')->count();

        // Ambil buku untuk ditampilkan di card (dengan filter)
        $query = Book::where('user_id', Auth::id())->latest();

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $myBooks = $query->get();

        return view('donations.index', compact('myBooks', 'allMyBooks', 'pendingClaimsCount'));
    }

    public function destroy(Book $book)
    {
        if ($book->user_id !== Auth::id()) {
            abort(403);
        }

        if ($book->cover_image) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return back()->with('success', 'Buku berhasil dihapus.');
    }
}