<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // 1. READ ALL (Menampilkan semua rekap orderan AWP)
    public function index()
    {
        // Menampilkan data terbaru di urutan atas
        $orders = Order::latest()->get(); 
        
        return response()->json([
            'success' => true,
            'message' => 'List Data Orderan AWP',
            'data'    => $orders  
        ], 200);
    }

    // 2. CREATE (Menyimpan orderan project baru)
    public function store(Request $request)
    {
        // Validasi input dari frontend
        $request->validate([
            'client_name'  => 'required|string',
            'project_name' => 'required|string',
            'total_price'  => 'required|numeric', // Memastikan harga berupa angka
        ]);

        // Insert ke database
        $order = Order::create([
            'client_name'     => $request->client_name,
            'project_name'    => $request->project_name,
            'total_price'     => $request->total_price,
            'progress_status' => 'pending', // Default saat project baru masuk
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Orderan Baru Berhasil Ditambahkan!',
            'data'    => $order  
        ], 201);
    }

    // 3. READ SINGLE (Menampilkan detail 1 orderan spesifik)
    public function show($id)
    {
        $order = Order::find($id);

        if($order) {
            return response()->json([
                'success' => true,
                'message' => 'Detail Data Orderan',
                'data'    => $order 
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Data Orderan Tidak Ditemukan!',
        ], 404);
    }

    // 4. UPDATE (Mengubah data orderan atau update progress status)
    public function update(Request $request, $id)
    {
        $order = Order::find($id);

        if(!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Data Orderan Tidak Ditemukan!',
            ], 404);
        }

        // Opsional: Validasi jika ingin memastikan tipe data saat update
        // $request->validate([
        //     'total_price' => 'sometimes|numeric',
        // ]);

        $order->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data Orderan Berhasil Diupdate!',
            'data'    => $order 
        ], 200);
    }

    // 5. DELETE (Menghapus data orderan)
    public function destroy($id)
    {
        $order = Order::find($id);

        if($order) {
            $order->delete();
            return response()->json([
                'success' => true,
                'message' => 'Data Orderan Berhasil Dihapus!',
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Data Orderan Tidak Ditemukan!',
        ], 404);
    }
}