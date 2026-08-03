@extends('layouts.main')

@section('content')

    <h2>Tambah Data Barang</h2>

    <form action="{{ route('siswa.store') }}" method="post" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="" class="form-label">Nama Siswa</label>
            <input type="text" class="form-control" name="nama" id="" placeholder=""
                value="{{ old('nama') }}" />

            @error('nama')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Kelas</label>
            <input type="text" class="form-control" name="kelas" id="" placeholder=""
                value="{{ old('jumlah') }}" />

            @error('jumlah')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="" class="form-label">Alamat</label>
            <input type="text" class="form-control" name="alamat" id="" placeholder=""
                value="{{ old('harga') }}" />

            @error('harga')
                <div class="alert alert-danger mt-2">{{ $message }}</div>
            @enderror
        </div>



        <button type="submit" class="btn btn-primary">Submit</button>
        <a class="btn btn-warning" href="{{ route('siswa.index') }}">Kembali ke Index Siswa</a>
    </form>
@endsection
