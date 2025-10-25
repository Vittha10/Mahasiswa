@extends('layouts.index')

@section('title', 'Mata Kuliah')

@section('container')
    <h1>Halaman Mata Kuliah</h1>
    <p>Ini adalah halaman Mata Kuliah.</p>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Kode Mata Kuliah</th>
                <th scope="col">Nama</th>
                <th scope="col">Jurusan</th>
                <th scope="col">Dosen Pengampu</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($matkul as $data)
                <tr>
                    <th scope="row">{{ $data->id }}</th>
                    <td>{{ $data->kode_mk }}</td>
                    <td>{{ $data->nama }}</td>
                    <td>{{ $data->jurusan }}</td>
                    <td>{{ $data->dosen->nama }}</td>
                    <td>
                        <a href="{{ route('matkul.edit', [$data->kode_mk, $data->dosen_id]) }}">Edit</a>
                        <a href="{{ route('matkul.delete', $data->kode_mk) }}">Delete</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('matkul.create') }}">Add Mata Kuliah</a>
@endsection
