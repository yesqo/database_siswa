@extends('layouts.main')

@section('content')

    <h2>Edit Data Siswa</h2>

    <form action="{{ route('siswa.update', $siswa->id) }}" method="post" enctype="multipart/form-data">
        @csrf
         @method('PUT')

        <div class="mb-3">
            <label for="" class="form-label">Nama Siswa</label>
            <input type="text" class="form-control" name="nama" id="" placeholder=""
                value="{{ $siswa->nama }}" />

            @error('nama')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Kelas</label>
            <input type="text" class="form-control" name="kelas" id="" placeholder=""
                value="{{ $siswa->kelas }}" />

            @error('kelas')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Alamat</label>
            <input type="text" class="form-control" name="alamat" id="" placeholder=""
                value="{{ $siswa->alamat }}" />

            @error('alamat')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>


        <button type="submit" class="btn btn-primary">Submit</button>
        <a class="btn btn-warning" href="{{ route('siswa.index') }}">Kembali ke Index Siswa</a>
    </form>

@endsection
