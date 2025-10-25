@extends('layouts.index')

@section('title', 'Dosen')

@section('container')
    <h1>Halaman Dosen</h1>
    <p>Ini adalah halaman dosen.</p>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">NIP</th>
                <th scope="col">Nama</th>
                <th scope="col">Pendidikan Terakhir</th>
                <th scope="col">Jurusan</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($dosen as $data)
                <tr>
                    <th scope="row">{{ $data->id }}</th>
                    <td>{{ $data->nip }}</td>
                    <td>{{ $data->nama }}</td>
                    <td>{{ $data->pendidikan_terakhir }}</td>
                    <td>{{ $data->jurusan }}</td>
                    <td>
                        <a href="{{ route('dosen.edit', $data->id) }}">Edit</a>
                        <a href="{{ route('dosen.delete', $data->id) }}">Delete</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('dosen.create') }}">Add Dosen</a>
@endsection
