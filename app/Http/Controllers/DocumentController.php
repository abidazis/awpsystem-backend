<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    // 1. READ (Menampilkan semua dokumen)
    public function index()
    {
        $documents = Document::all();
        return response()->json([
            'success' => true,
            'message' => 'List Data Document',
            'data'    => $documents  
        ], 200);
    }

    // 2. CREATE (Menyimpan dokumen baru)
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'title'   => 'required',
            'content' => 'required',
        ]);

        // Insert ke database
        $document = Document::create([
            'title'   => $request->title,
            'content' => $request->content,
            'status'  => 'pending', // default awal
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Document Created Successfully!',
            'data'    => $document  
        ], 201);
    }

    // 3. READ SINGLE (Menampilkan 1 dokumen spesifik)
    public function show($id)
    {
        $document = Document::find($id);

        if($document) {
            return response()->json([
                'success' => true,
                'message' => 'Detail Data Document',
                'data'    => $document 
            ], 200);
        }

        return response()->json([
            'success' => false,
            'message' => 'Data Document Not Found',
        ], 404);
    }

    // 4. UPDATE (Mengubah dokumen atau mengubah status approval)
    public function update(Request $request, $id)
    {
        $document = Document::find($id);

        if(!$document) {
            return response()->json([
                'success' => false,
                'message' => 'Data Document Not Found',
            ], 404);
        }

        $document->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Document Updated Successfully!',
            'data'    => $document 
        ], 200);
    }

    // 5. DELETE (Menghapus dokumen)
    public function destroy($id)
    {
        $document = Document::find($id);

        if($document) {
            $document->delete();
            return response()->json([
                'success' => true,
                'message' => 'Document Deleted Successfully!',
            ], 200);
        }
    
        return response()->json([
            'success' => false,
            'message' => 'Data Document Not Found',
        ], 404);
    }
}
