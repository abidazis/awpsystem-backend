<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use Illuminate\Http\Request;

class FinanceController extends Controller
{
    // 1. READ ALL (Menampilkan semua data keuangan)
    public function index()
    {
        // Urutkan dari transaksi terbaru
        $finances = Finance::orderBy('transaction_date', 'desc')->get(); 
        
        return response()->json([
            'success' => true,
            'message' => 'List Data Keuangan AWP',
            'data'    => $finances  
        ], 200);
    }

    // 2. CREATE (Mencatat transaksi baru)
    public function store(Request $request)
    {
        $request->validate([
            'transaction_date' => 'required|date',
            'type'             => 'required|in:income,expense',
            'amount'           => 'required|numeric',
            'description'      => 'required|string',
        ]);

        $finance = Finance::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Transaksi Berhasil Dicatat!',
            'data'    => $finance  
        ], 201);
    }

    // 3. READ SINGLE
    public function show($id)
    {
        $finance = Finance::find($id);
        if($finance) {
            return response()->json(['success' => true, 'data' => $finance], 200);
        }
        return response()->json(['success' => false, 'message' => 'Data tidak ditemukan!'], 404);
    }

    // 4. UPDATE
    public function update(Request $request, $id)
    {
        $finance = Finance::find($id);
        if(!$finance) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan!'], 404);
        }

        $finance->update($request->all());
        return response()->json(['success' => true, 'message' => 'Transaksi Berhasil Diupdate!', 'data' => $finance], 200);
    }

    // 5. DELETE
    public function destroy($id)
    {
        $finance = Finance::find($id);
        if($finance) {
            $finance->delete();
            return response()->json(['success' => true, 'message' => 'Transaksi Berhasil Dihapus!'], 200);
        }
        return response()->json(['success' => false, 'message' => 'Data tidak ditemukan!'], 404);
    }
}