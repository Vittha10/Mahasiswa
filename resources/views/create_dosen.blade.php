<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create Dosen</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</head>

<style>
    #main-form {
        width: 50%;
        background-color: black;
        color: white;
        flex-direction: column;
        padding: 20px 20px;
    }

    #main-form label {
        min-width: 20% !important;
    }

    #main-form input[type="text"],
    #main-form input[type="date"] {
        width: 100%;
    }
</style>

<body>

    <form id="main-form" class="d-flex" action="{{ route('dosen.store') }}" method="POST">
        <h1 style="text-align: center">Create Dosen</h1>

        @csrf
        <input type="hidden" name="id" value="{{ $data != null ? $data->id : '' }}">
        <div class="d-flex flex-column" style="min-width: max-content; row-gap: 2px;">
            <div class="d-flex align-items-center">
                <label for="nama">Nama</label>
                <input type="text" name="nama" value="{{ $data != null ? $data->nama : '' }}">
            </div>

            <div class="d-flex align-items-center">
                <label for="nip">NIP</label>
                <input type="text" name="nip" value="{{ $data != null ? $data->nip : '' }}">
            </div>

            <div class="d-flex align-items-center">
                <label for="jurusan" class="col-auto">Jurusan</label>
                <div class="d-flex flex-column" style="max-width: max-content">
                    <div class="d-flex">
                        <input type="radio" name="jurusan" value="Bisnis Digital"
                            {{ $data != null && $data->jurusan == 'Bisnis Digital' ? 'checked' : '' }}>
                        <label for="">Bisnis
                            Digital</label>
                    </div>

                    <div class="d-flex">
                        <input type="radio" name="jurusan" value="Kewirausahaan"
                            {{ $data != null && $data->jurusan == 'Kewirausahaan' ? 'checked' : '' }}>
                        <label for="">Kewirausahaan</label>
                    </div>

                    <div class="d-flex">
                        <input type="radio" name="jurusan" value="Sistem dan Teknologi Informasi"
                            {{ $data != null && $data->jurusan == 'Sistem dan Teknologi Informasi' ? 'checked' : '' }}>
                        <label for="">Sistem dan Teknologi Informasi</label>
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center">
                <label for="pendidikan_terakhir">Pendidikan Terakhir</label>
                <input type="date" name="pendidikan_terakhir"
                    id=""value="{{ $data != null ? $data->pendidikan_terakhir : '' }}">

            </div>
        </div>
        </div>

        <div class="d-flex justify-content-between p-2">
            <button type="submit" name="button"
                value="{{ $data != null ? 'update' : 'create' }}">{{ $data != null ? 'Update' : 'Create' }}</button>
            <a href="{{ route('dosen.index') }}">Batal</button>
        </div>

    </form>
</body>

</html>
