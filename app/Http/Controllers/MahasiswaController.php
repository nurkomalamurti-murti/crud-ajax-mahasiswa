<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{


    public function index()
    {
        $mahasiswas = Mahasiswa::all();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim',
            'nama' => 'required',
            'prodi' => 'required',
        ]);

        Mahasiswa::create($request->all());

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data berhasil ditambah');
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'prodi' => 'required',
        ]);

        Mahasiswa::findOrFail($id)->update($request->all());

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Mahasiswa::findOrFail($id)->delete();

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data berhasil dihapus');
    }




    // GET: Menampilkan semua data
    public function apiIndex()
    {
        return response()->json(Mahasiswa::all(), 200);
    }

    // GET: Menampilkan detail data
    public function apiShow($id)
    {
        return response()->json(Mahasiswa::findOrFail($id), 200);
    }

    // POST: Menambahkan data

    public function apiStore(Request $request)
    {
    $data = $request->validate([
        'nim' => 'required|unique:mahasiswas,nim',
        'nama' => 'required',
        'jk' => 'required',
        'prodi' => 'required',
        'no_telp' => 'required',
        'alamat' => 'required',
    ]);

    $mahasiswa = Mahasiswa::create($data);

    return response()->json([
        'message' => 'Data berhasil ditambahkan',
        'data' => $mahasiswa
    ], 201);
    }

    // PUT/PATCH: Mengubah data
    public function apiUpdate(Request $request, $id)
    {
    $mahasiswa = Mahasiswa::findOrFail($id);

    $data = $request->validate([
        'nim' => 'sometimes|required|unique:mahasiswas,nim,' . $id . ',nim',
        'nama' => 'sometimes|required',
        'jk' => 'sometimes|required',
        'prodi' => 'sometimes|required',
        'no_telp' => 'sometimes|required',
        'alamat' => 'sometimes|required',
    ]);

    $mahasiswa->update($data);

    return response()->json([
        'message' => 'Data berhasil diubah',
        'data' => $mahasiswa
    ], 200);
    }

    // DELETE: Menghapus data
    public function apiDestroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return response()->json([
            'message' => 'Data berhasil dihapus'
        ], 200);
    }
}