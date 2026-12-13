<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use App\Http\Resources\MemberResource;

class MemberController extends Controller
{
    /**
     * Menampilkan semua member beserta buku yang sedang dipinjam.
     * Method ini sudah LENGKAP - tidak perlu diubah.
     */
    public function index()
    {
        $members = Member::with('books')->paginate(10);
        return MemberResource::collection($members);
    }

    /**
     * Menampilkan satu member beserta buku yang sedang dipinjam.
     * Method ini sudah LENGKAP - tidak perlu diubah.
     * (Menggunakan Route Model Binding)
     */
    public function show(Member $member)
    {
        return new MemberResource($member->load('books'));
    }

    /**
     * TODO 4: Lengkapi method ini agar member dapat meminjam buku.
     *
     * Langkah yang perlu dilakukan:
     * 1. Ambil data Book berdasarkan book_id yang dikirim di request
     * 2. Pastikan Book tersebut is_available = true (masih bisa dipinjam)
     * 3. Update Book: set member_id sesuai $member->id, dan is_available jadi false
     * 4. Kembalikan response JSON konfirmasi peminjaman
     */
    public function borrowBook(Request $request, Member $member)
{
    // Validasi input
    $request->validate([
        'book_id' => 'required|exists:books,id',
    ]);

    // Mencari buku berdasarkan ID
    $book = Book::findOrFail($request->book_id);

    // Memeriksa ketersediaan buku
    if (!$book->is_available) {
        return response()->json([
            'message' => 'Buku sedang dipinjam'
        ], 409);
    }

    // Menghubungkan buku dengan member
    $book->update([
        'member_id' => $member->id,
        'is_available' => false,
    ]);

    // Mengembalikan response
    return response()->json([
        'message' => 'Buku berhasil dipinjam',
        'book' => $book,
    ], 200);
}

    /**
     * TODO 5: Lengkapi method ini agar member dapat mengembalikan buku.
     *
     * Langkah yang perlu dilakukan:
     * 1. Pastikan Book yang dikembalikan memang milik Member ini
     * 2. Update Book: set member_id jadi null, dan is_available jadi true
     * 3. Kembalikan response JSON konfirmasi pengembalian
     */
   public function returnBook(Member $member, Book $book)
{
    // Periksa apakah buku dipinjam oleh member tersebut
    if ($book->member_id != $member->id) {
        return response()->json([
            'message' => 'Buku bukan milik member ini'
        ], 409);
    }

    // Mengembalikan buku
    $book->update([
        'member_id' => null,
        'is_available' => true,
    ]);

    return response()->json([
        'message' => 'Buku berhasil dikembalikan',
        'book' => $book
    ], 200);
}


}

