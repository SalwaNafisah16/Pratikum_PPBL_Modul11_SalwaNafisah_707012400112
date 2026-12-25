<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        return response()->json(Book::latest()->get());
    }

    public function show(Book $record)
    {
        return response()->json($record);
    }

    public function store(StoreBookRequest $request)
    {
        $data = $request->safe()->only(['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok']);

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('books', 'local');
        }

        $record = Book::create($data);

        return response()->json($record->refresh(), 201);
    }

    public function update(UpdateBookRequest $request, Book $record)
    {
        $data = $request->safe()->only(['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok']);
        $oldFile = $record->cover;

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('books', 'local');
        }

        $record->update($data);

        if (isset($data['cover']) && $oldFile) {
            Storage::disk('local')->delete($oldFile);
        }

        return response()->json($record);
    }

    public function destroy(Request $request, Book $record)
    {
        abort_if($record->loans()->exists(), 409, 'Buku masih tercatat pada peminjaman');
        $oldFile = $record->cover;

        $record->delete();

        if ($oldFile) {
            Storage::disk('local')->delete($oldFile);
        }

        return response()->json(['message' => 'Data berhasil dihapus']);
    }

    public function cover(Book $record)
    {
        abort_unless(
            $record->cover && Storage::disk('local')->exists($record->cover),
            404,
            'File tidak ditemukan'
        );

        return Storage::disk('local')->response($record->cover);
    }
}
