<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        return response()->json(Loan::latest()->get());
    }

    public function show(Loan $record)
    {
        return response()->json($record);
    }

    public function store(StoreLoanRequest $request)
    {
        $data = $request->safe()->only(['book_id', 'tanggal_pinjam', 'tanggal_kembali', 'status']);

        $record = $request->user()->loans()->create($data);

        return response()->json($record->refresh(), 201);
    }

    public function update(UpdateLoanRequest $request, Loan $record)
    {
        abort_unless($record->user_id == $request->user()->id, 403, 'Anda tidak memiliki izin untuk mengubah data ini');

        $data = $request->safe()->only(['book_id', 'tanggal_pinjam', 'tanggal_kembali', 'status']);

        $record->update($data);

        return response()->json($record);
    }

    public function destroy(Request $request, Loan $record)
    {
        abort_unless($record->user_id == $request->user()->id, 403, 'Anda tidak memiliki izin untuk mengubah data ini');

        $record->delete();

        return response()->json(['message' => 'Data berhasil dihapus']);
    }
}
