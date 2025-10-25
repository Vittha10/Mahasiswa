<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mahasiswa = Mahasiswa::all();

        return view('mahasiswa', compact('mahasiswa'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create_mahasiswa', ['data' => null]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $messages = [
            'required' => 'Ada input yang masih kosong!',
        ];

        if ($request->button == 'create') {
            $validator = Validator::make($request->all(), [
                "nim" => "required",
                "name" => "required",
                "tempat_lahir" => "required",
                "tanggal_lahir" => "required",
                "jurusan" => "required",
                "angkatan" => "required",
            ], $messages);

            if (!$validator->validate()) {
                return redirect()->route('mahasiswa.create')->withErrors($validator->errors()->first());
            }

            $data = Mahasiswa::create(array_merge($validator->validated()));

            if ($data) {
                return redirect()->route('mahasiswa.index');
            }
        } else if ($request->button == 'update') {
            $row = Mahasiswa::find($request->id)->update($request->except('button', '_token', 'id'));

            if ($row > 0) {
                return redirect()->route('mahasiswa.index')->with('success', "Data berhasil di update");
            }

            return redirect()->route('mahasiswa.index')->with('error', "Error");
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $nim)
    {
        $data = Mahasiswa::where('nim', $nim)->first();

        return view('create_mahasiswa', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $nim)
    {
        $row = Mahasiswa::where('nim', $nim)->delete();

        if ($row > 0) {
            return redirect()->route('mahasiswa.index')->with('success', "Data berhasil di hapus");
        }

        return redirect()->route('mahasiswa.index')->with('error', "Error");
    }
}
