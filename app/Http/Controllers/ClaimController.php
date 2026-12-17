<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClaimController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Klaim masuk (sebagai pemilik buku) yang masih menunggu
        $incomingClaims = Claim::whereHas('book', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->where('status', 'Menunggu')->with(['user', 'book'])->latest()->get();

        // Klaim yang saya ajukan dan masih menunggu diproses
        $myClaims = Claim::where('user_id', $userId)
            ->where('status', 'Menunggu')
            ->with(['user', 'book'])
            ->latest()
            ->get();

        // Riwayat selesai (Disetujui / Ditolak), baik sebagai pemilik buku maupun pengaju klaim
        $completedClaims = Claim::where(function ($q) use ($userId) {
            $q->where('user_id', $userId)
              ->orWhereHas('book', function ($b) use ($userId) {
                  $b->where('user_id', $userId);
              });
        })->whereIn('status', ['Disetujui', 'Ditolak'])
          ->with(['user', 'book'])
          ->latest()
          ->get();

        return view('claims.index', compact('incomingClaims', 'myClaims', 'completedClaims'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'reason' => 'required|string',
            'shipping_address' => 'required|string',
        ]);

        Claim::create([
            'book_id' => $request->book_id,
            'user_id' => Auth::id(),
            'reason' => $request->reason,
            'shipping_address' => $request->shipping_address,
            'status' => 'Menunggu'
        ]);

        return redirect()->route('dashboard')->with('success', 'Klaim berhasil diajukan!');
    }

    public function approve(Claim $claim)
    {
        if ($claim->book->user_id !== Auth::id()) {
            abort(403);
        }

        $claim->update(['status' => 'Disetujui']);
        $claim->book->update(['status' => 'Sudah Diambil']);

        Claim::where('book_id', $claim->book_id)
            ->where('id', '!=', $claim->id)
            ->where('status', 'Menunggu')
            ->update(['status' => 'Ditolak']);

        return back()->with('success', 'Klaim berhasil disetujui! Buku telah diserahkan.');
    }

    public function reject(Claim $claim)
    {
        if ($claim->book->user_id !== Auth::id()) {
            abort(403);
        }

        $claim->update(['status' => 'Ditolak']);

        return back()->with('success', 'Permintaan klaim berhasil ditolak.');
    }
}