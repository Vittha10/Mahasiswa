<?php

namespace App\Http\Controllers;

use App\Models\Matkul;
use Illuminate\Http\Request;
use App\Models\Dosen;

class MatkulController extends Controller
{
    public function index()
    {
        $matkul = Matkul::with('dosen')->get();

        return view('matkul', compact('matkul'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create_matkul', [
            'data' => null,
            'dosen' => null,
            'dosens' => Dosen::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->button == 'create') {
            $data = Matkul::create($request->except('button', 'id'));

            if ($data) {
                return redirect()->route('matkul.index');
            }
        } else if ($request->button == 'update') {
            $row = Matkul::find($request->id)->update($request->all());

            if ($row > 0) {
                return redirect()->route('matkul.index')->with('success', "Data berhasil di update");
            }

            return redirect()->route('matkul.index')->with('error', "Error");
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
    public function edit(string $kode_mk, string $dosen_id)
    {
        $data = Matkul::where('kode_mk', $kode_mk)->first();

        $dosen = Dosen::find($dosen_id)->first();

        $dosens = Dosen::all();

        return view('create_matkul', compact('data', 'dosen', 'dosens'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $kode_mk)
    {
        $row = Matkul::where('kode_mk', $kode_mk)->delete();

        if ($row > 0) {
            return redirect()->route('matkul.index')->with('success', "Data berhasil di hapus");
        }

        return redirect()->route('matkul.index')->with('error', "Error");
    }
}
