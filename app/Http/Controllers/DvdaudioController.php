<?php

namespace App\Http\Controllers;

use App\Models\DvdAudio;
use App\Http\Resources\DvdaudioResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class DvdaudioController extends Controller
{
    /**
     * ===========1================
     * Buat fungsi index yang mengembalikan semua data dvdaudio
     */
    public function index()
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'artist' => $this->artist,
            'year' => $this->year,
            'timestamps' => $this->timestamps,
        ];
        // ambil semua data dvdaudio
        // $dvdaudios = ....
        $dvdaudios = dvdaudio::all();
        return dvdaudioResouarce::collection($dvdaudios);

        // return koleksi dvdaudio
        // return ....
    }

    /**
     * ===========2================
     * Buat fungsi store untuk menambahkan data dvdaudio baru
     */
    public function store(Request $request)
    {
        // Request body berisi title, artist dan year
        $validator = Validator::make($request->all(), [
            
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => "please check your request",
                'errors' => $validator->errors()
                // 'success' => false,
                // 'errors' => ....
            ], 422);
        }

        // Buat data dvdaudio
        // $dvdaudio = ....
        $dvdaudio = dvdaudio::create($validator->validated());

        return (new dvdaudioResource($dvvaudio))
        ->additional(['message' => "item created successfully"])
        ->response()
        ->setStatuscode(201);

        // return dvdaudio yang dibuat sebagai resource
        // return ....

    }

    /**
     * ===========3================
     * Buat fungsi show untuk menampilkan satu data dvdaudio berdasarkan ID
     */
    public function show(string $id)
    {
        // Cari data dvdaudio berdasarkan ID
        // $dvdaudio = ....

        $dvdaudio = dvdaudio::find($id);

        if (!$dvdaudio) {
            return response()->json(['message' => "dvdaudio not found"
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }

        // return dvdaudio sebagai resource
        // return ....

        return new dvdaudioResource($dvdaudio);
    }

    /**
     * ===========4================
     * Buat fungsi update untuk mengubah data dvdaudio yang ada
     */
    public function update(Request $request, string $id)
    {
        // Request body berisi title, artist dan year
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'artist' => 'sometimes|nullblade|string',
            'year' => 'sometimes|required|integer|min:0',
            
        ]);

        $dvdaudio = dvdaudio::find($id);

        if (!$dvdaudio) {
            return response()->json(['message' => 'dvdaudio not found'], 404);
        }
        // Cari data dvdaudio berdasarkan ID
        // $dvdaudio = ....

       
                // 'success' => false,
                // 'message' => ....
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please check your request',
                'error' => $validator->errors()
                // 'success' => false,
                // 'errors' => ....
            ], 422);
        }

        // Update data dvdaudio
        // $dvdaudio->....
$dvdaudio->update($validator->validated());

return (new dvdaudioResource($dvdaudio))
->additional(['message' => 'dvdaudio updated successfully'])
->response()
->setStatusCode(200);
        // return dvdaudio yang diupdate sebagai resource
        // return ....
    }

    /**
     * ===========5================
     * Buat fungsi destroy untuk menghapus data dvdaudio
     */
    public function destroy(string $id)
    {
        // Cari data dvdaudio berdasarkan ID
        // $dvdaudio = ....
        $dvdaudio = dvdaudio::find($id);

        if (!$dvdaudio) {
            return response()->json(['message' => 'dvdaudio not found'
                // 'success' => false,
                // 'message' => ....
            ], 404);
        }

        // Hapus data dvdaudio
        // $dvdaudio->....
$dvdaudio->delete();

return response()->json(['message' => 'dvdaudio deleted successfully'], 200);
        // return message sukses
        // return ....
    }
}
