@extends('layouts.app')

@section('title','Data Mahasiswa')

@section('content')
<div class="card card-elegant">
  <div class="card-header bg-white d-flex justify-content-between align-items-center">
    <div>
      <h4 class="mb-0">Data Mahasiswa</h4>
      <small class="text-muted">Kelola informasi mahasiswa</small>
    </div>
    <a href="{{ route('mahasiswa.create') }}" class="btn btn-success">+ Tambah Mahasiswa</a>
  </div>
  <div class="card-body">
    <form method="GET" class="row g-2 mb-3">
      <div class="col-auto">
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama atau NIM...">
      </div>
      <div class="col-auto">
        <button class="btn btn-outline-primary">Cari</button>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-striped align-middle">
        <thead class="table-primary">
          <tr>
            <th>#</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Prodi</th>
            <th>Tgl Lahir</th>
            <th>Alamat</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($mahasiswa as $m)
          <tr>
            <td>{{ $loop->iteration + ($mahasiswa->currentPage()-1)*$mahasiswa->perPage() }}</td>
            <td>{{ $m->nim }}</td>
            <td>{{ $m->nama }}</td>
            <td>{{ $m->prodi }}</td>
            <td>{{ $m->tanggal_lahir }}</td>
            <td>{{ \Illuminate\Support\Str::limit($m->alamat,40) }}</td>
            <td>
              <a href="{{ route('mahasiswa.edit', $m->id) }}" class="btn btn-warning btn-sm">Edit</a>
              <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">Hapus</button>
              </form>
            </td>
          </tr>
          @empty
          <tr><td colspan="7" class="text-center">Tidak ada data</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3">
      <div>Menampilkan {{ $mahasiswa->firstItem() ?? 0 }} - {{ $mahasiswa->lastItem() ?? 0 }} dari {{ $mahasiswa->total() }} data</div>
      <div>{{ $mahasiswa->links() }}</div>
    </div>
  </div>
</div>
@endsection
