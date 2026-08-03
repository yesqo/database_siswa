@extends('layouts.main')
@section('content')
<h1>Data Siswa
    <a class="btn btn-primary" href="{{ route('siswa.create') }}">Tambah</a>
</h1>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Nama</th>
      <th scope="col">Kelas</th>
      <th scope="col">Alamat</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($siswa as $s)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $s->nama }}</td>
      <td>{{ $s->kelas }}</td>
      <td>{{ $s->alamat }}</td>
      <td>

    <a class="btn btn-warning" href="{{ route('siswa.edit', $s->id) }}">Edit</a>
    {{-- <a class="btn btn-danger" href="">Hapus</a> --}}
    <button type="button" class="btn btn-danger" data-bs-toggle="modal"
        data-bs-target="#exampleModal{{ $s->id }}">
        Hapus
    </button>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal{{ $s->id }}" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Hapus </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    Apakah anda yakin akan menghapus data {{ $s->nama }}
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">Close</button>

                    <form action="{{ route('siswa.destroy', $s->id) }}" method="POST"
                        style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>

                </div>

            </div>
        </div>
    </div>
</td>
      </td>
      @endforeach

  </tbody>
</table>
@endsection
