<?php

namespace App\Http\Controllers;

use App\Models\Dvd;
use App\Http\Resources\DvdResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DvdController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data dvd
     */
    public function index()
    {
        // ambil semua data dvd
        // $dvds = ....

        // return koleksi dvd
        // return ....

        $dvds = Dvd::all();
        return DvdResource::collection($dvds);
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data dvd baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'required', 
            'director' => 'required',
            'year' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                // 'errors' => ....

                'succes' => 'false',
                'errors' => $validator->errors()
            ], 422);
        }

        // Buat data dvd
        // $dvd = ....

        // return dvd yang dibuat sebagai resource
        // return ....

        $dvd = Dvd::create($validator->validated());

        return (new DvdResource($dvd))
                    ->additional(['message' => 'dvd created successfully'])
                    ->response()
                    ->setStatusCode(201);
    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data dvd berdasarkan ID
     */
    public function show(string $id)
    {
        // Cari data dvd berdasarkan ID
        // $dvd = ....

        $dvd = Dvd::find($id);

        if (!$dvd) {
            return response()->json([
                // 'success' => false,
                // 'message' => ....

                'succes' => 'false',
                'message' => 'dvd not found'
            ], 404);
        }

        // return dvd sebagai resource
        // return ....

        return new DvdResource($dvd);
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data dvd yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, director dan year
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|required|string|max:255', 
            'director' => 'sometimes|required|string|max:255',
            'year' => 'sometimes|required|integer|min:1900',
        ]);

        // Cari data dvd berdasarkan ID
        // $dvd = ....

        $dvd = Dvd::find($id);

        if (!$dvd) {
            return response()->json([
                // 'success' => false,
                // 'message' => ....

                'succes' => 'false',
                'message' => 'dvd updated successfully'
            ], 404);
        }


        if ($validator->fails()) {
            return response()->json([
                // 'success' => false,
                // 'errors' => ....

                'succes' => 'false',
                'errors' => $validator->errors()
            ], 422);
        }

        // Update data dvd
        // $dvd->....

        // return dvd yang diupdate sebagai resource
        // return ....

        $dvd -> update($validator->validated());

        return (new DvdResource($dvd))
                    ->additional(['message' => 'dvd updated successfully'])
                    ->response()
                    ->setStatusCode(200);
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data dvd
     */
    public function destroy(string $id)
    {
        // Cari data dvd berdasarkan ID
        // $dvd = ....

        $dvd = Dvd::find($id);

        if (!$dvd) {
            return response()->json([
                // 'success' => false,
                // 'message' => ....

                'succes' => 'false',
                'message' => 'dvd not found'
            ], 404);
        }

        // Hapus data dvd
        // $dvd->....

        $dvd->delete();

        // return message sukses
        // return ....

        return response()->json(['message' => 'dvd deleted succesfully'], 200);
    }
}
