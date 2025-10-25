@extends('layouts.index')

@section('title', 'Mahasiswa')

@section('container')
    <h1>Halaman Mahasiswa</h1>
    <p>Ini adalah halaman mahasiswa.</p>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">NIM</th>
                <th scope="col">Nama</th>
                <th scope="col">Jurusan</th>
                <th scope="col">Tanggal Lahir</th>
                <th scope="col">Tempat Lahir</th>
                <th scope="col">Angkatan</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mahasiswa as $data)
                <tr>
                    <th scope="row">{{ $data->id }}</th>
                    <td>{{ $data->nim }}</td>
                    <td>{{ $data->name }}</td>
                    <td>{{ $data->jurusan }}</td>
                    <td>{{ $data->tanggal_lahir }}</td>
                    <td>{{ $data->tempat_lahir }}</td>
                    <td>{{ $data->angkatan }}</td>
                    <td>
                        <a href="{{ route('mahasiswa.edit', $data->nim) }}">Edit</a>
                        <a href="{{ route('mahasiswa.delete', $data->nim) }}">Delete</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('mahasiswa.create') }}">Add Mahasiswa</a>
@endsection
