<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;

class DosenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dosen = Dosen::all();

        return view('dosen', compact('dosen'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create_dosen', ['data' => null]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if ($request->button == 'create') {
            $data = Dosen::create($request->except('button', 'id'));

            if ($data) {
                return redirect()->route('dosen.index');
            }
        } else if ($request->button == 'update') {
            $row = Dosen::find($request->id)->update($request->except('button', '_token', 'id'));

            if ($row > 0) {
                return redirect()->route('dosen.index')->with('success', "Data berhasil di update");
            }

            return redirect()->route('dosen.index')->with('error', "Error");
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
    public function edit(string $id)
    {
        $data = Dosen::find($id)->first();

        return view('create_dosen', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $row = Dosen::find($id)->delete();

        if ($row > 0) {
            return redirect()->route('dosen.index')->with('success', "Data berhasil di hapus");
        }

        return redirect()->route('dosen.index')->with('error', "Error");
    }
}
