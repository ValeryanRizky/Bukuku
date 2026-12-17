<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Claim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('user')->where('status', 'Tersedia');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->has('level') && $request->level != '') {
            $query->where('level', $request->level);
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('category', $request->category);
        }

        $sort = $request->get('sort', 'terbaru');
        if ($sort == 'judul') {
            $query->orderBy('title', 'asc');
        } elseif ($sort == 'kondisi') {
            $query->orderBy('condition', 'desc');
        } else {
            $query->latest();
        }

        $books = $query->get();

        $totalBooks = Book::where('status', 'Tersedia')->count();
        $myDonationsCount = Book::where('user_id', Auth::id())->count();

        // Mengambil semua klaim yang relevan untuk user ini (sebagai pemilik atau pemohon)
        $incomingClaims = Claim::where(function ($query) {
            $userId = Auth::id();
            // Sebagai pemilik buku
            $query->whereHas('book', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
                // ATAU sebagai pemohon (pengklaim)
                ->orWhere('user_id', $userId);
        })->with(['user', 'book'])->latest()->get();

        return view('dashboard', compact('books', 'totalBooks', 'myDonationsCount', 'incomingClaims'));
    }
}